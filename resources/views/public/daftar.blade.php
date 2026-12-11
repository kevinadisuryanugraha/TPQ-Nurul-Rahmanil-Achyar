@extends('layouts.public')

@section('title', 'Pendaftaran Santri Baru')

@section('content')
<div class="bg-[#f8faf9] pattern-islamic-light min-h-screen">
<div class="max-w-3xl mx-auto px-4 py-12 sm:py-16">

    {{-- Page Header --}}
    <div class="text-center max-w-xl mx-auto mb-9 reveal">
        <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-emerald-900 text-amber-400 text-xl mx-auto mb-5 shadow-sm" aria-hidden="true">
            <i class="fa-solid fa-file-pen"></i>
        </div>
        <h1 class="font-display text-3xl sm:text-4xl font-extrabold text-emerald-950 tracking-tight mb-3">
            Pendaftaran Santri Baru
        </h1>
        <p class="text-base text-gray-600 leading-relaxed">
            Lengkapi formulir di bawah ini. Pengurus akan menghubungi Anda via WhatsApp dalam 1x24 jam.
        </p>
        <div class="mt-4 inline-flex flex-wrap items-center justify-center gap-2 px-4 py-2 rounded-full bg-emerald-50 border border-emerald-200 text-xs font-semibold text-emerald-950">
            <span><i class="fa-solid fa-child-reaching text-emerald-700 mr-1"></i>{{ $rentangUsia }}</span>
            <span aria-hidden="true">/</span>
            <span><i class="fa-solid fa-clock text-amber-700 mr-1"></i>Estimasi ±2 menit</span>
        </div>
    </div>

    {{-- Error Toast --}}
    @if(session('error'))
        <div class="mb-8 p-4 bg-rose-50 border border-rose-200 rounded-2xl text-sm text-rose-800 flex items-start gap-3 shadow-sm reveal" role="alert">
            <i class="fa-solid fa-circle-xmark text-rose-500 text-lg mt-0.5 flex-shrink-0"></i>
            <span class="leading-relaxed">{{ session('error') }}</span>
        </div>
    @endif

    {{-- Double-Bezel Form Container with Live Completion Tracker --}}
    <div class="p-1.5 rounded-[2rem] bg-emerald-950/6 ring-1 ring-emerald-950/10 reveal reveal-delay-1"
         x-data="{
            namaLengkap: @js(old('nama_lengkap', '')),
            jenisKelamin: @js(old('jenis_kelamin', '')),
            tanggalLahir: @js(old('tanggal_lahir', '')),
            namaOrtu: @js(old('nama_orang_tua', '')),
            noWa: @js(old('no_wa', '')),
            alamat: @js(old('alamat', '')),
            pernahMengaji: @js(old('pernah_mengaji', 'tidak')),
            levelSebelumnya: @js(old('level_mengaji_sebelumnya', '')),
            catatan: @js(old('catatan_tambahan', '')),
            submitting: false,
            get step1Done() { return this.namaLengkap.trim() !== '' && this.jenisKelamin !== '' && this.tanggalLahir !== ''; },
            get step2Done() { return this.namaOrtu.trim() !== '' && this.noWa.trim() !== '' && this.alamat.trim() !== ''; },
            get step3Done() { return this.pernahMengaji === 'tidak' || (this.pernahMengaji === 'ya' && this.levelSebelumnya.trim() !== ''); },
            get step4Done() { return this.catatan.trim() !== ''; },
            scrollToSection(id) {
                const el = document.getElementById(id);
                if (el) el.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
         }">

        <div class="bg-white rounded-[calc(2rem-0.375rem)] overflow-hidden">
            {{-- Brand accent bar --}}
            <div class="h-1.5 bg-gradient-to-r from-emerald-900 via-emerald-700 to-amber-500"></div>

            {{-- Interactive Section Progress Bar --}}
            <div class="px-6 sm:px-10 pt-6 pb-4 bg-[#f8faf9] border-b border-emerald-950/8">
                <div class="grid grid-cols-4 gap-2">
                    <button type="button" @click="scrollToSection('sec-identitas')" class="flex flex-col items-center text-center group focus-visible:outline-2 focus-visible:outline-emerald-700 rounded-xl py-1">
                        <span class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold transition-colors"
                              :class="step1Done ? 'bg-emerald-800 text-white' : 'bg-white border-2 border-emerald-300 text-emerald-900'">
                            <i class="fa-solid" :class="step1Done ? 'fa-check' : 'fa-id-card'"></i>
                        </span>
                        <span class="text-[11px] font-bold mt-1.5" :class="step1Done ? 'text-emerald-900' : 'text-emerald-950/70'">1. Identitas</span>
                    </button>

                    <button type="button" @click="scrollToSection('sec-ortu')" class="flex flex-col items-center text-center group focus-visible:outline-2 focus-visible:outline-emerald-700 rounded-xl py-1">
                        <span class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold transition-colors"
                              :class="step2Done ? 'bg-emerald-800 text-white' : 'bg-white border-2 border-emerald-300 text-emerald-900'">
                            <i class="fa-solid" :class="step2Done ? 'fa-check' : 'fa-users'"></i>
                        </span>
                        <span class="text-[11px] font-bold mt-1.5" :class="step2Done ? 'text-emerald-900' : 'text-emerald-950/70'">2. Orang Tua</span>
                    </button>

                    <button type="button" @click="scrollToSection('sec-riwayat')" class="flex flex-col items-center text-center group focus-visible:outline-2 focus-visible:outline-emerald-700 rounded-xl py-1">
                        <span class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold transition-colors"
                              :class="step3Done ? 'bg-emerald-800 text-white' : 'bg-white border-2 border-emerald-300 text-emerald-900'">
                            <i class="fa-solid" :class="step3Done ? 'fa-check' : 'fa-book-quran'"></i>
                        </span>
                        <span class="text-[11px] font-bold mt-1.5" :class="step3Done ? 'text-emerald-900' : 'text-emerald-950/70'">3. Riwayat</span>
                    </button>

                    <button type="button" @click="scrollToSection('sec-catatan')" class="flex flex-col items-center text-center group focus-visible:outline-2 focus-visible:outline-emerald-700 rounded-xl py-1">
                        <span class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold transition-colors"
                              :class="step4Done ? 'bg-emerald-800 text-white' : 'bg-white border-2 border-emerald-950/20 text-emerald-950/75'">
                            <i class="fa-solid" :class="step4Done ? 'fa-check' : 'fa-note-sticky'"></i>
                        </span>
                        <span class="text-[11px] font-bold mt-1.5" :class="step4Done ? 'text-emerald-900' : 'text-emerald-950/70'">4. Catatan</span>
                    </button>
                </div>
            </div>

            <form action="{{ route('daftar.store') }}" method="POST" id="form-pendaftaran"
                  @submit="submitting = true"
                  @psb-reset-submit.window="submitting = false"
                  class="p-6 sm:p-10 space-y-10">
                @csrf

                {{-- Honeypot anti-spam --}}
                <div style="display:none; overflow:hidden; width:0; height:0;" aria-hidden="true">
                    <label for="website_url">Website URL (jangan diisi)</label>
                    <input type="text" name="website_url" id="website_url" autocomplete="off" tabindex="-1">
                </div>

                {{-- reCAPTCHA hidden --}}
                <input type="hidden" name="g-recaptcha-response" id="g-recaptcha-response">


                {{-- SECTION 1: Identitas Calon Santri --}}
                <fieldset id="sec-identitas" class="scroll-mt-24">
                    <legend class="flex items-center gap-2.5 w-full pb-4 border-b border-emerald-950/10 mb-6">
                        <span class="w-8 h-8 rounded-xl bg-emerald-900 text-white flex items-center justify-center text-xs flex-shrink-0" aria-hidden="true">
                            <i class="fa-solid fa-id-card"></i>
                        </span>
                        <span class="font-display text-base font-extrabold text-emerald-950">1. Identitas Calon Santri</span>
                    </legend>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        {{-- Nama Lengkap --}}
                        <div>
                            <label for="nama_lengkap" class="block text-sm font-bold text-emerald-950 mb-2">
                                Nama Lengkap Santri <span class="text-rose-600">*</span>
                            </label>
                            <input type="text" name="nama_lengkap" id="nama_lengkap" required x-model="namaLengkap"
                                   autocomplete="name"
                                   placeholder="Masukkan nama lengkap santri..."
                                   class="input-field w-full px-4 py-3 bg-[#f8faf9] border border-emerald-950/15 rounded-2xl text-sm text-emerald-950 placeholder-gray-500 focus:bg-white focus:outline-none transition-colors">
                            @error('nama_lengkap')
                                <p class="text-xs text-rose-600 mt-1.5 font-semibold flex items-center gap-1">
                                    <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Jenis Kelamin --}}
                        <div>
                            <label class="block text-sm font-bold text-emerald-950 mb-2">
                                Jenis Kelamin <span class="text-rose-600">*</span>
                            </label>
                            <div class="grid grid-cols-2 gap-3">
                                <label class="flex items-center justify-center gap-2 px-4 py-3 rounded-2xl border-2 cursor-pointer transition-colors"
                                       :class="jenisKelamin === 'L' ? 'border-emerald-700 bg-emerald-50 text-emerald-950 font-bold' : 'border-emerald-950/15 bg-[#f8faf9] text-emerald-950/80 hover:border-emerald-400'">
                                    <input type="radio" name="jenis_kelamin" value="L" required x-model="jenisKelamin"
                                           class="w-4 h-4 text-emerald-700 border-gray-300 focus:ring-emerald-600 cursor-pointer">
                                    <span class="text-sm">Laki-laki</span>
                                </label>
                                <label class="flex items-center justify-center gap-2 px-4 py-3 rounded-2xl border-2 cursor-pointer transition-colors"
                                       :class="jenisKelamin === 'P' ? 'border-emerald-700 bg-emerald-50 text-emerald-950 font-bold' : 'border-emerald-950/15 bg-[#f8faf9] text-emerald-950/80 hover:border-emerald-400'">
                                    <input type="radio" name="jenis_kelamin" value="P" required x-model="jenisKelamin"
                                           class="w-4 h-4 text-emerald-700 border-gray-300 focus:ring-emerald-600 cursor-pointer">
                                    <span class="text-sm">Perempuan</span>
                                </label>
                            </div>
                            @error('jenis_kelamin')
                                <p class="text-xs text-rose-600 mt-1.5 font-semibold flex items-center gap-1">
                                    <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mt-6">
                        {{-- Tempat Lahir --}}
                        <div>
                            <label for="tempat_lahir" class="block text-sm font-bold text-emerald-950 mb-2">Tempat Lahir</label>
                            <input type="text" name="tempat_lahir" id="tempat_lahir"
                                   value="{{ old('tempat_lahir') }}" placeholder="Contoh: Jakarta"
                                   class="input-field w-full px-4 py-3 bg-[#f8faf9] border border-emerald-950/15 rounded-2xl text-sm text-emerald-950 placeholder-gray-500 focus:bg-white focus:outline-none transition-colors">
                            @error('tempat_lahir')
                                <p class="text-xs text-rose-600 mt-1.5 font-semibold flex items-center gap-1">
                                    <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Tanggal Lahir --}}
                        <div>
                            <label for="tanggal_lahir" class="block text-sm font-bold text-emerald-950 mb-2">
                                Tanggal Lahir <span class="text-rose-600">*</span>
                            </label>
                            <input type="date" name="tanggal_lahir" id="tanggal_lahir" required x-model="tanggalLahir"
                                   max="{{ date('Y-m-d') }}"
                                   class="input-field w-full px-4 py-3 bg-[#f8faf9] border border-emerald-950/15 rounded-2xl text-sm text-emerald-950 focus:bg-white focus:outline-none transition-colors">
                            @error('tanggal_lahir')
                                <p class="text-xs text-rose-600 mt-1.5 font-semibold flex items-center gap-1">
                                    <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>
                </fieldset>


                {{-- SECTION 2: Orang Tua / Wali --}}
                <fieldset id="sec-ortu" class="scroll-mt-24">
                    <legend class="flex items-center gap-2.5 w-full pb-4 border-b border-emerald-950/10 mb-6">
                        <span class="w-8 h-8 rounded-xl bg-amber-600 text-white flex items-center justify-center text-xs flex-shrink-0" aria-hidden="true">
                            <i class="fa-solid fa-users"></i>
                        </span>
                        <span class="font-display text-base font-extrabold text-emerald-950">2. Orang Tua / Wali</span>
                    </legend>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        {{-- Nama Wali --}}
                        <div>
                            <label for="nama_orang_tua" class="block text-sm font-bold text-emerald-950 mb-2">
                                Nama Orang Tua / Wali <span class="text-rose-600">*</span>
                            </label>
                            <input type="text" name="nama_orang_tua" id="nama_orang_tua" required x-model="namaOrtu"
                                   placeholder="Nama Bapak / Ibu wali..."
                                   class="input-field w-full px-4 py-3 bg-[#f8faf9] border border-emerald-950/15 rounded-2xl text-sm text-emerald-950 placeholder-gray-500 focus:bg-white focus:outline-none transition-colors">
                            @error('nama_orang_tua')
                                <p class="text-xs text-rose-600 mt-1.5 font-semibold flex items-center gap-1">
                                    <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- No WhatsApp --}}
                        <div>
                            <label for="no_wa" class="block text-sm font-bold text-emerald-950 mb-2">
                                No. WhatsApp Aktif <span class="text-rose-600">*</span>
                            </label>
                            <input type="tel" name="no_wa" id="no_wa" required x-model="noWa"
                                   placeholder="Contoh: 08123456789"
                                   inputmode="tel" autocomplete="tel" spellcheck="false"
                                   class="input-field w-full px-4 py-3 bg-[#f8faf9] border border-emerald-950/15 rounded-2xl text-sm text-emerald-950 placeholder-gray-500 focus:bg-white focus:outline-none transition-colors">
                            <p class="text-xs text-gray-600 mt-1.5 flex items-center gap-1">
                                <i class="fa-solid fa-circle-info text-emerald-700"></i>
                                Format nomor HP Indonesia (contoh: 0812xxxxxx atau 62812xxxxxx).
                            </p>
                            @error('no_wa')
                                <p class="text-xs text-rose-600 mt-1 font-semibold flex items-center gap-1">
                                    <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>

                    {{-- Alamat --}}
                    <div class="mt-6">
                        <label for="alamat" class="block text-sm font-bold text-emerald-950 mb-2">
                            Alamat Rumah Lengkap <span class="text-rose-600">*</span>
                        </label>
                        <textarea name="alamat" id="alamat" rows="3" required x-model="alamat"
                                  placeholder="Jl. Mawar No. 12, RT 01/02, Kelurahan..."
                                  class="input-field w-full px-4 py-3 bg-[#f8faf9] border border-emerald-950/15 rounded-2xl text-sm text-emerald-950 placeholder-gray-500 focus:bg-white focus:outline-none transition-colors resize-none"></textarea>
                        @error('alamat')
                            <p class="text-xs text-rose-600 mt-1.5 font-semibold flex items-center gap-1">
                                <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                            </p>
                        @enderror
                    </div>
                </fieldset>


                {{-- SECTION 3: Riwayat Belajar Mengaji --}}
                <fieldset id="sec-riwayat" class="scroll-mt-24">
                    <legend class="flex items-center gap-2.5 w-full pb-4 border-b border-emerald-950/10 mb-6">
                        <span class="w-8 h-8 rounded-xl bg-emerald-900 text-white flex items-center justify-center text-xs flex-shrink-0" aria-hidden="true">
                            <i class="fa-solid fa-book-quran"></i>
                        </span>
                        <span class="font-display text-base font-extrabold text-emerald-950">3. Riwayat Belajar Mengaji</span>
                    </legend>

                    <div class="mb-6">
                        <label class="block text-sm font-bold text-emerald-950 mb-3">
                            Pernah Belajar Mengaji Sebelumnya? <span class="text-rose-600">*</span>
                        </label>
                        <div class="flex flex-col sm:flex-row gap-3">
                            <label class="flex-1 flex items-center gap-3 p-4 rounded-2xl border-2 cursor-pointer transition-colors"
                                   :class="pernahMengaji === 'ya' ? 'border-emerald-700 bg-emerald-50' : 'border-emerald-950/15 bg-[#f8faf9] hover:border-emerald-400'">
                                <input type="radio" name="pernah_mengaji" value="ya" x-model="pernahMengaji"
                                       class="w-4 h-4 text-emerald-700 border-gray-300 focus:ring-emerald-600 cursor-pointer">
                                <div>
                                    <span class="text-sm font-bold text-emerald-950 block">Sudah Pernah</span>
                                    <span class="text-xs text-gray-600">Pernah belajar mengaji sebelumnya</span>
                                </div>
                            </label>
                            <label class="flex-1 flex items-center gap-3 p-4 rounded-2xl border-2 cursor-pointer transition-colors"
                                   :class="pernahMengaji === 'tidak' ? 'border-emerald-700 bg-emerald-50' : 'border-emerald-950/15 bg-[#f8faf9] hover:border-emerald-400'">
                                <input type="radio" name="pernah_mengaji" value="tidak" x-model="pernahMengaji"
                                       class="w-4 h-4 text-emerald-700 border-gray-300 focus:ring-emerald-600 cursor-pointer">
                                <div>
                                    <span class="text-sm font-bold text-emerald-950 block">Belum Pernah</span>
                                    <span class="text-xs text-gray-600">Mulai dari nol / Pra-Iqra</span>
                                </div>
                            </label>
                        </div>
                        @error('pernah_mengaji')
                            <p class="text-xs text-rose-600 mt-1.5 font-semibold flex items-center gap-1">
                                <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Level Mengaji (conditional) --}}
                    <div x-show="pernahMengaji === 'ya'"
                         x-transition:enter="transition ease-[cubic-bezier(0.16,1,0.3,1)] duration-200"
                         x-transition:enter-start="opacity-0 -translate-y-2"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 -translate-y-2"
                         style="display: none;">
                        <label for="level_mengaji_sebelumnya" class="block text-sm font-bold text-emerald-950 mb-2">
                            Sampai Level / Halaman Berapa? <span class="text-rose-600">*</span>
                        </label>
                        <input type="text" name="level_mengaji_sebelumnya" id="level_mengaji_sebelumnya"
                               x-model="levelSebelumnya"
                               :required="pernahMengaji === 'ya'"
                               placeholder="Contoh: Iqra 4 halaman 12, atau Al-Qur'an Juz 1..."
                               class="input-field w-full px-4 py-3 border border-emerald-200 bg-emerald-50/40 rounded-2xl text-sm text-emerald-950 placeholder-gray-500 focus:bg-white focus:outline-none transition-colors">
                        @error('level_mengaji_sebelumnya')
                            <p class="text-xs text-rose-600 mt-1.5 font-semibold flex items-center gap-1">
                                <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                            </p>
                        @enderror
                    </div>
                </fieldset>


                {{-- SECTION 4: Informasi Tambahan --}}
                <fieldset id="sec-catatan" class="scroll-mt-24">
                    <legend class="flex items-center gap-2.5 w-full pb-4 border-b border-emerald-950/10 mb-6">
                        <span class="w-8 h-8 rounded-xl bg-amber-600 text-white flex items-center justify-center text-xs flex-shrink-0" aria-hidden="true">
                            <i class="fa-solid fa-note-sticky"></i>
                        </span>
                        <span class="font-display text-base font-extrabold text-emerald-950">4. Informasi Tambahan</span>
                    </legend>

                    <div>
                        <label for="catatan_tambahan" class="block text-sm font-bold text-emerald-950 mb-2">
                            Pertanyaan / Catatan Khusus
                            <span class="text-xs text-gray-600 font-normal ml-1">(Opsional)</span>
                        </label>
                        <textarea name="catatan_tambahan" id="catatan_tambahan" rows="4" x-model="catatan"
                                  placeholder="Tuliskan pilihan sesi (Pagi/Sore), catatan kesehatan anak, atau pertanyaan untuk pengurus..."
                                  class="input-field w-full px-4 py-3 bg-[#f8faf9] border border-emerald-950/15 rounded-2xl text-sm text-emerald-950 placeholder-gray-500 focus:bg-white focus:outline-none transition-colors resize-none"></textarea>
                        @error('catatan_tambahan')
                            <p class="text-xs text-rose-600 mt-1.5 font-semibold flex items-center gap-1">
                                <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                            </p>
                        @enderror
                    </div>
                </fieldset>


                {{-- Submit Footer with Button-in-Button CTA --}}
                <div class="pt-5 border-t border-emerald-950/10 flex flex-col sm:flex-row items-center justify-between gap-4">
                    <p class="text-xs text-gray-600 text-center sm:text-left leading-relaxed">
                        <i class="fa-solid fa-lock text-emerald-700 mr-1"></i>
                        @if($recaptchaSiteKey)
                            Data Anda aman dan formulir ini dilindungi Google reCAPTCHA.
                        @else
                            Data pendaftar hanya digunakan untuk keperluan administrasi TPQ.
                        @endif
                    </p>

                    <button type="submit" id="btn-submit"
                            :disabled="submitting"
                            class="group w-full sm:w-auto inline-flex items-center justify-center gap-3 pl-7 pr-2.5 py-2.5 bg-emerald-900 hover:bg-emerald-800 disabled:opacity-70 text-white font-extrabold rounded-full transition-all duration-300 ease-[cubic-bezier(0.32,0.72,0,1)] active:scale-[0.98] cursor-pointer text-sm whitespace-nowrap">
                        <span x-show="!submitting">Kirim Pendaftaran</span>
                        <span x-show="submitting" style="display: none;" class="flex items-center gap-2 pr-3">
                            <svg class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                            Mengirim...
                        </span>
                        <span x-show="!submitting" class="w-8 h-8 rounded-full bg-white/15 flex items-center justify-center transition-transform duration-300 group-hover:translate-x-0.5" aria-hidden="true">
                            <i class="fa-solid fa-paper-plane text-xs"></i>
                        </span>
                    </button>
                </div>

            </form>
        </div>
    </div>

