---
name: LMS TPQ Public Design System
description: Identitas visual publik TPQ — Warm Islamic Architectural Craft dengan Deep Emerald, Gold, dan objek 3D Sculta.
colors:
  emerald-deep: '#022c22'
  emerald-primary: '#064e3b'
  emerald-accent: '#059669'
  emerald-tint: '#ecfdf5'
  gold-primary: '#d97706'
  gold-bright: '#f59e0b'
  gold-soft: '#fcd34d'
  surface-light: '#fcfdfc'
  surface-warm: '#fafaf9'
  ink-primary: '#022c22'
  ink-body: '#374151'
  ink-muted: '#4b5563'
  danger: '#e11d48'
typography:
  display:
    fontFamily: "'Plus Jakarta Sans', sans-serif"
    fontWeight: '800'
    lineHeight: '1.1'
    letterSpacing: '-0.025em'
  body:
    fontFamily: "'Plus Jakarta Sans', sans-serif"
    fontSize: '1rem'
    lineHeight: '1.65'
  arabic:
    fontFamily: "'Amiri', serif"
    fontWeight: '700'
rounded:
  sm: '0.5rem'
  md: '0.75rem'
  lg: '1rem'
  xl: '1.5rem'
  full: '9999px'
spacing:
  section-y: '5rem'
  section-y-lg: '7rem'
  card-pad: '1.75rem'
  gutter: '1.5rem'
components:
  cta-primary:
    bg: '{colors.gold-bright}'
    text: '#ffffff'
    radius: '{rounded.full}'
  card-surface:
    bg: '#ffffff'
    radius: '{rounded.xl}'
    padding: '{spacing.card-pad}'
---

# DESIGN.md — Halaman Publik LMS TPQ

## Brand & Style
**Warm Islamic Architectural Craft.** Halaman publik LMS TPQ memadukan wibawa lembaga tarbiyah Al-Qur'an (hijau zamrud tua `{colors.emerald-primary}` dan emas hangat `{colors.gold-primary}`) dengan kejelasan informasi modern bagi orang tua, daya tarik visual ramah anak melalui objek 3D non-figuratif (`sculta`), serta keterbukaan untuk takmir dan donatur.

## Colors
- `{colors.emerald-primary}` & `{colors.emerald-deep}`: fondasi Hero, segmen gelap `#program` & `#pengurus`, header login, serta footer.
- `{colors.gold-primary}` / `{colors.gold-bright}`: aksen kaligrafi, lencana/bintang prestasi, dan CTA konversi utama (`Daftar Sekarang`).
- `{colors.surface-light}` & `{colors.surface-warm}`: latar baca yang tenang agar kontras teks selalu melampaui standar WCAG AA (≥4.5:1); hindari `text-gray-400` atau `placeholder-gray-300` pada latar terang.

## Typography
- **Plus Jakarta Sans** untuk seluruh antarmuka Bahasa Indonesia; **Amiri** khusus untuk lafaz Arab (`بِسْمِ اللّٰهِ...`, `اِقْرَأْ`).
- Ukuran teks body publik minimal `14px`–`16px`; maksimal lebar paragraf `65ch`.

## Layout & Spacing
- Ritme pergantian gelap-terang (`Hero Gelap → Tentang Terang → Program Gelap → Kurikulum & Portal Terang → Keunggulan Hangat → Galeri → Testimoni → Pengurus Gelap → Kontak Terang`).
- Seluruh halaman publik (`/`, `/daftar`, `/daftar/terima-kasih`, `/login`) mewarisi bahasa warna Emerald + Gold yang seragam.

## Elevation & Depth
- Gunakan satu deklarasi elevasi per kartu (border tipis `border-emerald-100` atau shadow lembut, bukan keduanya berlebihan).
- Objek 3D `sculta` menggunakan material B-rep matte-satin hangat (`emerald`, `gold`, `parchment`, `walnut`) dan wajib memakai poster/fallback **berlatar transparan tanpa label debug `ISO`**.

## Shapes
- Kartu: `rounded-2xl` / `rounded-3xl` (`16px`–`24px`); tombol pill CTA utama: `{rounded.full}`; tap target mobile minimal `44×44px`.

## Components
- **Hero Centerpiece 3D**: 1 `<model-viewer>` interaktif tunggal berukuran besar (`w-56 h-56` hingga `w-64 h-64`) dengan `camera-controls`, `disable-zoom`, `touch-action="pan-y"`, dan petunjuk mikro Bahasa Indonesia.
- **Kartu 4 Pilar Program**: Render WebP/PNG transparan hasil `sculta` (0 WebGL context) agar tampil seragam dan instan di HP RAM 2–3GB.
- **Portal & Kurikulum 8 Jenjang**: Menampilkan `bintang8` (Rub el Hizb) sebagai simbol lencana prestasi dan jenjang `Pra-Iqra → Al-Qur'an`.

## Do's and Don'ts
- **DO**: Gunakan objek arsitektural & benda tarbiyah non-figuratif (`kubah`, `buku`, `quran_rehal`, `sajadah`, `gulungan`, `bintang8`); pastikan fallback offline/mobile low-RAM sama rapinya dengan desktop.
- **DON'T**: Jangan jalankan >1 WebGL `<model-viewer>` serentak di 1 halaman mobile; jangan gunakan CDN eksternal pada halaman `/offline`; jangan tampilkan progress step statis palsu di `/daftar`.
