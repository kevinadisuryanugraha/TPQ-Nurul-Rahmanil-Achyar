---
name: LMS TPQ Public Experience Contract
description: Arsitektur informasi, interaksi, aksesibilitas, dan alur pengguna di seluruh tampilan publik LMS TPQ.
status: active
---

# EXPERIENCE.md — Pengalaman Pengguna Halaman Publik

## Foundation
- **Surface**: Web responsif mobile-first (mayoritas orang tua membuka tautan dari WhatsApp pada Android kelas menengah/bawah) + PWA fallback offline (`public/sw.js`).
- **Identitas Visual**: Merujuk penuh pada token dan komponen di `DESIGN.md`.

## Information Architecture
1. `/` (`public/landing.blade.php`):
   - `#beranda`: Identitas TPQ, value proposition, 3 metrik jujur, CTA `Daftarkan Anak Sekarang` + `Tanya via WhatsApp`, strip PSB aktif, dan **1 Hero 3D Centerpiece interaktif (`kubah`)**.
   - `#tentang-kami`: Narasi lembaga, Visi, dan Misi.
   - `#program`: 4 Pilar Domain Pembelajaran (`buku`, `quran_rehal`, `sajadah`, `gulungan` via WebP transparan `sculta`).
   - `#kurikulum-portal`: Jawaban 4 pertanyaan krusial orang tua (Jadwal Sesi KBM, Rentang Usia, Skema Infaq/Biaya, Roadmap 8 Jenjang `Pra-Iqra → Al-Qur'an`) + Pratinjau Portal Santri & Lencana (`bintang8`) + Ajakan Kemitraan Donatur/Takmir.
   - `#keunggulan`: 4 poin keunggulan dengan ikon kontekstual.
   - `#galeri`: Grid foto terkompresi (maks. 12 foto aktif, judul tetap terbaca di layar sentuh) + Lightbox keyboard/touch-accessible.
   - `#testimoni`: Kesan wali murid (teks penuh bisa dibaca, kontras WCAG AA) + CTA konversi menengah.
   - `#pengurus`: Profil Ustadz & Ustadzah.
   - `#kontak`: Alamat, jam operasional, WA ter-normalisasi, telepon, Google Maps aman dengan pelindung scroll mobile.
2. `/daftar` (`public/daftar.blade.php`): Form PSB 1 halaman dengan **indikator progres pengisian nyata** per bagian (bukan step palsu), panduan usia & estimasi waktu, proteksi reCAPTCHA tangguh (fallback bila terblokir).
3. `/daftar/terima-kasih` (`public/terima-kasih.blade.php`): Konfirmasi personal (termasuk nama orang tua di prefill WhatsApp), 3 langkah tindak lanjut, tombol daftar saudara lain, dan bagikan info PSB.
4. `/login` (`auth/login.blade.php`): Portal masuk seragam Emerald+Gold dengan tautan ke `/` dan `/daftar`, toggle lihat password, serta panduan reset password melalui pengurus/WhatsApp.
5. `/offline` (`offline.blade.php`): Halaman mandiri 100% bebas CDN yang mengarahkan guest ke `/` atau santri ke `/murid/dashboard`.

## Voice and Tone
- 100% Bahasa Indonesia yang hangat, amanah, dan mudah dipahami orang tua maupun anak.
- Hindari istilah teknis asing tanpa konteks (jelaskan *Username* untuk santri, *Email* untuk pengurus).

## Component Patterns & Interaction Primitives
- **3D Centerpiece (`model-viewer`)**: Dimuat lazy sebagai chunk Vite lokal hanya bila perangkat memenuhi `!prefers-reduced-motion`, `!saveData`, `deviceMemory >= 4` (atau tidak didefinisikan namun non-low-end), dan WebGL tersedia; `auto-rotate` dijeda saat keluar viewport.
- **Lightbox Galeri**: `role="dialog" aria-modal="true"`, mendukung tombol `Escape`, `ArrowLeft`, `ArrowRight`, serta selalu mengembalikan scroll `body` via `closeLightbox()`.
- **Mobile Drawer**: Menempel rapat di `top-16` (`top-full`), tutup otomatis saat klik di luar menu atau tautan navigasi.

## Accessibility Floor
- Kontras teks ≥4.5:1 (`{colors.ink-body}` / `{colors.ink-muted}` pada terang; `emerald-100/90` pada gelap).
- Tombol/ikon interaktif memiliki `aria-label`, `rel="noopener noreferrer"` pada `target="_blank"`, dan navigasi keyboard penuh.

## Key Flows
- **Ibu Rina (Calon Wali via Grup WA HP Android 3GB)**: Klik link `/` → langsung melihat kubah 3D poster bersih (atau 3D ringan), membaca jadwal KBM sore, usia 5–12 tahun, infaq transparan, dan 8 level → klik `Daftarkan Anak Sekarang` → isi `/daftar` dalam 2 menit → klik tombol WA konfirmasi yang sudah terisi nama Ibu Rina.
- **Santri Ahmad (8 tahun)**: Memutar kubah masjid 3D dengan jari di Hero, melihat lencana `bintang8` (*Hafidz Cilik*), lalu masuk ke `/login` untuk membuka Portal Santri.
