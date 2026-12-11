<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Pendaftar;
use App\Models\LandingSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\RateLimiter;

class PendaftaranController extends Controller
{
    /**
     * Show the online registration form.
     */
    public function create()
    {
        $recaptchaSiteKey = config('services.recaptcha.site_key');
        $rentangUsia = LandingSetting::getValue('rentang_usia', '5 – 12 tahun (Pra-Iqra hingga Al-Qur\'an)');

        return view('public.daftar', compact('recaptchaSiteKey', 'rentangUsia'));
    }

    /**
     * Store the student registration submission.
     */
    public function store(Request $request)
    {
        // 1. Honeypot check (website_url must be empty)
        if ($request->filled('website_url')) {
            // Silently discard or redirect to thank you page to trick the bot
            return redirect()->route('daftar.thankyou')->with([
                'nama' => $request->nama_lengkap,
                'is_spam' => true,
            ]);
        }

        // 2. IP Rate Limiting (max 5 submissions per hour)
        $rateKey = 'psb-submit:' . $request->ip();
        if (RateLimiter::tooManyAttempts($rateKey, 5)) {
            $seconds = RateLimiter::availableIn($rateKey);
            $minutes = ceil($seconds / 60);
            return redirect()->back()
                ->withInput()
                ->with('error', "Terlalu banyak percobaan pendaftaran dari IP Anda. Silakan coba lagi dalam {$minutes} menit.");
        }

        // Increment rate limit attempts (1 hour decay)
        RateLimiter::hit($rateKey, 3600);

        // 3. reCAPTCHA v3 verification (only if keys are configured)
        $recaptchaSecret = config('services.recaptcha.secret_key');
        if ($recaptchaSecret) {
            $token = $request->input('g-recaptcha-response');
            if (!$token) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Verifikasi keamanan (reCAPTCHA) tidak ditemukan.');
            }

            try {
                $response = Http::timeout(3)
                    ->connectTimeout(2)
                    ->asForm()
                    ->post('https://www.google.com/recaptcha/api/siteverify', [
                        'secret' => $recaptchaSecret,
                        'response' => $token,
                        'remoteip' => $request->ip(),
                    ]);

                $resData = $response->json();
                if (!($resData['success'] ?? false) || ($resData['score'] ?? 1.0) < 0.5) {
                    return redirect()->back()
                        ->withInput()
                        ->with('error', 'Verifikasi keamanan mendeteksi aktivitas mencurigakan. Silakan coba lagi.');
                }
            } catch (\Exception $e) {
                // If Google API is down/timeout, log error and allow fallback
                logger()->error('reCAPTCHA verification failed: ' . $e->getMessage());
            }
        }

        // 4. Validate Form Fields
        $request->validate([
            'nama_lengkap' => 'required|string|max:100',
            'tempat_lahir' => 'nullable|string|max:100',
            'tanggal_lahir' => 'required|date|before_or_equal:today',
            'jenis_kelamin' => 'required|in:L,P',
            'nama_orang_tua' => 'required|string|max:100',
            'no_wa' => ['required', 'string', 'max:20', 'regex:/^(\+?62|0)[0-9\s\-]{8,16}$/'],
            'alamat' => 'required|string|max:1000',
            'pernah_mengaji' => 'required|in:ya,tidak',
            'level_mengaji_sebelumnya' => 'nullable|required_if:pernah_mengaji,ya|string|max:100',
            'catatan_tambahan' => 'nullable|string|max:1000',
        ], [
            'tanggal_lahir.before_or_equal' => 'Tanggal lahir tidak boleh di masa depan.',
            'no_wa.regex' => 'Format nomor WhatsApp tidak valid (gunakan awalan 08 atau 628).',
            'level_mengaji_sebelumnya.required_if' => 'Mohon isi level mengaji terakhir jika pernah belajar mengaji.',
        ]);

        // 5. Soft Duplicate Check (name + normalized phone variants in last 24 hours)
        $digits = preg_replace('/[^0-9]/', '', $request->no_wa);
        $waVariants = array_unique(array_filter([
            $request->no_wa,
            $digits,
            str_starts_with($digits, '0') ? '62' . substr($digits, 1) : null,
            str_starts_with($digits, '62') ? '0' . substr($digits, 2) : null,
        ]));

        $isDuplicate = Pendaftar::where('nama_lengkap', $request->nama_lengkap)
            ->whereIn('no_wa', $waVariants)
            ->where('created_at', '>=', now()->subHours(24))
            ->exists();

        // 6. Create registration record
        $pendaftar = Pendaftar::create([
            'nama_lengkap' => $request->nama_lengkap,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
            'nama_orang_tua' => $request->nama_orang_tua,
            'no_wa' => $request->no_wa,
            'alamat' => $request->alamat,
            'pernah_mengaji' => $request->pernah_mengaji === 'ya',
            'level_mengaji_sebelumnya' => $request->pernah_mengaji === 'ya' ? $request->level_mengaji_sebelumnya : null,
            'catatan_tambahan' => $request->catatan_tambahan,
            'status' => 'baru',
        ]);

        return redirect()->route('daftar.thankyou')->with([
            'nama' => $pendaftar->nama_lengkap,
            'nama_orang_tua' => $pendaftar->nama_orang_tua,
            'is_duplicate' => $isDuplicate,
        ]);
    }

    /**
     * Show the thank you / confirmation page.
     */
    public function thankyou()
    {
        $nama = session('nama');
        if (!$nama) {
            return redirect()->route('landing');
        }

        $isDuplicate = session('is_duplicate', false);
        $noWa = LandingController::normalizeWaNumber(LandingSetting::getValue('no_wa', '6281234567890'));
        $namaOrangTua = session('nama_orang_tua', 'Orang Tua');

        // Prefilled message for manual follow up WhatsApp link
        $waMessage = urlencode("Assalamu'alaikum, saya {$namaOrangTua} dari Calon Santri {$nama}. Saya baru saja melakukan pendaftaran online di TPQ dan ingin melakukan konfirmasi. Terima kasih.");
        $waLink = "https://wa.me/{$noWa}?text={$waMessage}";

        return view('public.terima-kasih', compact('nama', 'isDuplicate', 'waLink'));
    }
}
