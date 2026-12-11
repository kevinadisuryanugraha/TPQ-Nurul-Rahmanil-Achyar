@extends('layouts.superadmin')

@section('title', 'Tambah Pengurus')
@section('page_title', 'Tambah Pengurus Baru')

@section('content')
<div class="max-w-2xl">
    <div class="sa-card">
        <div class="sa-card-header">
            <div>
                <h3 class="sa-card-title">Form Akun Baru</h3>
                <p class="sa-card-desc">Buat akun akses login sistem untuk ustadz/ustadzah atau administrator baru.</p>
            </div>
            <a href="{{ route('superadmin.admins.index') }}" class="sa-btn-ghost sa-btn-sm">
                <i class="fa-solid fa-arrow-left text-xs" aria-hidden="true"></i> Kembali
            </a>
        </div>

        <form action="{{ route('superadmin.admins.store') }}" method="POST" class="p-6 space-y-6" data-confirm='{"title":"Simpan akun baru?","text":"Pastikan data sudah benar sebelum disimpan.","confirmText":"Ya, Simpan","icon":"question"}'>
            @csrf

            <!-- Nama -->
            <div>
                <label for="nama" class="sa-label">Nama Lengkap <span class="req">*</span></label>
                <input type="text" name="nama" id="nama" required value="{{ old('nama') }}" placeholder="Contoh: Ustadzah Fatimah" class="sa-input">
                @error('nama')<p class="sa-error"><i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i> {{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <!-- Email -->
                <div>
                    <label for="email" class="sa-label">Alamat Email <span class="req">*</span></label>
                    <input type="email" name="email" id="email" required value="{{ old('email') }}" placeholder="fatimah@gmail.com" class="sa-input">
                    @error('email')<p class="sa-error"><i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i> {{ $message }}</p>@enderror
                </div>

                <!-- No. HP -->
                <div>
                    <label for="no_hp" class="sa-label">No. HP / WhatsApp</label>
                    <input type="text" name="no_hp" id="no_hp" value="{{ old('no_hp') }}" placeholder="0812xxxxxxxx" class="sa-input">
                    @error('no_hp')<p class="sa-error"><i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i> {{ $message }}</p>@enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <!-- Role -->
                <div>
                    <label for="role" class="sa-label">Peran Akses <span class="req">*</span></label>
                    <select name="role" id="role" required class="sa-input">
                        <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin (Pengurus/Ustadz)</option>
                        <option value="superadmin" {{ old('role') === 'superadmin' ? 'selected' : '' }}>Superadmin (Developer/IT)</option>
                    </select>
                    @error('role')<p class="sa-error"><i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i> {{ $message }}</p>@enderror
                </div>

                <!-- Status -->
                <div>
                    <label for="is_active" class="sa-label">Status Akun <span class="req">*</span></label>
                    <select name="is_active" id="is_active" required class="sa-input">
                        <option value="1" {{ old('is_active', '1') === '1' ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ old('is_active') === '0' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                    @error('is_active')<p class="sa-error"><i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i> {{ $message }}</p>@enderror
                </div>
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="sa-label">Password Login <span class="req">*</span></label>
                <input type="password" name="password" id="password" required placeholder="Minimal 8 karakter" class="sa-input">
                <p class="sa-hint"><i class="fa-solid fa-circle-info" aria-hidden="true"></i> Minimal 8 karakter. Disimpan terenkripsi.</p>
                @error('password')<p class="sa-error"><i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i> {{ $message }}</p>@enderror
            </div>

            <div class="border-t border-[#e2e9e5] pt-6 flex items-center justify-end gap-3">
                <button type="reset" class="sa-btn-outline">Bersihkan</button>
                <button type="submit" class="sa-btn-primary sa-btn-lg">
                    <i class="fa-solid fa-floppy-disk text-xs" aria-hidden="true"></i> Simpan Akun
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
