@extends('layouts.public')

@section('title', 'Pendaftaran Berhasil')

@section('content')
<div class="bg-[#f8faf9] pattern-islamic-light min-h-screen flex items-center">
<div class="max-w-2xl mx-auto px-4 py-14 sm:py-20 w-full">

    {{-- Double-Bezel Main Card --}}
    <div class="p-1.5 rounded-[2rem] bg-emerald-950/6 ring-1 ring-emerald-950/10">
        <div class="bg-white rounded-[calc(2rem-0.375rem)] overflow-hidden">

            {{-- Brand accent bar --}}
            <div class="h-1.5 bg-gradient-to-r from-emerald-900 via-emerald-700 to-amber-500"></div>

            <div class="p-8 sm:p-12 text-center">

                {{-- Success Icon Animation --}}
                <div class="flex justify-center mb-8">
                    <div class="animate-check-pulse w-24 h-24 rounded-full bg-emerald-50 flex items-center justify-center">
                        <div class="animate-scale-in w-16 h-16 rounded-full bg-emerald-900 text-amber-300 flex items-center justify-center">
                            <i class="fa-solid fa-check text-2xl"></i>
                        </div>
                    </div>
                </div>

                {{-- Duplicate warning --}}
                @if($isDuplicate)
                    <div class="mb-7 p-4 bg-amber-50 border border-amber-200 rounded-2xl text-sm text-amber-900 flex items-start gap-3 text-left" role="status">
                        <i class="fa-solid fa-circle-exclamation text-amber-600 text-lg mt-0.5 flex-shrink-0"></i>
                        <div>
                            <span class="font-bold block mb-1">Pemberitahuan Pendaftaran</span>
                            <span class="leading-relaxed text-amber-800">Sepertinya Anda baru saja melakukan pendaftaran dalam 24 jam terakhir. Jangan khawatir, tim kami sudah menerima data Anda dan akan segera menghubungi Anda.</span>
                        </div>
                    </div>
                @endif

                {{-- Success message --}}
                <div class="mb-8">
                    <h1 class="font-display text-2xl sm:text-3xl font-extrabold text-emerald-950 mb-3 tracking-tight">
                        Pendaftaran Berhasil Terkirim!
                    </h1>
                    <p class="text-base text-gray-600 leading-relaxed max-w-md mx-auto">
                        Terima kasih, data calon santri
                        <strong class="font-extrabold text-emerald-900">{{ $nama }}</strong>
                        sudah berhasil terekam dalam sistem kami.
                    </p>
                </div>

                {{-- Next Steps --}}
                <div class="bg-[#f8faf9] border border-emerald-950/10 rounded-2xl p-6 mb-8 text-left">
                    <h2 class="font-display text-sm font-extrabold text-emerald-950 mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-list-check text-emerald-700"></i>
                        Langkah Selanjutnya
                    </h2>
                    <ol class="space-y-3.5">
                        <li class="flex items-start gap-3">
                            <span class="w-6 h-6 rounded-full bg-emerald-900 text-white text-xs font-bold flex items-center justify-center flex-shrink-0 mt-0.5">1</span>
                            <div>
                                <span class="text-sm font-bold text-emerald-950 block">Tim akan menghubungi Anda</span>
                                <span class="text-xs text-gray-600">Pengurus akan menghubungi via WhatsApp dalam 1x24 jam kerja.</span>
                            </div>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="w-6 h-6 rounded-full bg-emerald-900 text-white text-xs font-bold flex items-center justify-center flex-shrink-0 mt-0.5">2</span>
                            <div>
                                <span class="text-sm font-bold text-emerald-950 block">Verifikasi data &amp; orientasi</span>
                                <span class="text-xs text-gray-600">Jadwal orientasi dan penempatan level akan dikonfirmasi bersama.</span>
                            </div>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="w-6 h-6 rounded-full bg-amber-600 text-white text-xs font-bold flex items-center justify-center flex-shrink-0 mt-0.5">3</span>
                            <div>
                                <span class="text-sm font-bold text-emerald-950 block">Santri siap belajar</span>
                                <span class="text-xs text-gray-600">Akun portal santri dibuat dan perjalanan belajar Al-Qur'an dimulai.</span>
                            </div>
                        </li>
                    </ol>
                </div>

                {{-- CTAs --}}
                <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
                    <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer"
                       class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-7 py-3.5 bg-emerald-900 hover:bg-emerald-800 text-white text-sm font-bold rounded-full transition-colors cursor-pointer whitespace-nowrap">
                        <i class="fa-brands fa-whatsapp text-base text-emerald-300"></i>
                        <span>Hubungi WhatsApp Kami</span>
                    </a>
                    <a href="{{ route('daftar.create') }}"
                       class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3.5 bg-amber-50 hover:bg-amber-100 border border-amber-200 text-amber-900 text-sm font-bold rounded-full transition-colors cursor-pointer whitespace-nowrap">
                        <i class="fa-solid fa-user-plus text-xs"></i>
                        <span>Daftarkan Anak Lain</span>
                    </a>
                    <a href="{{ route('landing') }}"
                       class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3.5 bg-stone-100 hover:bg-stone-200 text-emerald-950 text-sm font-bold rounded-full transition-colors cursor-pointer whitespace-nowrap">
                        <i class="fa-solid fa-house text-xs text-gray-600"></i>
                        <span>Beranda</span>
                    </a>
                </div>

                {{-- Share PSB to WA Family Group --}}
                @php
                    $shareWaText = urlencode("Assalamu'alaikum, bagi bapak/ibu yang mencari tempat mengaji anak, pendaftaran santri baru {$appSettings['nama_tpq']} sedang dibuka secara online di: " . route('daftar.create'));
                @endphp
                <div class="mt-7 pt-5 border-t border-emerald-950/10 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-gray-600">
                    <span>Klik tombol WhatsApp di atas bila ingin mempercepat konfirmasi.</span>
                    <a href="https://wa.me/?text={{ $shareWaText }}" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-1.5 font-bold text-emerald-800 hover:text-amber-700 underline underline-offset-2 whitespace-nowrap">
                        <i class="fa-solid fa-share-nodes"></i> Bagikan Info PSB ke Kerabat
                    </a>
                </div>

            </div>
        </div>
    </div>

</div>
</div>
@endsection
