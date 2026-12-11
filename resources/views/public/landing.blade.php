@extends('layouts.public')

@section('title', 'Membentuk Generasi Qur\'ani Sejak Dini')
@section('meta_description', $appSettings['nama_tpq'] . ': lembaga pendidikan Al-Qur\'an dengan kelas kecil, kurikulum 8 jenjang Iqra hingga Al-Qur\'an, dan pantau progres santri online.')

@section('content')
@php
    $waClean   = $landingSettings['no_wa_clean'] ?? '6281234567890';
    $waMessage = urlencode("Assalamu'alaikum, saya ingin bertanya mengenai jadwal, pendaftaran, dan program belajar di {$appSettings['nama_tpq']}.");
    $waLink    = "https://wa.me/{$waClean}?text={$waMessage}";
    $waDonatur = "https://wa.me/{$waClean}?text=" . urlencode("Assalamu'alaikum pengurus {$appSettings['nama_tpq']}, saya ingin bertanya mengenai program wakaf mushaf / dukungan pendidikan santri.");
    $jadwalKbm = $landingSettings['jadwal_kbm'] ?: ('Senin - Jumat, Sesi ' . implode(' / ', $appSettings['sesi'] ?? ['Pagi', 'Sore', 'Malam']));
    $rentangUsia = $landingSettings['rentang_usia'] ?: 'Usia 5 - 12 tahun (Pra-Iqra hingga Al-Qur\'an)';
    $infoInfaq = $landingSettings['info_infaq'] ?: 'Infaq bulanan terjangkau & subsidi silang bagi yatim/dhuafa (konsultasi via pengurus).';
@endphp