</div>
</div>
@endsection

@section('scripts')
@if($recaptchaSiteKey)
    <script src="https://www.google.com/recaptcha/api.js?render={{ $recaptchaSiteKey }}"></script>
    <script>
        document.getElementById('form-pendaftaran').addEventListener('submit', function (e) {
            const form = this;
            if (typeof grecaptcha === 'undefined') {
                return;
            }
            e.preventDefault();
            let settled = false;
            const safetyTimer = setTimeout(() => {
                if (!settled) {
                    settled = true;
                    window.dispatchEvent(new CustomEvent('psb-reset-submit'));
                    form.submit();
                }
            }, 5000);

            try {
                grecaptcha.ready(function () {
                    grecaptcha.execute('{{ $recaptchaSiteKey }}', { action: 'pendaftaran_santri' })
                        .then(function (token) {
                            if (settled) return;
                            settled = true;
                            clearTimeout(safetyTimer);
                            document.getElementById('g-recaptcha-response').value = token;
                            form.submit();
                        })
                        .catch(function () {
                            if (settled) return;
                            settled = true;
                            clearTimeout(safetyTimer);
                            window.dispatchEvent(new CustomEvent('psb-reset-submit'));
                            form.submit();
                        });
                });
            } catch (err) {
                if (!settled) {
                    settled = true;
                    clearTimeout(safetyTimer);
                    window.dispatchEvent(new CustomEvent('psb-reset-submit'));
                    form.submit();
                }
            }
        });
    </script>
@endif
@endsection
