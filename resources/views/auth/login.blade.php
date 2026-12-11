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
        }
        h1, h2, .font-display {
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
<body class="antialiased selection:bg-amber-400 selection:text-emerald-950 bg-[#f8faf9]">

    @php
        $waRaw = $sharedLanding['no_wa'] ?? '6281234567890';
        $waDigits = preg_replace('/[^0-9]/', '', (string) $waRaw);
        $waClean = str_starts_with($waDigits, '0') ? '62' . substr($waDigits, 1) : (str_starts_with($waDigits, '62') ? $waDigits : '62' . $waDigits);
        $waHelpLink = 'https://wa.me/' . ($waClean ?: '6281234567890') . '?text=' . urlencode("Assalamu'alaikum Ustadz/Pengurus, saya membutuhkan bantuan lupa password akun Portal TPQ.");
    @endphp

    <!-- Split-panel: 100dvh, tanpa scroll di desktop -->
    <div class="lg:h-dvh lg:min-h-0 lg:overflow-hidden grid lg:grid-cols-[1.15fr_1fr]">

        <!-- Panel Brand (desktop) -->
        <aside class="relative hidden lg:flex flex-col justify-between overflow-hidden bg-gradient-to-br from-[#022c22] via-[#064e3b] to-[#04392c] text-white p-10 xl:p-14">
            <div class="absolute inset-0 pattern-islamic" aria-hidden="true"></div>
            <!-- Header brand -->
            <div class="relative z-10 flex items-center gap-3.5">
                @if(!empty($appSettings['logo_tpq']) && $appSettings['logo_tpq'] !== '/images/logo-default.png')
                    <img src="{{ asset($appSettings['logo_tpq']) }}" alt="Logo {{ $appSettings['nama_tpq'] ?? 'TPQ' }}" class="w-11 h-11 rounded-full object-cover border-2 border-amber-400/70">
                @else
                    <span class="w-11 h-11 rounded-2xl bg-white/10 border border-amber-400/40 text-amber-400 flex items-center justify-center text-xl" aria-hidden="true">
                        <i class="fa-solid fa-mosque"></i>
                    </span>
                @endif
                <div class="leading-tight">
                    <p class="font-display font-extrabold tracking-tight text-[15px]">{{ $appSettings['nama_tpq'] ?? 'LMS TPQ' }}</p>
                    <p class="text-emerald-100/70 text-xs">Portal Belajar Santri &amp; Pengurus</p>
                </div>
            </div>

            <!-- Pesan tengah -->
            <div class="relative z-10 max-w-md">
                <p class="arabic-text text-amber-300 text-3xl font-bold mb-4">بِسْمِ اللّٰهِ الرَّحْمٰنِ الرَّحِيْمِ</p>
                <h2 class="font-display text-3xl xl:text-4xl font-extrabold tracking-tight leading-[1.15]">Membentuk Generasi Qur'ani Sejak Dini</h2>
                <p class="text-emerald-100/80 text-sm mt-4 leading-relaxed">Satu portal untuk hafalan, absensi, dan perkembangan santri, terhubung langsung dengan para pengajar.</p>

                <div class="mt-7 flex flex-wrap gap-2.5">
                    <span class="inline-flex items-center gap-2 rounded-full bg-white/10 ring-1 ring-white/15 px-3.5 py-1.5 text-xs font-semibold text-emerald-50">
                        <i class="fa-solid fa-book-quran text-amber-300 text-[11px]" aria-hidden="true"></i> Hafalan &amp; Tahsin
                    </span>
                    <span class="inline-flex items-center gap-2 rounded-full bg-white/10 ring-1 ring-white/15 px-3.5 py-1.5 text-xs font-semibold text-emerald-50">
                        <i class="fa-solid fa-calendar-check text-amber-300 text-[11px]" aria-hidden="true"></i> Absensi Digital
                    </span>
                    <span class="inline-flex items-center gap-2 rounded-full bg-white/10 ring-1 ring-white/15 px-3.5 py-1.5 text-xs font-semibold text-emerald-50">
                        <i class="fa-solid fa-chart-line text-amber-300 text-[11px]" aria-hidden="true"></i> Laporan Wali Santri
                    </span>
                </div>
            </div>

            <!-- Footer brand -->
            <div class="relative z-10 flex items-center justify-between text-xs text-emerald-100/60">
                <span>&copy; {{ date('Y') }} {{ $appSettings['nama_tpq'] ?? 'LMS TPQ' }}</span>
                <a href="{{ route('landing') }}" class="inline-flex items-center gap-2 font-semibold text-emerald-100/80 hover:text-amber-300 transition-colors">
                    <i class="fa-solid fa-arrow-left text-[10px]" aria-hidden="true"></i> Kembali ke Beranda
                </a>
            </div>

            <!-- Cahaya dekoratif -->
            <div class="pointer-events-none absolute -top-32 -right-32 w-96 h-96 rounded-full bg-amber-400/10 blur-3xl" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -bottom-40 -left-24 w-80 h-80 rounded-full bg-emerald-400/10 blur-3xl" aria-hidden="true"></div>
        </aside>

        <!-- Panel Form -->
        <main class="flex flex-col min-h-dvh lg:min-h-0 lg:h-full lg:overflow-y-auto">
            <div class="flex-1 flex items-center justify-center px-5 py-8 sm:px-10">
                <div class="w-full max-w-sm">

                    <!-- Baris atas mobile: kembali + daftar -->
                    <div class="flex items-center justify-between mb-5 lg:hidden text-xs font-semibold">
                        <a href="{{ route('landing') }}" class="inline-flex items-center gap-2 text-emerald-800 hover:text-emerald-600 transition-colors">
                            <i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Beranda
                        </a>
                        <a href="{{ route('daftar.create') }}" class="inline-flex items-center gap-1.5 text-amber-700 hover:text-amber-600 transition-colors">
                            Daftar Santri <i class="fa-solid fa-arrow-right text-[10px]" aria-hidden="true"></i>
                        </a>
                    </div>

                    <!-- Judul form -->
                    <div class="flex items-center gap-3">
                        @if(!empty($appSettings['logo_tpq']) && $appSettings['logo_tpq'] !== '/images/logo-default.png')
                            <img src="{{ asset($appSettings['logo_tpq']) }}" alt="Logo {{ $appSettings['nama_tpq'] ?? 'TPQ' }}" class="w-10 h-10 rounded-full object-cover border-2 border-amber-400/70 shrink-0">
                        @else
                            <span class="w-10 h-10 rounded-xl bg-emerald-950 text-amber-400 flex items-center justify-center text-lg shrink-0" aria-hidden="true">
                                <i class="fa-solid fa-mosque"></i>
                            </span>
                        @endif
                        <div class="leading-tight">
                            <h1 class="font-display text-emerald-950 text-xl font-extrabold tracking-tight">Masuk ke Portal</h1>
                            <p class="text-gray-500 text-xs mt-0.5">Halo kembali! Silakan masuk ke akun Anda.</p>
                        </div>
                    </div>

                    @if (session('status'))
                        <div class="mt-5 p-3 bg-emerald-50 border border-emerald-200 rounded-xl text-sm text-emerald-900 flex items-center gap-2.5">
                            <i class="fa-solid fa-circle-check text-emerald-600" aria-hidden="true"></i>
                            <span>{{ session('status') }}</span>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mt-5 p-3 bg-rose-50 border border-rose-200 rounded-xl text-sm text-rose-800" role="alert">
                            <ul class="space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li class="flex items-start gap-2">
                                        <i class="fa-solid fa-circle-exclamation text-rose-500 mt-0.5" aria-hidden="true"></i>
                                        <span>{{ $error }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ url('/login') }}" method="POST" class="mt-6 space-y-4" x-data="{ showPass: false }">
                        @csrf

                        <div>
                            <label for="login" class="block text-[13px] font-bold text-emerald-950 mb-1.5">Username Santri atau Email Pengurus</label>
                            <input type="text" name="login" id="login" required value="{{ old('login') }}" autofocus
                                   autocomplete="username" spellcheck="false"
                                   placeholder="Contoh: ahmad.santri atau ustadz@tpq.sch.id"
                                   class="w-full px-4 py-2.5 bg-white border border-emerald-950/15 rounded-xl text-sm text-emerald-950 placeholder-gray-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 transition-colors">
                        </div>

                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label for="password" class="block text-[13px] font-bold text-emerald-950">Kata Sandi</label>
                                <a href="{{ $waHelpLink }}" target="_blank" rel="noopener noreferrer" class="text-[11px] font-bold text-emerald-700 hover:text-amber-700 transition-colors">
                                    Lupa sandi?
                                </a>
                            </div>
                            <div class="relative">
                                <input :type="showPass ? 'text' : 'password'" name="password" id="password" required autocomplete="current-password"
                                       placeholder="Masukkan kata sandi Anda"
                                       class="w-full pl-4 pr-12 py-2.5 bg-white border border-emerald-950/15 rounded-xl text-sm text-emerald-950 placeholder-gray-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 transition-colors">
                                <button type="button" @click="showPass = !showPass"
                                        :aria-label="showPass ? 'Sembunyikan kata sandi' : 'Lihat kata sandi'"
                                        class="absolute inset-y-0 right-0 px-4 flex items-center text-gray-500 hover:text-emerald-900 focus-visible:outline-2 focus-visible:outline-emerald-700 rounded-r-xl">
                                    <i class="fa-solid" :class="showPass ? 'fa-eye-slash' : 'fa-eye'" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>

                        <div class="flex items-center justify-between pt-0.5">
                            <label class="flex items-center text-[13px] cursor-pointer select-none text-gray-700 font-medium">
                                <input type="checkbox" name="remember" id="remember" class="w-4 h-4 text-emerald-700 border-gray-300 rounded focus:ring-emerald-600 mr-2">
                                <span>Ingat Saya</span>
                            </label>
                        </div>

                        <button type="submit"
                                class="group w-full inline-flex items-center justify-center gap-3 pl-6 pr-2 py-2 bg-[#d97706] hover:bg-amber-600 text-white font-extrabold rounded-full transition-all duration-300 ease-[cubic-bezier(0.32,0.72,0,1)] active:scale-[0.98] text-sm cursor-pointer shadow-[0_8px_20px_-8px_rgba(217,119,6,0.55)]">
                            <span>Masuk Aplikasi</span>
                            <span class="w-8 h-8 rounded-full bg-white/20 flex items-center justify-center transition-transform duration-300 group-hover:translate-x-0.5" aria-hidden="true">
                                <i class="fa-solid fa-right-to-bracket text-xs"></i>
                            </span>
                        </button>
                    </form>

                    <!-- Footer mini -->
                    <div class="mt-6 pt-4 border-t border-emerald-950/10 text-center space-y-1.5">
                        <p class="text-xs text-gray-500">
                            Calon santri baru?
                            <a href="{{ route('daftar.create') }}" class="font-bold text-amber-700 hover:text-amber-800 underline underline-offset-2">Isi Formulir Pendaftaran</a>
                        </p>
                        <p class="text-[11px] text-gray-400">
                            Akun santri dikelola pengurus &middot;
                            <a href="{{ $waHelpLink }}" target="_blank" rel="noopener noreferrer" class="font-semibold text-emerald-700 hover:text-amber-700">Hubungi via WhatsApp</a>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Copyright mobile -->
            <p class="lg:hidden text-center text-[11px] text-gray-400 pb-5">&copy; {{ date('Y') }} {{ $appSettings['nama_tpq'] ?? 'LMS TPQ' }} - Portal Pembelajaran Al-Qur'an</p>
        </main>
    </div>
</body>
</html>
