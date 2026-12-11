<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#022c22">
    <title>Masuk Portal - {{ $appSettings['nama_tpq'] ?? 'LMS TPQ' }}</title>
    <link rel="manifest" href="/manifest.webmanifest">
    <link rel="apple-touch-icon" href="/images/icon-192.png">

    <!-- Fonts (Bricolage Grotesque + Manrope + Amiri) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,700;12..96,800&family=Manrope:wght@400;500;600;700;800&family=Amiri:wght@400;700&display=swap" rel="stylesheet">

    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Manrope', system-ui, -apple-system, sans-serif;
            background: linear-gradient(145deg, #022c22 0%, #064e3b 55%, #04392c 100%);
        }
        h1, .font-display {
            font-family: 'Bricolage Grotesque', 'Manrope', system-ui, sans-serif;
        }
        .arabic-text {
            font-family: 'Amiri', serif;
        }
        .pattern-islamic {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='56' height='100'%3E%3Crect width='56' height='100' fill='none'/%3E%3Cpath d='M28 66L0 50V16L28 0l28 16v34L28 66zM28 66v34' stroke='%23ffffff' stroke-width='1' fill='none' stroke-opacity='0.06'/%3E%3C/svg%3E");
        }
    </style>
</head>
<body class="min-h-screen flex flex-col items-center justify-center p-4 sm:p-6 pattern-islamic antialiased selection:bg-amber-400 selection:text-emerald-950">

    @php
        $waRaw = $sharedLanding['no_wa'] ?? '6281234567890';
        $waDigits = preg_replace('/[^0-9]/', '', (string) $waRaw);
        $waClean = str_starts_with($waDigits, '0') ? '62' . substr($waDigits, 1) : (str_starts_with($waDigits, '62') ? $waDigits : '62' . $waDigits);
        $waHelpLink = 'https://wa.me/' . ($waClean ?: '6281234567890') . '?text=' . urlencode("Assalamu'alaikum Ustadz/Pengurus, saya membutuhkan bantuan lupa password akun Portal TPQ.");
    @endphp

    <div class="w-full max-w-md space-y-4">
        <!-- Navigation Header Strip -->
        <div class="flex items-center justify-between text-xs font-semibold text-emerald-100/90 px-2">
            <a href="{{ route('landing') }}" class="inline-flex items-center gap-2 hover:text-amber-300 transition-colors py-1">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Kembali ke Beranda</span>
            </a>
            <a href="{{ route('daftar.create') }}" class="inline-flex items-center gap-1.5 text-amber-300 hover:text-amber-200 transition-colors py-1">
                <span>Daftar Santri Baru</span>
                <i class="fa-solid fa-arrow-right text-[10px]"></i>
            </a>
        </div>

        <!-- Double-Bezel Login Shell -->
        <div class="p-1.5 rounded-[2rem] bg-white/12 ring-1 ring-white/20 shadow-[0_24px_60px_-16px_rgba(0,0,0,0.45)]">
            <div class="w-full bg-white rounded-[calc(2rem-0.375rem)] overflow-hidden">
                <!-- Card Header -->
                <div class="bg-gradient-to-br from-emerald-900 via-emerald-950 to-[#022c22] px-8 pt-8 pb-7 text-center relative">
                    <div class="flex justify-center mb-3">
                        @if(!empty($appSettings['logo_tpq']) && $appSettings['logo_tpq'] !== '/images/logo-default.png')
                            <img src="{{ asset($appSettings['logo_tpq']) }}" alt="Logo {{ $appSettings['nama_tpq'] ?? 'TPQ' }}" class="w-14 h-14 rounded-full object-cover border-2 border-amber-400/70">
                        @else
                            <span class="w-14 h-14 rounded-2xl bg-emerald-900/80 border border-amber-400/40 text-amber-400 flex items-center justify-center text-2xl" aria-hidden="true">
                                <i class="fa-solid fa-mosque"></i>
                            </span>
                        @endif
                    </div>
                    <div class="text-amber-300 arabic-text text-2xl font-bold mb-1">بِسْمِ اللّٰهِ الرَّحْمٰنِ الرَّحِيْمِ</div>
                    <h1 class="font-display text-white text-xl font-extrabold tracking-tight">{{ $appSettings['nama_tpq'] ?? 'LMS TPQ' }}</h1>
                    <p class="text-emerald-100/85 text-xs mt-1">Portal Belajar Santri &amp; Pengurus</p>
                </div>

                <!-- Card Body -->
                <div class="p-7 sm:p-8" x-data="{ showPass: false }">
                    @if (session('status'))
                        <div class="mb-5 p-3.5 bg-emerald-50 border border-emerald-200 rounded-2xl text-sm text-emerald-900 flex items-center gap-2.5">
                            <i class="fa-solid fa-circle-check text-emerald-600"></i>
                            <span>{{ session('status') }}</span>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mb-5 p-3.5 bg-rose-50 border border-rose-200 rounded-2xl text-sm text-rose-800" role="alert">
                            <ul class="space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li class="flex items-start gap-2">
                                        <i class="fa-solid fa-circle-exclamation text-rose-500 mt-0.5"></i>
                                        <span>{{ $error }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ url('/login') }}" method="POST" class="space-y-5">
                        @csrf

                        <div>
                            <label for="login" class="block text-sm font-bold text-emerald-950 mb-1.5">Username Santri atau Email Pengurus</label>
                            <input type="text" name="login" id="login" required value="{{ old('login') }}" autofocus
                                   autocomplete="username" spellcheck="false"
                                   placeholder="Contoh: ahmad.santri atau ustadz@tpq.sch.id"
                                   class="w-full px-4 py-3 bg-[#f8faf9] border border-emerald-950/15 rounded-2xl text-sm text-emerald-950 placeholder-gray-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 transition-colors">
                        </div>

                        <div>
                            <label for="password" class="block text-sm font-bold text-emerald-950 mb-1.5">Kata Sandi</label>
                            <div class="relative">
                                <input :type="showPass ? 'text' : 'password'" name="password" id="password" required autocomplete="current-password"
                                       placeholder="Masukkan kata sandi Anda"
                                       class="w-full pl-4 pr-12 py-3 bg-[#f8faf9] border border-emerald-950/15 rounded-2xl text-sm text-emerald-950 placeholder-gray-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 transition-colors">
                                <button type="button" @click="showPass = !showPass"
                                        :aria-label="showPass ? 'Sembunyikan kata sandi' : 'Lihat kata sandi'"
                                        class="absolute inset-y-0 right-0 px-4 flex items-center text-gray-600 hover:text-emerald-900 focus-visible:outline-2 focus-visible:outline-emerald-700 rounded-r-2xl">
                                    <i class="fa-solid" :class="showPass ? 'fa-eye-slash' : 'fa-eye'"></i>
                                </button>
                            </div>
                        </div>

                        <div class="flex items-center justify-between pt-0.5">
                            <label class="flex items-center text-sm cursor-pointer select-none text-gray-700 font-medium">
                                <input type="checkbox" name="remember" id="remember" class="w-4 h-4 text-emerald-700 border-gray-300 rounded focus:ring-emerald-600 mr-2">
                                <span>Ingat Saya</span>
                            </label>
                        </div>

                        <button type="submit"
                                class="group w-full inline-flex items-center justify-center gap-3 pl-7 pr-2.5 py-2.5 bg-emerald-900 hover:bg-emerald-800 text-white font-extrabold rounded-full transition-all duration-300 ease-[cubic-bezier(0.32,0.72,0,1)] active:scale-[0.98] text-sm cursor-pointer">
                            <span>Masuk Aplikasi</span>
                            <span class="w-8 h-8 rounded-full bg-white/15 flex items-center justify-center transition-transform duration-300 group-hover:translate-x-0.5" aria-hidden="true">
                                <i class="fa-solid fa-right-to-bracket text-xs"></i>
                            </span>
                        </button>
                    </form>

                    <!-- Lupa Password & Pendaftaran Helper -->
                    <div class="mt-6 pt-5 border-t border-emerald-950/10 space-y-3 text-center">
                        <p class="text-xs text-gray-600 leading-relaxed">
                            Lupa kata sandi? Akun santri dikelola oleh pengurus.
                            <a href="{{ $waHelpLink }}" target="_blank" rel="noopener noreferrer" class="font-bold text-emerald-800 hover:text-amber-700 underline underline-offset-2">
                                Hubungi Ustadz / Admin via WhatsApp
                            </a>
                        </p>
                        <p class="text-xs text-gray-600">
                            Calon santri baru?
                            <a href="{{ route('daftar.create') }}" class="font-bold text-amber-700 hover:text-amber-800 underline underline-offset-2">
                                Isi Formulir Pendaftaran Online
                            </a>
                        </p>
                    </div>
                </div>

                <!-- Footer -->
                <div class="bg-[#f8faf9] px-6 py-4 border-t border-emerald-950/10 text-center text-xs text-emerald-950/80 font-semibold">
                    &copy; {{ date('Y') }} {{ $appSettings['nama_tpq'] ?? 'LMS TPQ' }} - Portal Pembelajaran Al-Qur'an
                </div>
            </div>
        </div>
    </div>
</body>
</html>
