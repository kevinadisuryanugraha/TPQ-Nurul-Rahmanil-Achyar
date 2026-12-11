@extends('layouts.superadmin')

@section('title', 'Pengaturan Sistem')
@section('page_title', 'Pengaturan Aplikasi')

@section('content')
<div class="max-w-3xl">
    <div class="sa-card">
        <div class="sa-card-header">
            <div>
                <h3 class="sa-card-title">Ubah Profil & Setelan TPQ</h3>
                <p class="sa-card-desc">Konfigurasi ini berdampak pada nama, logo header, manifest PWA, laporan ekspor, dan sesi absensi.</p>
            </div>
            <span class="sa-badge-amber"><i class="fa-solid fa-sliders text-[10px]" aria-hidden="true"></i> Global</span>
        </div>

        <form action="{{ route('superadmin.settings.update') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-6"
              data-confirm='{"title":"Simpan pengaturan?","text":"Perubahan berlaku untuk seluruh aplikasi (nama, logo, tahun ajaran, sesi absensi).","confirmText":"Ya, Simpan","icon":"question"}'>
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Left inputs -->
                <div class="md:col-span-2 space-y-6">
                    <!-- Nama TPQ -->
                    <div>
                        <label for="nama_tpq" class="sa-label">Nama TPQ <span class="req">*</span></label>
                        <input type="text" name="nama_tpq" id="nama_tpq" required value="{{ old('nama_tpq', $settings['nama_tpq'] ?? '') }}" class="sa-input">
                        @error('nama_tpq')<p class="sa-error"><i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i> {{ $message }}</p>@enderror
                    </div>

                    <!-- Tahun Ajaran Aktif -->
                    <div>
                        <label for="tahun_ajaran" class="sa-label">Tahun Ajaran Aktif <span class="req">*</span></label>
                        <input type="text" name="tahun_ajaran" id="tahun_ajaran" required placeholder="Contoh: 2025/2026" value="{{ old('tahun_ajaran', $settings['tahun_ajaran'] ?? '') }}" class="sa-input">
                        @error('tahun_ajaran')<p class="sa-error"><i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i> {{ $message }}</p>@enderror
                    </div>

                    <!-- Sesi TPQ -->
                    <div>
                        <label for="sesi" class="sa-label">Daftar Sesi TPQ <span class="req">*</span></label>
                        <input type="text" name="sesi" id="sesi" required placeholder="Pagi, Sore, Malam" value="{{ old('sesi', implode(', ', $settings['sesi'] ?? [])) }}" class="sa-input">
                        <p class="sa-hint"><i class="fa-solid fa-circle-info" aria-hidden="true"></i> Pisahkan dengan koma jika ada lebih dari satu sesi (Contoh: Pagi, Sore, Malam).</p>
                        @error('sesi')<p class="sa-error"><i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i> {{ $message }}</p>@enderror
                    </div>

                    <!-- Deskripsi TPQ -->
                    <div>
                        <label for="deskripsi_tpq" class="sa-label">Deskripsi / Visi Misi TPQ</label>
                        <textarea name="deskripsi_tpq" id="deskripsi_tpq" rows="4" class="sa-input">{{ old('deskripsi_tpq', $settings['deskripsi_tpq'] ?? '') }}</textarea>
                        @error('deskripsi_tpq')<p class="sa-error"><i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i> {{ $message }}</p>@enderror
                    </div>
                </div>

                <!-- Logo Upload Panel -->
                <div class="space-y-6">
                    <div>
                        <label class="sa-label">Logo TPQ</label>
                        <div x-data="{ preview: null }" class="border border-dashed border-[#d9e2dd] rounded-2xl p-6 text-center space-y-4 bg-[#f8faf9]/60">
                            <div class="w-24 h-24 rounded-2xl overflow-hidden mx-auto bg-white border border-[#e2e9e5] flex items-center justify-center shadow-sm">
                                <template x-if="preview">
                                    <img :src="preview" alt="Pratinjau Logo Baru" class="w-full h-full object-cover">
                                </template>
                                <template x-if="!preview">
                                    @if(!empty($settings['logo_tpq']) && $settings['logo_tpq'] !== '/images/logo-default.png')
                                        <img src="{{ $settings['logo_tpq'] }}" alt="Logo" class="w-full h-full object-cover">
                                    @else
                                        <span class="text-4xl text-emerald-800"><i class="fa-solid fa-mosque"></i></span>
                                    @endif
                                </template>
                            </div>
                            <div class="space-y-2">
                                <button type="button" @click="$refs.logoInput.click()" class="sa-btn-outline sa-btn-sm">
                                    <i class="fa-solid fa-upload text-[10px]" aria-hidden="true"></i> Pilih Gambar
                                </button>
                                <input type="file" name="logo" id="logo" x-ref="logoInput" class="hidden" accept="image/png,image/svg+xml,image/webp,image/jpeg"
                                       @change="preview = null; if ($event.target.files[0]) { preview = URL.createObjectURL($event.target.files[0]); }">
                                <span class="text-[10px] text-emerald-950/45 block">PNG, SVG, WEBP atau JPG, Maksimal 2MB.</span>
                            </div>
                        </div>
                        @error('logo')<p class="sa-error"><i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i> {{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

            <div class="border-t border-[#e2e9e5] pt-6 flex items-center justify-end gap-3">
                <button type="reset" class="sa-btn-outline">Batal</button>
                <button type="submit" class="sa-btn-primary sa-btn-lg">
                    <i class="fa-solid fa-floppy-disk text-xs" aria-hidden="true"></i> Simpan Setelan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