<div x-data="galleryData">

    {{-- ═══════════════════════════════════════════════════════════
         1. ASYMMETRIC SPLIT HERO (#beranda)
         Stack discipline: Basmallah, H1, Subtext <= 20 kata, Dual CTA
         Right stage: Double-Bezel 3D Kubah Showcase
    ═══════════════════════════════════════════════════════════════ --}}
    <section id="beranda" class="relative -mt-[4.75rem] pt-28 pb-16 lg:pt-32 lg:pb-20 overflow-hidden bg-gradient-to-br from-[#022c22] via-[#064e3b] to-[#04392c] text-white min-h-[100dvh] flex flex-col justify-center">
        <div class="absolute inset-0 z-0 pattern-islamic pointer-events-none"></div>
        <div class="absolute right-0 top-0 w-[480px] h-[480px] bg-amber-400/10 rounded-full blur-[130px] pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 w-full">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">

                {{-- Left Column (max 4 stacked text elements) --}}
                <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
                    <div class="flex items-center justify-center lg:justify-start gap-3">
                        <div class="h-px w-8 bg-amber-400/50"></div>
                        <span class="arabic-text text-amber-300 text-xl tracking-wide">بِسْمِ اللّٰهِ الرَّحْمٰنِ الرَّحِيْمِ</span>
                        <div class="h-px w-8 bg-amber-400/50"></div>
                    </div>

                    <h1 class="font-display text-4xl sm:text-5xl lg:text-[3.5rem] font-extrabold tracking-tight leading-[1.08] text-white">
                        {{ $landingSettings['hero_headline'] ?? 'Membentuk Generasi Qur\'ani Sejak Dini' }}
                    </h1>

                    <p class="text-base sm:text-lg text-emerald-100/90 max-w-xl mx-auto lg:mx-0 leading-relaxed">
                        {{ $landingSettings['hero_subheadline'] ?? 'Belajar membaca, menulis, dan menghafal Al-Qur\'an secara terstruktur, ramah anak, dan terpantau online oleh orang tua.' }}
                    </p>

                    <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-3.5 pt-2">
                        <a href="{{ route('daftar.create') }}"
                           class="group w-full sm:w-auto inline-flex items-center justify-between sm:justify-center gap-3 pl-7 pr-2.5 py-2.5 bg-amber-500 hover:bg-amber-600 text-emerald-950 font-extrabold rounded-full transition-all duration-300 ease-[cubic-bezier(0.32,0.72,0,1)] shadow-lg shadow-amber-950/30 active:scale-[0.98] text-sm whitespace-nowrap cursor-pointer">
                            <span>Daftar Sekarang</span>
                            <span class="w-9 h-9 rounded-full bg-emerald-950/15 flex items-center justify-center transition-transform duration-300 group-hover:translate-x-0.5" aria-hidden="true">
                                <i class="fa-solid fa-arrow-right text-xs"></i>
                            </span>
                        </a>

                        <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer"
                           class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 px-7 py-3.5 bg-white/10 hover:bg-white/15 border border-white/20 text-white font-bold rounded-full transition-all duration-300 ease-[cubic-bezier(0.32,0.72,0,1)] active:scale-[0.98] text-sm whitespace-nowrap cursor-pointer">
                            <i class="fa-brands fa-whatsapp text-lg text-emerald-300"></i>
                            <span>Tanya via WhatsApp</span>
                        </a>
                    </div>
                </div>

                {{-- Right Column: Double-Bezel 3D Architectural Stage --}}
                <div class="lg:col-span-5 flex flex-col items-center justify-center">
                    <div class="w-full max-w-[23rem] p-2 rounded-[2.25rem] bg-white/10 ring-1 ring-white/15 shadow-[0_24px_60px_-16px_rgba(0,0,0,0.45)]">
                        <div class="relative rounded-[calc(2.25rem-0.5rem)] bg-gradient-to-b from-emerald-900/95 via-[#033a2c] to-[#022c22] px-6 pt-7 pb-6 overflow-hidden flex flex-col items-center">
                            {{-- Subtle architectural ring behind 3D model --}}
                            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-60 h-60 rounded-full border border-amber-400/20 pointer-events-none" aria-hidden="true"></div>
                            <div class="absolute top-6 w-48 h-48 bg-amber-400/10 rounded-full blur-2xl pointer-events-none" aria-hidden="true"></div>

                            {{-- 3D Kubah Stage --}}
                            <div class="relative z-10 w-52 h-52 sm:w-60 sm:h-60 flex items-center justify-center mv-slot"
                                 data-mv="kubah"
                                 data-interactive="true"
                                 aria-label="Model 3D Kubah Masjid {{ $appSettings['nama_tpq'] }}">
                                <img src="/models/kubah.webp"
                                     onerror="this.onerror=null;this.src='/models/kubah.png';"
                                     alt="Ilustrasi 3D Kubah Masjid {{ $appSettings['nama_tpq'] }}"
                                     class="mv-poster w-full h-full object-contain drop-shadow-[0_16px_28px_rgba(0,0,0,0.48)]">
                            </div>

                            {{-- Clean Caption Footer inside Stage --}}
                            <div class="relative z-10 w-full pt-4 mt-2 border-t border-white/10 flex items-center justify-between gap-3">
                                <div>
                                    <span class="arabic-text text-xl text-amber-300 font-bold leading-none block">اِقْرَأْ</span>
                                    <span class="text-xs text-emerald-100/85 font-semibold block mt-1">Iqra, Bacalah</span>
                                </div>
                                <div id="hero-3d-hint" class="hidden inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white/10 border border-white/15 text-xs text-emerald-100 font-medium">
                                    <i class="fa-solid fa-hand-pointer text-amber-300"></i>
                                    <span>Geser putar 3D</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>


    {{-- ═══════════════════════════════════════════════════════════
         SUB-HERO ARCHITECTURAL RIBBON (Key Metrics + Live PSB Status)
         Memindahkan metrik keluar dari Hero agar Hero lega & proporsional
    ═══════════════════════════════════════════════════════════════ --}}
    <div class="bg-[#033629] border-t border-white/10 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
                <div class="lg:col-span-5 grid grid-cols-3 gap-4 divide-x divide-white/10 text-center lg:text-left">
                    <div class="pr-2">
                        <span class="font-display block text-lg sm:text-xl font-extrabold text-amber-300">4 Domain</span>
                        <span class="text-xs text-emerald-100/85 font-medium">Kurikulum Inti</span>
                    </div>
                    <div class="pl-4 pr-2">
                        <span class="font-display block text-lg sm:text-xl font-extrabold text-amber-300">8 Jenjang</span>
                        <span class="text-xs text-emerald-100/85 font-medium">Pra-Iqra ke Al-Qur'an</span>
                    </div>
                    <div class="pl-4">
                        <span class="font-display block text-lg sm:text-xl font-extrabold text-amber-300">Online</span>
                        <span class="text-xs text-emerald-100/85 font-medium">Pantau Wali &amp; PWA</span>
                    </div>
                </div>

                @if(!empty($landingSettings['psb_badge']))
                    @php
                        $psbParts = !empty($landingSettings['psb_info'])
                            ? array_values(array_filter(array_map('trim', preg_split('/(?:\s*[·•]\s*|\s+-\s+)/', $landingSettings['psb_info']))))
                            : [];
                    @endphp
                    <div class="lg:col-span-7 flex items-start gap-3.5 px-5 py-3.5 rounded-2xl bg-amber-400/12 border border-amber-400/30">
                        <span class="relative flex h-2.5 w-2.5 flex-shrink-0 mt-1.5" aria-hidden="true">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-400 opacity-65"></span>
                            <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-amber-400"></span>
                        </span>
                        <div class="flex-1 min-w-0">
                            <span class="block text-sm font-bold text-amber-200 leading-snug">{{ $landingSettings['psb_badge'] }}</span>
                            @if(count($psbParts) > 1)
                                <ul class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-emerald-100/95 mt-1">
                                    @foreach($psbParts as $part)
                                        <li class="inline-flex items-center gap-1.5">
                                            <i class="fa-solid fa-check text-[10px] text-amber-300" aria-hidden="true"></i>
                                            <span>{{ $part }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @elseif(!empty($landingSettings['psb_info']))
                                <span class="block text-xs text-emerald-100/95 leading-relaxed mt-1">{{ $landingSettings['psb_info'] }}</span>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>


    {{-- ═══════════════════════════════════════════════════════════
         2. TENTANG KAMI (#tentang-kami) - Editorial Split + Hairline Visi/Misi
    ═══════════════════════════════════════════════════════════════ --}}
    <section id="tentang-kami" class="py-24 lg:py-28 bg-white pattern-islamic-light">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">

                {{-- Double-Bezel Quote Monument --}}
                <div class="lg:col-span-5 reveal">
                    <div class="p-1.5 rounded-[2rem] bg-emerald-950/5 ring-1 ring-emerald-950/10">
                        <div class="bg-gradient-to-br from-emerald-900 to-[#022c22] rounded-[calc(2rem-0.375rem)] p-8 sm:p-10 text-white relative overflow-hidden">
                            <div class="absolute top-0 right-0 w-44 h-44 bg-amber-400/10 rounded-full blur-3xl pointer-events-none"></div>
                            <div class="arabic-text text-6xl text-amber-400/35 leading-none mb-4 select-none" aria-hidden="true">“</div>
                            <p class="text-base sm:text-lg font-medium leading-relaxed text-emerald-50/95 relative z-10">
                                Membaca Al-Qur'an adalah pelita hati, penenang jiwa, dan bekal hidup terbaik anak kita di dunia dan akhirat.
                            </p>
                            <div class="border-t border-emerald-700/60 mt-7 pt-5 flex items-center space-x-3 relative z-10">
                                <span class="w-11 h-11 rounded-full bg-amber-500 text-emerald-950 flex items-center justify-center font-bold text-sm flex-shrink-0" aria-hidden="true">
                                    <i class="fa-solid fa-mosque"></i>
                                </span>
                                <div>
                                    <span class="text-sm font-bold block text-white">Lembaga Pendidikan Al-Qur'an</span>
                                    <span class="text-xs text-amber-300 font-semibold tracking-wide">{{ $appSettings['nama_tpq'] }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Editorial Story + Open Hairline Visi/Misi --}}
                <div class="lg:col-span-7 space-y-8 reveal reveal-delay-1">
                    <div>
                        <h2 class="font-display text-3xl sm:text-4xl font-extrabold text-emerald-950 tracking-tight leading-[1.12] mb-4">
                            Mengenal Lebih Dekat <span class="text-emerald-700">{{ $appSettings['nama_tpq'] }}</span>
                        </h2>
                        <p class="text-base text-gray-700 leading-relaxed max-w-[65ch]">
                            {{ $landingSettings['tentang_kami'] ?? 'TPQ kami berkomitmen memberikan pengajaran Al-Qur\'an terbaik bagi putra-putri Anda.' }}
                        </p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-8 pt-6 border-t border-emerald-950/10">
                        <div>
                            <div class="inline-flex items-center gap-2 text-emerald-900 font-bold text-sm mb-2.5">
                                <span class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-800 flex items-center justify-center text-xs" aria-hidden="true">
                                    <i class="fa-solid fa-eye"></i>
                                </span>
                                <h3>Visi Kami</h3>
                            </div>
                            <p class="text-sm text-gray-600 leading-relaxed">
                                {{ $landingSettings['visi'] ?? 'Mewujudkan generasi qurani yang cinta Al-Qur\'an dan berakhlak mulia.' }}
                            </p>
                        </div>

                        <div>
                            <div class="inline-flex items-center gap-2 text-emerald-900 font-bold text-sm mb-2.5">
                                <span class="w-8 h-8 rounded-lg bg-amber-100 text-amber-800 flex items-center justify-center text-xs" aria-hidden="true">
                                    <i class="fa-solid fa-bullseye"></i>
                                </span>
                                <h3>Misi Kami</h3>
                            </div>
                            <ul class="space-y-2 text-sm text-gray-600">
                                @if(!empty($landingSettings['misi']) && is_array($landingSettings['misi']))
                                    @foreach($landingSettings['misi'] as $misi)
                                        <li class="flex items-start gap-2">
                                            <i class="fa-solid fa-circle-check text-emerald-700 text-xs mt-1.5 flex-shrink-0"></i>
                                            <span>{{ $misi }}</span>
                                        </li>
                                    @endforeach
                                @else
                                    <li class="flex items-start gap-2">
                                        <i class="fa-solid fa-circle-check text-emerald-700 text-xs mt-1.5 flex-shrink-0"></i>
                                        <span>Menyelenggarakan pembelajaran Al-Qur'an yang terstruktur.</span>
                                    </li>
                                @endif
                            </ul>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>


    {{-- ═══════════════════════════════════════════════════════════
         3. ASYMMETRIC BENTO GRID: 4 PILAR PEMBELAJARAN (#program)
         7+5 / 5+7 Double-Bezel Bento + transparent Sculta WebP renders
    ═══════════════════════════════════════════════════════════════ --}}
    <section id="program" class="py-24 lg:py-28 bg-[#f1f6f4]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="text-center max-w-2xl mx-auto mb-14 reveal">
                <h2 class="font-display text-3xl sm:text-4xl font-extrabold text-emerald-950 tracking-tight mb-4">
                    4 Pilar Domain Pembelajaran
                </h2>
                <p class="text-base text-gray-600 leading-relaxed">
                    Metode belajar terpadu untuk membimbing kefasihan membaca, kekuatan hafalan, praktik ibadah, dan adab islami santri.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

                {{-- Tile 1 (7 col): Baca & Tulis - Featured Horizontal Dark Emerald --}}
                <div class="lg:col-span-7 reveal p-1.5 rounded-[2rem] bg-emerald-950/10 ring-1 ring-emerald-950/10">
                    <div class="h-full rounded-[calc(2rem-0.375rem)] bg-gradient-to-br from-emerald-900 to-[#022c22] p-7 sm:p-9 text-white flex flex-col sm:flex-row items-center gap-6 group">
                        <div class="flex-1 space-y-3 text-center sm:text-left">
                            <h3 class="font-display text-xl sm:text-2xl font-extrabold text-white">Baca &amp; Tulis Al-Qur'an</h3>
                            <p class="text-sm text-emerald-100/90 leading-relaxed">
                                Pembelajaran bertahap metode Iqra hingga kelancaran membaca Al-Qur'an secara tartil dan kaidah menulis huruf hijaiyah.
                            </p>
                        </div>
                        <div class="w-36 h-36 sm:w-40 sm:h-40 shrink-0 flex items-center justify-center">
                            <img src="/models/buku.webp"
                                 onerror="this.onerror=null;this.src='/models/buku.png';"
                                 alt="Ilustrasi 3D Buku Baca dan Tulis Al-Qur'an"
                                 loading="lazy"
                                 class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-500 ease-[cubic-bezier(0.16,1,0.3,1)] drop-shadow-[0_14px_20px_rgba(0,0,0,0.4)]">
                        </div>
                    </div>
                </div>

                {{-- Tile 2 (5 col): Hafalan (Tahfidz) - Clean White Double-Bezel --}}
                <div class="lg:col-span-5 reveal reveal-delay-1 p-1.5 rounded-[2rem] bg-emerald-950/5 ring-1 ring-emerald-950/8">
                    <div class="h-full rounded-[calc(2rem-0.375rem)] bg-white p-7 sm:p-8 flex flex-col justify-between group">
                        <div class="h-32 flex items-center justify-center mb-4">
                            <img src="/models/quran_rehal.webp"
                                 onerror="this.onerror=null;this.src='/models/quran_rehal.png';"
                                 alt="Ilustrasi 3D Mushaf Al-Qur'an di atas Rehal Kayu"
                                 loading="lazy"
                                 class="w-32 h-32 object-contain group-hover:scale-105 transition-transform duration-500 ease-[cubic-bezier(0.16,1,0.3,1)] drop-shadow-md">
                        </div>
                        <div>
                            <h3 class="font-display text-xl font-extrabold text-emerald-950 mb-2">Hafalan (Tahfidz)</h3>
                            <p class="text-sm text-gray-600 leading-relaxed">
                                Setoran hafalan surat pendek Juz 30, doa harian, dan hadist pilihan secara bertahap agar melekat kuat.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Tile 3 (5 col): Praktik Ibadah - Warm Stone Double-Bezel --}}
                <div class="lg:col-span-5 reveal reveal-delay-2 p-1.5 rounded-[2rem] bg-amber-900/8 ring-1 ring-amber-900/10">
                    <div class="h-full rounded-[calc(2rem-0.375rem)] bg-[#fffcf7] p-7 sm:p-8 flex flex-col justify-between group">
                        <div class="h-32 flex items-center justify-center mb-4">
                            <img src="/models/sajadah.webp"
                                 onerror="this.onerror=null;this.src='/models/sajadah.png';"
                                 alt="Ilustrasi 3D Sajadah Ibadah"
                                 loading="lazy"
                                 class="w-32 h-32 object-contain group-hover:scale-105 transition-transform duration-500 ease-[cubic-bezier(0.16,1,0.3,1)] drop-shadow-md">
                        </div>
                        <div>
                            <h3 class="font-display text-xl font-extrabold text-emerald-950 mb-2">Praktik Ibadah</h3>
                            <p class="text-sm text-gray-600 leading-relaxed">
                                Bimbingan langsung tata cara berwudhu dan gerakan sholat wajib maupun sunnah sesuai tuntunan Rasulullah SAW.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Tile 4 (7 col): Halaqah & Kisah - Featured Horizontal Warm Gold --}}
                <div class="lg:col-span-7 reveal reveal-delay-3 p-1.5 rounded-[2rem] bg-amber-900/15 ring-1 ring-amber-900/15">
                    <div class="h-full rounded-[calc(2rem-0.375rem)] bg-gradient-to-br from-amber-600 to-amber-700 p-7 sm:p-9 text-white flex flex-col sm:flex-row items-center gap-6 group">
                        <div class="flex-1 space-y-3 text-center sm:text-left">
                            <h3 class="font-display text-xl sm:text-2xl font-extrabold text-white">Halaqah &amp; Kisah Teladan</h3>
                            <p class="text-sm text-amber-50/95 leading-relaxed">
                                Kajian akhlak ringan, kisah Nabi, sahabat, dan cerita teladan islami untuk menumbuhkan kecintaan pada nilai Islam.
                            </p>
                        </div>
                        <div class="w-36 h-36 sm:w-40 sm:h-40 shrink-0 flex items-center justify-center">
                            <img src="/models/gulungan.webp"
                                 onerror="this.onerror=null;this.src='/models/gulungan.png';"
                                 alt="Ilustrasi 3D Gulungan Kisah Nabi dan Adab"
                                 loading="lazy"
                                 class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-500 ease-[cubic-bezier(0.16,1,0.3,1)] drop-shadow-[0_14px_20px_rgba(0,0,0,0.3)]">
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>


    {{-- ═══════════════════════════════════════════════════════════
         4. INFO PRAKTIS, INTERACTIVE 8-LEVEL STEPPER & PORTAL SANTRI (#kurikulum-portal)
    ═══════════════════════════════════════════════════════════════ --}}
    @php
        $levelItems = $levels->isNotEmpty()
            ? $levels->values()
            : collect([
                (object)['urutan' => 1, 'nama' => 'Pra-Iqra', 'deskripsi' => 'Pengenalan huruf hijaiyah dasar dengan pendekatan ceria.'],
                (object)['urutan' => 2, 'nama' => 'Iqra 1', 'deskripsi' => 'Membaca huruf berharakat fathah tunggal.'],
                (object)['urutan' => 3, 'nama' => 'Iqra 2', 'deskripsi' => 'Membaca huruf bersambung fathah dan kasrah.'],
                (object)['urutan' => 4, 'nama' => 'Iqra 3', 'deskripsi' => 'Membaca kasrah, dammah, sukun, dan tanwin.'],
                (object)['urutan' => 5, 'nama' => 'Iqra 4', 'deskripsi' => 'Membaca mad (panjang/pendek) dan sukun.'],
                (object)['urutan' => 6, 'nama' => 'Iqra 5', 'deskripsi' => 'Membaca qalqalah, tasydid, dan waqaf.'],
                (object)['urutan' => 7, 'nama' => 'Iqra 6', 'deskripsi' => 'Pengenalan tajwid dasar dan tartil awal.'],
                (object)['urutan' => 8, 'nama' => 'Al-Qur\'an', 'deskripsi' => 'Membaca Mushaf Al-Qur\'an secara tartil dan lancar.'],
            ]);
    @endphp
    <section id="kurikulum-portal" class="py-24 lg:py-28 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">

            {{-- Header --}}
            <div class="text-center max-w-2xl mx-auto reveal">
                <h2 class="font-display text-3xl sm:text-4xl font-extrabold text-emerald-950 tracking-tight mb-4">
                    Informasi Praktis &amp; Kurikulum Berjenjang
                </h2>
                <p class="text-base text-gray-600 leading-relaxed">
                    Semua jawaban penting bagi orang tua sebelum mendaftarkan putra-putri, dari jadwal belajar hingga sistem pantau portal santri.
                </p>
            </div>

            {{-- 3-Column Clean Hairline Info Strip (no boxy card soup) --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 pt-8 border-t border-emerald-950/10 reveal">
                <div class="space-y-2.5">
                    <div class="inline-flex items-center gap-2.5 text-emerald-900 font-bold text-base">
                        <span class="w-9 h-9 rounded-xl bg-emerald-900 text-amber-300 flex items-center justify-center text-sm" aria-hidden="true">
                            <i class="fa-solid fa-calendar-days"></i>
                        </span>
                        <h3>Jadwal Belajar (KBM)</h3>
                    </div>
                    <p class="text-sm text-gray-600 leading-relaxed">{{ $jadwalKbm }}</p>
                </div>

                <div class="space-y-2.5">
                    <div class="inline-flex items-center gap-2.5 text-emerald-900 font-bold text-base">
                        <span class="w-9 h-9 rounded-xl bg-amber-600 text-white flex items-center justify-center text-sm" aria-hidden="true">
                            <i class="fa-solid fa-child-reaching"></i>
                        </span>
                        <h3>Usia &amp; Penempatan Level</h3>
                    </div>
                    <p class="text-sm text-gray-600 leading-relaxed">{{ $rentangUsia }}</p>
                </div>

                <div class="space-y-2.5">
                    <div class="inline-flex items-center gap-2.5 text-emerald-900 font-bold text-base">
                        <span class="w-9 h-9 rounded-xl bg-emerald-700 text-white flex items-center justify-center text-sm" aria-hidden="true">
                            <i class="fa-solid fa-hand-holding-heart"></i>
                        </span>
                        <h3>Infaq &amp; Keringanan Biaya</h3>
                    </div>
                    <p class="text-sm text-gray-600 leading-relaxed">{{ $infoInfaq }}</p>
                </div>
            </div>

            {{-- Interactive 8-Level Explorer + Double-Bezel Portal Showcase --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch reveal"
                 x-data="{
                    selectedIdx: 0,
                    levels: @js($levelItems->map(fn ($l) => ['urutan' => $l->urutan, 'nama' => $l->nama, 'deskripsi' => $l->deskripsi ?? 'Pembelajaran bertahap sesuai kemampuan santri.'])->values())
                 }">

                {{-- Interactive Level Selector --}}
                <div class="lg:col-span-7 bg-[#f8faf9] rounded-[2rem] p-7 sm:p-9 border border-emerald-950/8 flex flex-col justify-between space-y-6">
                    <div class="space-y-4">
                        <div>
                            <h3 class="font-display text-2xl font-extrabold text-emerald-950 mb-2">
                                8 Jenjang Belajar Terukur
                            </h3>
                            <p class="text-sm text-gray-600 leading-relaxed">
                                Ketuk salah satu jenjang di bawah untuk melihat target materi santri dari tingkat dasar hingga lancar membaca Al-Qur'an.
                            </p>
                        </div>

                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5" role="tablist" aria-label="Daftar 8 Jenjang Kurikulum">
                            @foreach($levelItems as $idx => $lvl)
                                <button type="button"
                                        role="tab"
                                        :aria-selected="(selectedIdx === {{ $idx }}).toString()"
                                        @click="selectedIdx = {{ $idx }}"
                                        :class="selectedIdx === {{ $idx }} ? 'bg-emerald-900 text-white border-emerald-900 shadow-sm' : 'bg-white text-emerald-950 border-emerald-950/10 hover:border-emerald-600'"
                                        class="px-3 py-2.5 rounded-xl border text-left transition-all duration-200 flex items-center gap-2 cursor-pointer focus-visible:outline-2 focus-visible:outline-emerald-700">
                                    <span class="w-6 h-6 rounded-full text-xs font-bold flex items-center justify-center shrink-0"
                                          :class="selectedIdx === {{ $idx }} ? 'bg-amber-500 text-emerald-950' : 'bg-emerald-100 text-emerald-900'">
                                        {{ $lvl->urutan }}
                                    </span>
                                    <span class="text-xs sm:text-sm font-bold">{{ $lvl->nama }}</span>
                                </button>
                            @endforeach
                        </div>

                        {{-- Active Level Detail Panel --}}
                        <div class="p-4 rounded-2xl bg-white border border-emerald-950/10 flex items-start gap-3">
                            <span class="w-8 h-8 rounded-xl bg-amber-100 text-amber-800 flex items-center justify-center text-xs font-extrabold shrink-0 mt-0.5"
                                  x-text="levels[selectedIdx]?.urutan"></span>
                            <div>
                                <div class="text-sm font-extrabold text-emerald-950" x-text="'Tahap ' + (levels[selectedIdx]?.nama ?? '')"></div>
                                <p class="text-sm text-gray-600 mt-0.5 leading-relaxed" x-text="levels[selectedIdx]?.deskripsi"></p>
                            </div>
                        </div>
                    </div>

                    {{-- Masyarakat & Donatur Callout --}}
                    <div class="pt-5 border-t border-emerald-950/10 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <p class="text-xs sm:text-sm text-gray-700">
                            <strong class="text-emerald-950">Masyarakat &amp; Donatur:</strong> Ingin berwakaf mushaf, rehal, atau beasiswa santri?
                        </p>
                        <a href="{{ $waDonatur }}" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white hover:bg-emerald-50 border border-emerald-950/15 text-emerald-900 text-xs font-bold transition-colors whitespace-nowrap self-start sm:self-auto">
                            <i class="fa-brands fa-whatsapp text-emerald-700"></i>
                            <span>Salurkan Dukungan</span>
                        </a>
                    </div>
                </div>

                {{-- Double-Bezel Portal & Bintang8 Showcase --}}
                <div class="lg:col-span-5 p-1.5 rounded-[2rem] bg-emerald-950/10 ring-1 ring-emerald-950/10">
                    <div class="h-full rounded-[calc(2rem-0.375rem)] bg-gradient-to-br from-emerald-900 to-[#022c22] p-7 sm:p-8 text-white relative overflow-hidden flex flex-col items-center justify-center text-center">
                        <div class="absolute inset-0 pattern-islamic opacity-50 pointer-events-none"></div>
                        <div class="relative z-10 flex flex-col items-center">
                            <img src="/models/bintang8.webp"
                                 onerror="this.onerror=null;this.src='/models/bintang8.png';"
                                 alt="Lencana Bintang Delapan Rub el Hizb Portal Santri"
                                 loading="lazy"
                                 class="w-32 h-32 object-contain mb-4 drop-shadow-[0_12px_24px_rgba(0,0,0,0.45)]">
                            <h3 class="font-display text-xl font-extrabold text-white mb-2">Motivasi &amp; Lencana Santri</h3>
                            <p class="text-sm text-emerald-100/90 leading-relaxed mb-5 max-w-sm">
                                Anak belajar penuh semangat dengan poin kehadiran, flashcard doa, dan lencana seperti <em>Rajin Mengaji</em> serta <em>Hafidz Cilik</em> yang terpantau orang tua.
                            </p>
                            <div class="flex flex-wrap justify-center gap-2 text-xs font-semibold">
                                <span class="px-3 py-1 rounded-full bg-white/10 border border-white/15 text-amber-200"><i class="fa-solid fa-book-open mr-1"></i>Al-Qur'an &amp; Doa</span>
                                <span class="px-3 py-1 rounded-full bg-white/10 border border-white/15 text-emerald-100"><i class="fa-solid fa-chart-line mr-1"></i>Rapor Online</span>
                                <span class="px-3 py-1 rounded-full bg-white/10 border border-white/15 text-amber-200"><i class="fa-solid fa-wifi mr-1"></i>Mode Offline PWA</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>


    {{-- ═══════════════════════════════════════════════════════════
         5. KEUNGGULAN (#keunggulan) - Vertical Header + Open 2x2 Grid
    ═══════════════════════════════════════════════════════════════ --}}
    <section id="keunggulan" class="py-24 lg:py-28 bg-[#f1f6f4]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="text-center max-w-2xl mx-auto mb-14 reveal">
                <h2 class="font-display text-3xl sm:text-4xl font-extrabold text-emerald-950 tracking-tight mb-4">
                    Mengapa Memilih <span class="text-amber-700">{{ $appSettings['nama_tpq'] }}</span>
                </h2>
                <p class="text-base text-gray-600 leading-relaxed">
                    Memadukan kenyamanan sistem pembelajaran modern dengan nilai tarbiyah islami yang orisinil dan terukur.
                </p>
            </div>

            @php
                $keunggulanIcons = ['fa-layer-group', 'fa-mobile-screen', 'fa-chalkboard-user', 'fa-heart'];
            @endphp
            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-10 gap-y-8 border-t border-emerald-950/10 pt-10">
                @if(!empty($landingSettings['poin_keunggulan']) && is_array($landingSettings['poin_keunggulan']))
                    @foreach($landingSettings['poin_keunggulan'] as $index => $poin)
                        <div class="reveal reveal-delay-{{ ($index % 3) + 1 }} flex items-start gap-5 p-6 rounded-2xl bg-white/80 border border-emerald-950/8">
                            <div class="w-11 h-11 rounded-xl bg-emerald-900 text-amber-300 flex items-center justify-center text-base flex-shrink-0" aria-hidden="true">
                                <i class="fa-solid {{ $keunggulanIcons[$index % count($keunggulanIcons)] }}"></i>
                            </div>
                            <div>
                                <h3 class="font-display text-lg font-bold text-emerald-950 mb-1.5">{{ $poin['title'] ?? 'Keunggulan' }}</h3>
                                <p class="text-sm text-gray-600 leading-relaxed">{{ $poin['desc'] ?? '' }}</p>
                            </div>
                        </div>
                    @endforeach
                @else
                    @php
                        $fallbackPoin = [
                            ['icon' => 'fa-layer-group', 'title' => 'Kurikulum Terarah', 'desc' => 'Pengajaran berjenjang dari Pra-Iqra hingga Al-Qur\'an menyesuaikan kemampuan anak.'],
                            ['icon' => 'fa-mobile-screen', 'title' => 'Pantau Progress Online', 'desc' => 'Orang tua dapat memantau perkembangan hafalan, nilai, dan kehadiran anak kapan saja.'],
                            ['icon' => 'fa-chalkboard-user', 'title' => 'Pengajar Berpengalaman', 'desc' => 'Ustadz dan Ustadzah berpengalaman dan sabar dalam membimbing santri.'],
                            ['icon' => 'fa-heart', 'title' => 'Lingkungan Islami', 'desc' => 'Suasana belajar yang nyaman, islami, ramah anak, dan penuh kasih sayang.'],
                        ];
                    @endphp
                    @foreach($fallbackPoin as $i => $fp)
                        <div class="reveal reveal-delay-{{ ($i % 3) + 1 }} flex items-start gap-5 p-6 rounded-2xl bg-white/80 border border-emerald-950/8">
                            <div class="w-11 h-11 rounded-xl bg-emerald-900 text-amber-300 flex items-center justify-center text-base flex-shrink-0" aria-hidden="true">
                                <i class="fa-solid {{ $fp['icon'] }}"></i>
                            </div>
                            <div>
                                <h3 class="font-display text-lg font-bold text-emerald-950 mb-1.5">{{ $fp['title'] }}</h3>
                                <p class="text-sm text-gray-600 leading-relaxed">{{ $fp['desc'] }}</p>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </section>


    {{-- ═══════════════════════════════════════════════════════════
         6. GALERI KEGIATAN (#galeri) - Asymmetric Featured Masonry Grid
    ═══════════════════════════════════════════════════════════════ --}}
    @if(!$galleries->isEmpty())
    <section id="galeri" class="py-24 lg:py-28 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="text-center max-w-xl mx-auto mb-14 reveal">
                <h2 class="font-display text-3xl sm:text-4xl font-extrabold text-emerald-950 tracking-tight mb-4">
                    Dokumentasi Aktivitas Santri
                </h2>
                <p class="text-base text-gray-600">Momen keceriaan, belajar mengaji, dan pembiasaan ibadah para santri kami.</p>
            </div>

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
                @foreach($galleries as $index => $gal)
                    <figure class="reveal reveal-delay-{{ ($index % 4) + 1 }} {{ $index === 0 ? 'col-span-2 lg:row-span-2' : '' }} flex flex-col">
                        <button type="button"
                                @click="openLightbox({{ $index }})"
                                aria-label="Perbesar foto {{ $gal->judul ?? 'Dokumentasi Santri' }}"
                                class="w-full {{ $index === 0 ? 'aspect-[4/3] lg:h-full' : 'aspect-[4/3]' }} rounded-2xl overflow-hidden bg-emerald-50 border border-emerald-950/8 group cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700">
                            <img src="{{ $gal->gambar }}" alt="{{ $gal->judul ?? 'Foto Kegiatan Santri' }}" loading="lazy"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-[cubic-bezier(0.16,1,0.3,1)]">
                        </button>
                        <figcaption class="mt-2 px-1">
                            <span class="text-xs sm:text-sm font-bold text-emerald-950 block leading-snug">{{ $gal->judul ?? 'Dokumentasi Kegiatan' }}</span>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>
    @endif


    {{-- ═══════════════════════════════════════════════════════════
         7. TESTIMONI (#testimoni) - Asymmetric 1+2 Editorial Quotes + CTA Strip
    ═══════════════════════════════════════════════════════════════ --}}
    @if(!$testimonials->isEmpty())
    <section id="testimoni" class="py-24 lg:py-28 bg-[#f8faf9]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="text-center max-w-xl mx-auto mb-14 reveal">
                <h2 class="font-display text-3xl sm:text-4xl font-extrabold text-emerald-950 tracking-tight mb-4">
                    Kesan Orang Tua Wali
                </h2>
                <p class="text-base text-gray-600">Kata mereka yang telah mempercayakan pendidikan Al-Qur'an anaknya kepada kami.</p>
            </div>

            @php
                $leadTestimonial = $testimonials->first();
                $otherTestimonials = $testimonials->slice(1);
            @endphp

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
                {{-- Lead Featured Quote (7 col) --}}
                @if($leadTestimonial)
                    <div x-data="{ expanded: false }" class="{{ $otherTestimonials->isEmpty() ? 'lg:col-span-12' : 'lg:col-span-7' }} reveal p-1.5 rounded-[2rem] bg-emerald-950/8 ring-1 ring-emerald-950/10">
                        <div class="h-full rounded-[calc(2rem-0.375rem)] bg-white p-8 sm:p-10 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between mb-6">
                                    <span class="font-serif text-5xl text-emerald-700/25 leading-none select-none" aria-hidden="true">“</span>
                                    <div class="flex items-center gap-1 text-amber-500" aria-label="Rating {{ min(($leadTestimonial->rating ?? 5), 5) }} dari 5 bintang">
                                        @for($s = 1; $s <= min(($leadTestimonial->rating ?? 5), 5); $s++)
                                            <i class="fa-solid fa-star text-xs" aria-hidden="true"></i>
                                        @endfor
                                    </div>
                                </div>

                                @php $leadLong = mb_strlen($leadTestimonial->isi) > 220; @endphp
                                <blockquote class="text-base sm:text-lg text-emerald-950 leading-relaxed font-medium">
                                    <span x-show="!expanded">{{ Str::limit($leadTestimonial->isi, 220) }}</span>
                                    @if($leadLong)
                                        <span x-show="expanded" style="display: none;">{{ $leadTestimonial->isi }}</span>
                                    @endif
                                </blockquote>
                                @if($leadLong)
                                    <button type="button" @click="expanded = !expanded" class="mt-3 text-xs font-bold text-emerald-800 hover:text-amber-700 underline underline-offset-2">
                                        <span x-text="expanded ? 'Tutup' : 'Baca selengkapnya'"></span>
                                    </button>
                                @endif
                            </div>

                            <div class="border-t border-emerald-950/10 mt-8 pt-5 flex items-center gap-3.5">
                                @if($leadTestimonial->foto)
                                    <img src="{{ $leadTestimonial->foto }}" alt="{{ $leadTestimonial->nama }}" loading="lazy" class="w-11 h-11 rounded-full object-cover ring-2 ring-emerald-100 flex-shrink-0">
                                @else
                                    <div class="w-11 h-11 rounded-full bg-emerald-900 text-amber-300 flex items-center justify-center font-bold text-sm flex-shrink-0" aria-hidden="true">
                                        {{ strtoupper(mb_substr($leadTestimonial->nama, 0, 1)) }}
                                    </div>
                                @endif
                                <div>
                                    <h3 class="text-sm font-extrabold text-emerald-950">{{ $leadTestimonial->nama }}</h3>
                                    <span class="text-xs text-gray-600 font-medium block mt-0.5">{{ $leadTestimonial->role }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Companion Quotes Stack (5 col) --}}
                @if($otherTestimonials->isNotEmpty())
                    <div class="lg:col-span-5 flex flex-col gap-6">
                        @foreach($otherTestimonials as $i => $test)
                            @php $isLong = mb_strlen($test->isi) > 155; @endphp
                            <div x-data="{ expanded: false }" class="reveal reveal-delay-{{ ($i % 2) + 1 }} flex-1 bg-white border border-emerald-950/10 rounded-[1.5rem] p-6 sm:p-7 flex flex-col justify-between">
                                <div class="space-y-2.5">
                                    <div class="flex items-center gap-0.5 text-amber-500" aria-label="Rating {{ min(($test->rating ?? 5), 5) }} dari 5 bintang">
                                        @for($s = 1; $s <= min(($test->rating ?? 5), 5); $s++)
                                            <i class="fa-solid fa-star text-xs" aria-hidden="true"></i>
                                        @endfor
                                    </div>
                                    <blockquote class="text-sm text-gray-700 leading-relaxed">
                                        <span x-show="!expanded">“{{ Str::limit($test->isi, 155) }}”</span>
                                        @if($isLong)
                                            <span x-show="expanded" style="display: none;">“{{ $test->isi }}”</span>
                                        @endif
                                    </blockquote>
                                    @if($isLong)
                                        <button type="button" @click="expanded = !expanded" class="text-xs font-bold text-emerald-800 hover:text-amber-700 underline underline-offset-2">
                                            <span x-text="expanded ? 'Tutup' : 'Baca selengkapnya'"></span>
                                        </button>
                                    @endif
                                </div>

                                <div class="border-t border-gray-100 mt-5 pt-4 flex items-center gap-3">
                                    @if($test->foto)
                                        <img src="{{ $test->foto }}" alt="{{ $test->nama }}" loading="lazy" class="w-9 h-9 rounded-full object-cover ring-1 ring-emerald-100 flex-shrink-0">
                                    @else
                                        <div class="w-9 h-9 rounded-full bg-emerald-100 text-emerald-900 flex items-center justify-center font-bold text-xs flex-shrink-0" aria-hidden="true">
                                            {{ strtoupper(mb_substr($test->nama, 0, 1)) }}
                                        </div>
                                    @endif
                                    <div>
                                        <h3 class="text-sm font-bold text-emerald-950">{{ $test->nama }}</h3>
                                        <span class="text-xs text-gray-600 block">{{ $test->role }}</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Mid-Page Conversion Strip --}}
            <div class="mt-14 p-1.5 rounded-[2rem] bg-emerald-950/10 ring-1 ring-emerald-950/10 reveal">
                <div class="rounded-[calc(2rem-0.375rem)] bg-gradient-to-r from-[#022c22] to-emerald-900 p-7 sm:p-10 text-white flex flex-col md:flex-row items-center justify-between gap-6">
                    <div class="text-center md:text-left">
                        <h3 class="font-display text-xl sm:text-2xl font-extrabold text-white mb-1.5">Siap Memulai Perjalanan Mengaji Anak Anda?</h3>
                        <p class="text-sm text-emerald-100/90">Pendaftaran online butuh 2 menit. Pengurus kami akan menghubungi Anda via WhatsApp.</p>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-3 w-full md:w-auto shrink-0">
                        <a href="{{ route('daftar.create') }}"
                           class="group inline-flex items-center justify-center gap-2.5 pl-6 pr-2 py-2.5 bg-amber-500 hover:bg-amber-600 text-emerald-950 text-sm font-extrabold rounded-full transition-all duration-300 ease-[cubic-bezier(0.32,0.72,0,1)] whitespace-nowrap">
                            <span>Daftar Sekarang</span>
                            <span class="w-7 h-7 rounded-full bg-emerald-950/15 flex items-center justify-center transition-transform duration-300 group-hover:translate-x-0.5" aria-hidden="true">
                                <i class="fa-solid fa-arrow-right text-xs"></i>
                            </span>
                        </a>
                        <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-white/10 hover:bg-white/20 border border-white/20 text-white text-sm font-bold rounded-full transition-colors whitespace-nowrap">
                            <i class="fa-brands fa-whatsapp text-emerald-300"></i>
                            <span>Tanya via WhatsApp</span>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </section>
    @endif


    {{-- ═══════════════════════════════════════════════════════════
         8. PENGURUS (#pengurus) - Soft Sage Surface with Double-Bezel Portraits
    ═══════════════════════════════════════════════════════════════ --}}
    @if(!$pengurusList->isEmpty())
    <section id="pengurus" class="py-24 lg:py-28 bg-[#eef4f1]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-xl mx-auto mb-14 reveal">
                <h2 class="font-display text-3xl sm:text-4xl font-extrabold text-emerald-950 tracking-tight mb-4">
                    Ustadz &amp; Ustadzah Pengajar
                </h2>
                <p class="text-base text-gray-600">Bimbingan tulus untuk perkembangan akhlak dan kelancaran mengaji santri.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 max-w-5xl mx-auto">
                @foreach($pengurusList as $i => $peng)
                    <div class="reveal reveal-delay-{{ ($i % 3) + 1 }} p-1.5 rounded-[2rem] bg-emerald-950/6 ring-1 ring-emerald-950/8">
                        <div class="h-full bg-white rounded-[calc(2rem-0.375rem)] text-center p-7 flex flex-col items-center">
                            <div class="mb-5 p-1 rounded-full ring-2 ring-amber-500/35">
                                @if($peng->foto)
                                    <img src="{{ $peng->foto }}" alt="{{ $peng->nama }}" loading="lazy" class="w-24 h-24 rounded-full object-cover">
                                @else
                                    <div class="w-24 h-24 rounded-full bg-emerald-900 text-amber-300 flex items-center justify-center font-extrabold text-2xl" aria-hidden="true">
                                        {{ strtoupper(mb_substr($peng->nama, 0, 1)) }}
                                    </div>
                                @endif
                            </div>
                            <h3 class="font-display text-base font-bold text-emerald-950 leading-snug">{{ $peng->nama }}</h3>
                            <span class="text-xs text-amber-700 font-bold block mt-1.5 tracking-wide">{{ $peng->jabatan }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif


    {{-- ═══════════════════════════════════════════════════════════
         9. KONTAK & LOKASI (#kontak)
    ═══════════════════════════════════════════════════════════════ --}}
    <section id="kontak" class="py-24 lg:py-28 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">

                {{-- Contact Details --}}
                <div class="lg:col-span-5 space-y-7 reveal">
                    <div>
                        <h2 class="font-display text-3xl sm:text-4xl font-extrabold text-emerald-950 tracking-tight mb-3">
                            Hubungi TPQ Kami
                        </h2>
                        <p class="text-base text-gray-600 leading-relaxed">
                            Punya pertanyaan seputar kurikulum, pendaftaran, atau jadwal kegiatan? Silakan hubungi kami langsung.
                        </p>
                    </div>

                    <div class="space-y-5 pt-2 border-t border-emerald-950/10">
                        <div class="flex items-start gap-4">
                            <span class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-800 flex items-center justify-center flex-shrink-0 text-base" aria-hidden="true">
                                <i class="fa-solid fa-map-location-dot"></i>
                            </span>
                            <div>
                                <h4 class="text-sm font-bold text-emerald-950 mb-1">Alamat Lengkap</h4>
                                <p class="text-sm text-gray-600 leading-relaxed">{{ $landingSettings['alamat'] }}</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <span class="w-10 h-10 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center flex-shrink-0 text-base" aria-hidden="true">
                                <i class="fa-solid fa-clock"></i>
                            </span>
                            <div>
                                <h4 class="text-sm font-bold text-emerald-950 mb-1">Jam Operasional Pendaftaran</h4>
                                <p class="text-sm text-gray-600">{{ $landingSettings['jam_operasional'] }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3 pt-1">
                        <a href="https://wa.me/{{ $waClean }}?text={{ urlencode('Assalamu\'alaikum, mohon info pendaftaran santri baru.') }}" target="_blank" rel="noopener noreferrer"
                           class="px-6 py-3.5 rounded-full bg-emerald-900 hover:bg-emerald-800 text-white text-sm font-bold transition-colors flex items-center justify-center gap-2 cursor-pointer whitespace-nowrap">
                            <i class="fa-brands fa-whatsapp text-base text-emerald-300"></i>
                            <span>Tanya via WhatsApp</span>
                        </a>
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', (string) $landingSettings['no_telpon']) }}"
                           class="px-6 py-3.5 rounded-full bg-stone-100 hover:bg-stone-200 text-emerald-950 text-sm font-bold transition-colors flex items-center justify-center gap-2 cursor-pointer whitespace-nowrap">
                            <i class="fa-solid fa-phone text-xs"></i>
                            <span>Telepon Langsung</span>
                        </a>
                    </div>

                    <div class="pt-3 border-t border-emerald-950/10">
                        <a href="{{ route('daftar.create') }}"
                           class="group inline-flex items-center gap-3 pl-6 pr-2 py-2.5 bg-amber-600 hover:bg-amber-700 text-white font-bold rounded-full transition-all duration-300 ease-[cubic-bezier(0.32,0.72,0,1)] text-sm cursor-pointer">
                            <span>Daftar Sekarang</span>
                            <span class="w-8 h-8 rounded-full bg-white/20 flex items-center justify-center transition-transform duration-300 group-hover:translate-x-0.5" aria-hidden="true">
                                <i class="fa-solid fa-arrow-right text-xs"></i>
                            </span>
                        </a>
                    </div>
                </div>

                {{-- Double-Bezel Google Maps Container --}}
                <div class="lg:col-span-7 reveal reveal-delay-1" x-data="{ mapActive: false }">
                    <div class="p-1.5 rounded-[2rem] bg-emerald-950/6 ring-1 ring-emerald-950/10">
                        <div class="relative rounded-[calc(2rem-0.375rem)] overflow-hidden h-80 sm:h-[430px] bg-stone-100">
                            @if(!empty($landingSettings['maps_embed_url']))
                                <iframe src="{{ $landingSettings['maps_embed_url'] }}"
                                        width="100%" height="100%" style="border:0;"
                                        :class="mapActive ? 'pointer-events-auto' : 'pointer-events-none sm:pointer-events-auto'"
                                        sandbox="allow-scripts allow-same-origin allow-popups"
                                        allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                                        title="Lokasi {{ $appSettings['nama_tpq'] }}"></iframe>
                                <button type="button"
                                        x-show="!mapActive"
                                        @click="mapActive = true"
                                        class="sm:hidden absolute bottom-3 right-3 px-4 py-2 rounded-full bg-emerald-950/90 text-white text-xs font-semibold shadow-lg backdrop-blur-sm">
                                    <i class="fa-solid fa-hand-pointer mr-1 text-amber-300"></i> Ketuk untuk geser peta
                                </button>
                            @else
                                <div class="w-full h-full flex flex-col items-center justify-center text-center p-8 text-gray-500">
                                    <i class="fa-solid fa-map-marked-alt text-4xl mb-3"></i>
                                    <span class="text-sm">Peta lokasi belum dikonfigurasi.</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>


    {{-- ═══════════════════════════════════════════════════════════
         ALPINE.JS LIGHTBOX OVERLAY
    ═══════════════════════════════════════════════════════════════ --}}
    <div x-show="lightboxOpen"
         role="dialog"
         aria-modal="true"
         aria-label="Pratinjau foto galeri"
         x-transition:enter="transition ease-out duration-250"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-[100] bg-emerald-950/95 backdrop-blur-sm flex items-center justify-center p-4 sm:p-6"
         style="display: none;"
         @keydown.escape.window="lightboxOpen && closeLightbox()"
         @keydown.left.window="lightboxOpen && prev()"
         @keydown.right.window="lightboxOpen && next()">

        <button type="button" @click="closeLightbox()"
                aria-label="Tutup pratinjau galeri"
                class="absolute top-4 right-4 w-11 h-11 rounded-full bg-white/15 hover:bg-white/25 text-white flex items-center justify-center text-lg focus-visible:outline-2 focus-visible:outline-white transition">
            <i class="fa-solid fa-xmark"></i>
        </button>

        <div class="relative max-w-4xl w-full max-h-[85vh] flex flex-col items-center select-none"
             @click.outside="closeLightbox()">
            <div class="relative w-full flex items-center justify-center">
                <button type="button" @click.stop="prev()"
                        aria-label="Foto sebelumnya"
                        class="absolute left-2 sm:left-4 w-11 h-11 rounded-full bg-black/50 text-white hover:bg-black/75 flex items-center justify-center focus-visible:outline-2 focus-visible:outline-white transition">
                    <i class="fa-solid fa-chevron-left text-sm sm:text-base"></i>
                </button>
                <img :src="lightboxOpen ? activeImg : ''" :alt="activeTitle" class="max-w-full max-h-[75vh] object-contain rounded-2xl shadow-2xl">
                <button type="button" @click.stop="next()"
                        aria-label="Foto berikutnya"
                        class="absolute right-2 sm:right-4 w-11 h-11 rounded-full bg-black/50 text-white hover:bg-black/75 flex items-center justify-center focus-visible:outline-2 focus-visible:outline-white transition">
                    <i class="fa-solid fa-chevron-right text-sm sm:text-base"></i>
                </button>
            </div>
            <div class="mt-4 text-center text-emerald-100 max-w-md px-4">
                <p class="text-sm font-bold truncate" x-text="activeTitle || 'Dokumentasi'"></p>
                <span class="text-xs text-amber-300 font-semibold mt-1 block" x-text="images.length ? `${activeIndex + 1} / ${images.length}` : ''"></span>
            </div>
        </div>
    </div>

</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('galleryData', () => ({
            lightboxOpen: false,
            activeIndex: 0,
            images: @json($galleries->map(fn($g) => ['src' => $g->gambar, 'title' => $g->judul ?? 'Dokumentasi'])->values()),

            get activeImg()   { return this.images[this.activeIndex]?.src ?? ''; },
            get activeTitle() { return this.images[this.activeIndex]?.title ?? ''; },

            openLightbox(index) {
                if (!this.images.length) return;
                this.activeIndex = index;
                this.lightboxOpen = true;
                document.body.style.overflow = 'hidden';
            },
            next() {
                if (!this.images.length) return;
                this.activeIndex = (this.activeIndex + 1) % this.images.length;
            },
            prev() {
                if (!this.images.length) return;
                this.activeIndex = (this.activeIndex - 1 + this.images.length) % this.images.length;
            },
            closeLightbox() {
                this.lightboxOpen = false;
                document.body.style.overflow = '';
            },
        }));
    });
</script>

{{-- Lazy 3D Hero loader: 1 self-hosted Vite model-viewer + Save-Data/RAM/WebGL guard + offscreen pause --}}
<script>
    (function () {
        const slot = document.querySelector('.mv-slot[data-mv]');
        if (!slot) return;

        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const conn = navigator.connection || navigator.mozConnection || navigator.webkitConnection;
        const slowNet = !!(conn && (conn.saveData || /^(slow-2g|2g)$/.test(conn.effectiveType || '')));
        const lowMem = (navigator.deviceMemory !== undefined && navigator.deviceMemory < 4);
        const lowCpu = (navigator.hardwareConcurrency !== undefined && navigator.hardwareConcurrency < 4);

        let webgl = false;
        try {
            const c = document.createElement('canvas');
            webgl = !!(c.getContext('webgl2') || c.getContext('webgl'));
        } catch (e) {}

        if (reduceMotion || slowNet || lowMem || lowCpu || !webgl) {
            return;
        }

        let viewerEl = null;
        let initialized = false;

        function mount3D() {
            if (initialized) return;
            initialized = true;

            import(@json(\Illuminate\Support\Facades\Vite::asset('resources/js/landing-3d.js')))
                .then(() => {
                    const name = slot.dataset.mv;
                    const mv = document.createElement('model-viewer');
                    mv.setAttribute('src', '/models/' + name + '.glb');
                    mv.setAttribute('poster', '/models/' + name + '.webp');
                    mv.setAttribute('alt', slot.getAttribute('aria-label') || 'Model 3D Kubah Masjid');
                    mv.setAttribute('camera-controls', '');
                    mv.setAttribute('disable-zoom', '');
                    mv.setAttribute('interaction-prompt', 'none');
                    mv.setAttribute('shadow-intensity', '0.5');
                    mv.setAttribute('shadow-softness', '0.8');
                    mv.setAttribute('environment-image', 'neutral');
                    mv.setAttribute('auto-rotate', '');
                    mv.setAttribute('auto-rotate-delay', '1200');
                    mv.setAttribute('rotation-per-second', '14deg');
                    mv.setAttribute('camera-orbit', '32deg 74deg auto');

                    mv.addEventListener('error', () => {
                        mv.remove();
                    }, { once: true });

                    mv.addEventListener('load', () => {
                        const posterImg = slot.querySelector('.mv-poster');
                        if (posterImg) posterImg.remove();
                        const hint = document.getElementById('hero-3d-hint');
                        if (hint) hint.classList.remove('hidden');
                    }, { once: true });

                    viewerEl = mv;
                    slot.appendChild(mv);
                })
                .catch(() => {});
        }

        const io = new IntersectionObserver((entries) => {
            entries.forEach((e) => {
                if (e.isIntersecting) {
                    mount3D();
                    if (viewerEl) viewerEl.setAttribute('auto-rotate', '');
                } else if (viewerEl) {
                    viewerEl.removeAttribute('auto-rotate');
                }
            });
        }, { rootMargin: '150px' });

        io.observe(slot);
    })();
</script>
@endsection
