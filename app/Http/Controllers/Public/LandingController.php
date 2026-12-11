<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\LandingSetting;
use App\Models\Galeri;
use App\Models\Level;
use App\Models\Testimoni;
use App\Models\PengurusProfile;

class LandingController extends Controller
{
    /**
     * Normalize phone number digits to Indonesian 62... format for wa.me links.
     */
    public static function normalizeWaNumber(?string $phone, string $fallback = '6281234567890'): string
    {
        $digits = preg_replace('/[^0-9]/', '', (string) $phone);
        if ($digits === '') {
            return $fallback;
        }
        if (str_starts_with($digits, '0')) {
            return '62' . substr($digits, 1);
        }

        return str_starts_with($digits, '62') ? $digits : '62' . $digits;
    }

    /**
     * Display the public landing page.
     */
    public function index()
    {
        $allSettings = LandingSetting::getAllCached();

        $settingsKeys = [
            'hero_headline',
            'hero_subheadline',
            'tentang_kami',
            'visi',
            'misi',
            'poin_keunggulan',
            'alamat',
            'maps_embed_url',
            'jam_operasional',
            'jadwal_kbm',
            'rentang_usia',
            'info_infaq',
            'no_wa',
            'no_telpon',
            'email',
            'instagram_url',
            'facebook_url',
            'psb_badge',
            'psb_info',
        ];

        $landingSettings = [];
        foreach ($settingsKeys as $key) {
            $landingSettings[$key] = $allSettings[$key] ?? null;
        }

        $landingSettings['no_wa_clean'] = self::normalizeWaNumber($landingSettings['no_wa'] ?? null);

        // Galleries capped at 12 items per PRD 3.5; active testimonials & pengurus
        $galleries = Galeri::active()->orderBy('urutan')->orderBy('id')->limit(12)->get();
        $testimonials = Testimoni::active()->orderBy('urutan')->orderBy('id')->get();
        $pengurusList = PengurusProfile::active()->orderBy('urutan')->orderBy('id')->get();
        $levels = Level::orderBy('urutan')->get(['urutan', 'nama', 'deskripsi']);

        return view('public.landing', compact('landingSettings', 'galleries', 'testimonials', 'pengurusList', 'levels'));
    }
}
