<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

/**
 * Seeder data dummy MASAL untuk seluruh database TPQ-LMS.
 *
 * Mengisi: pengurus (admins), santri (users), riwayat level, absensi,
 * penilaian (baca, hafalan, tulis, praktik + komponen), pendaftar PSB,
 * galeri, testimoni, struktur pengurus, pengumuman, kisah islami,
 * panduan praktik + langkah, flashcard items, badge, dan poin.
 *
 * Jalankan: php artisan db:seed --class=BigDummySeeder
 * Idempotent: data dummy lama dihapus dulu (Budi, Anita, admin inti,
 * dan konten landing terkurasi 3+3+3 tetap dipertahankan).
 */
class BigDummySeeder extends Seeder
{
    private string $hash;

    private array $adminIds = [];

    private array $santri = []; // [id => ['level' => int, 'masuk' => Carbon, 'weekdays' => [int,int], 'sesi' => string]]

    private const NAMA_SANTRI = [
        ['Muhammad Arkan Alfarizi', 'Arkan', 'L'],
        ['Zaki Amiruddin', 'Zaki', 'L'],
        ['Rayyan Hakim Pratama', 'Rayyan', 'L'],
        ['Fathan Ash Shidiq', 'Fathan', 'L'],
        ['Bilal Rizki Maulana', 'Bilal', 'L'],
        ['Hafiz Abdurrahman', 'Hafiz', 'L'],
        ['Umar Said Nabhan', 'Umar', 'L'],
        ['Dzakwan Alghifari', 'Dzakwan', 'L'],
        ['Raffa Putra Wirayudha', 'Raffa', 'L'],
        ['Ibrahim Yusuf Alfatih', 'Ibrahim', 'L'],
        ['Naufal Azmi Kurniawan', 'Naufal', 'L'],
        ['Syaiful Anwar Ridho', 'Ridho', 'L'],
        ['Alika Azhari Mahendra', 'Azhari', 'L'],
        ['Ghifari Dwi Saputra', 'Ghifari', 'L'],
        ['Irsyad Maulana Habibie', 'Irsyad', 'L'],
        ['Kautsar Adimulya', 'Kautsar', 'L'],
        ['Labib Zulfikar Akbar', 'Labib', 'L'],
        ['Musa Kafi Rizqullah', 'Musa', 'L'],
        ['Nabil Alfarizqi Rambe', 'Nabil', 'L'],
        ['Quthb AlFarisi Majid', 'Quthb', 'L'],
        ['Raihan Syahputra Lubis', 'Raihan', 'L'],
        ['Saddam Haikal Ramdhani', 'Saddam', 'L'],
        ['Thariq Bin Ziyad Hidayat', 'Thariq', 'L'],
        ['Wafa Alfarizi Sanjaya', 'Wafa', 'L'],
        ['Yusuf AlQardhawi Prakoso', 'Yusuf', 'L'],
        ['Zaid Anshori Prasetyo', 'Zaid', 'L'],
        ['Faruq Abqari Ramadhani', 'Faruq', 'L'],
        ['Ilham Nur Fajri', 'Ilham', 'L'],
        ['Maulana Hibatul Wafi', 'Maulana', 'L'],
        ['Aisyah Putri Ramadhani', 'Aisyah', 'P'],
        ['Balqis Aryani Saputri', 'Balqis', 'P'],
        ['Cantika Alya Syakira', 'Cantika', 'P'],
        ['Dinda Aulia Rahma', 'Dinda', 'P'],
        ['Elisa Nur Fadhilah', 'Elisa', 'P'],
        ['Fatimah Az Zahra Salsabila', 'Fatimah', 'P'],
        ['Ghina Salsabila Azzahra', 'Ghina', 'P'],
        ['Hanifah Syifa Kamila', 'Hanifah', 'P'],
        ['Inara Khairunnisa', 'Inara', 'P'],
        ['Jihan Aulia Fadhilah', 'Jihan', 'P'],
        ['Khadijah Annisa Putri', 'Khadijah', 'P'],
        ['Latifah Zahra Aulia', 'Latifah', 'P'],
        ['Maryam Azkia Ramadhani', 'Maryam', 'P'],
        ['Nadia Syakira Halim', 'Nadia', 'P'],
        ['Olivia Rahmadani Putri', 'Olivia', 'P'],
        ['Putri Aisyah Amelia', 'Putri', 'P'],
        ['Qonita Sholeha Roudhatul', 'Qonita', 'P'],
        ['Rani Khoirunnisa Awwaliya', 'Rani', 'P'],
        ['Salma Nazihah Alaydrus', 'Salma', 'P'],
        ['Tsabita Syakira Rahma', 'Tsabita', 'P'],
        ['Ulfah Kurnia Zahida', 'Ulfah', 'P'],
        ['Vania Azizah Maharani', 'Vania', 'P'],
        ['Wafa Nurjanah Hasanah', 'Wafaa', 'P'],
        ['Yumna Nuralifah Syahdila', 'Yumna', 'P'],
        ['Zahra Anindya Paramitha', 'Zahra', 'P'],
        ['Aqila Hayya Yusrina', 'Aqila', 'P'],
        ['Badrus El Rifai Zulfahmi', 'Fahmi', 'L'],
        ['Danish Alfarizqi Wijaya', 'Danish', 'L'],
        ['Erlangga Rizqullah Aditya', 'Erlangga', 'L'],
    ];

    private const NAMA_ADMIN = [
        ['Ustadzah Halimah Zahra', 'halimah@lms-tpq.com', '081320040011'],
        ['Ustadz Ridwan Kamil Hakim', 'ridwan@lms-tpq.com', '081320040022'],
        ['Ustadzah Nuraini Fadhilah', 'nuraini@lms-tpq.com', '081320040033'],
        ['Ustadz Bagus Prasetyo', 'bagus@lms-tpq.com', '081320040044'],
        ['Ustadzah Salma Rahmawati', 'salma@lms-tpq.com', '081320040055'],
        ['Ustadz Ilham Akbar Maulana', 'ilham@lms-tpq.com', '081320040066'],
        ['Ustadzah Rina Marlina', 'rina@lms-tpq.com', '081320040077'],
        ['Ustadz Fauzan Adzima', 'fauzan@lms-tpq.com', '081320040088'],
    ];

    private const ALAMAT_POOL = [
        'Jl. Kebon Kopi No. 12, RT 03/RW 05, Cibaduyut, Bandung',
        'Jl. Rajamantri No. 45, RT 01/RW 02, Koja, Bojongloa Kaler, Bandung',
        'Jl. Cihampelas No. 88, RT 04/RW 07, Tamansari, Bandung',
        'Jl. Sudimara No. 7, RT 02/RW 01, Babakan Ciamis, Bandung',
        'Jl. Warung Nangka No. 23, RT 05/RW 03, Beusi, Bandung',
        'Jl. Melong Asih No. 19, RT 03/RW 04, Melong Asih, Bandung',
        'Jl. Laswi No. 56, RT 02/RW 06, Arcamanik, Bandung',
        'Jl. Taman Cibeureum No. 4, RT 01/RW 02, Cibeureum, Bandung',
        'Jl. PGRI No. 33, RT 06/RW 02, Cibangkong, Bandung',
        'Jl. Kacapiring No. 9, RT 02/RW 01, Kacapiring, Bandung',
    ];

    private const NAMA_ORANG_TUA = [
        'Bpk. Hendra Gunawan', 'Bpk. Syamsul Bahri', 'Bpk. Dedi Mulyadi', 'Bpk. Agus Setiawan',
        'Bpk. Wahyu Hidayat', 'Bpk. Rudi Hartono', 'Bpk. Faisal Amri', 'Bpk. Joko Susilo',
        'Bpk. Asep Saepudin', 'Bpk. Imam Suyanto', 'Ibu Rina Herlina', 'Ibu Siti Aminah',
        'Ibu Yuyun Kartika', 'Ibu Dewi Anggraeni', 'Ibu Ratna Sari', 'Ibu Lina Marlina',
        'Bpk. Taufik Hidayat', 'Ibu Nurhayati', 'Bpk. Bambang Priyono', 'Ibu Euis Komariah',
    ];

    private const MATERI_TULIS = [
        'Menulis huruf hijaiyah Alif-Ba',
        'Menulis huruf hijaiyah Jim-Ha',
        'Menulis kata bermad thabiil',
        'Menulis kalimat panjang harakat',
        'Menulis kata bertanwin',
        'Menulis huruf berhubungan',
        'Menulis ayat pendek surat An-Nas',
        'Menulis kalimat bermad qashar',
        'Menulis kata bermad kasrah',
        'Menulis angka arab (abjad syamsiah-qamariah)',
        'Menyalin doa harian berharakat',
        'Menulis potongan surat Al-Fatihah',
    ];

    private const KATEGORI_GALERI = [
        'Kegiatan Kelas', 'Tahfidz', 'Praktik Ibadah', 'Outing & Event',
        'Manasik Haji', 'Ekstrakurikuler', 'Peringatan Islam',
    ];

    private const JUDUL_GALERI = [
        'Setoran Tilawah Al-Qur\'an Juz 1',
        'Praktik Wudhu Berkelompok',
        'Simulasi Manasik Haji Mini',
        'Peringatan Maulid Nabi Muhammad',
        'Kelas Tahfidz sore di Aula',
        'Pemeriksaan Kesehatan Santri',
        ' Lomba Adzan Cilik 17 Agustus',
        'Kegiatan Makan Bersama Akhir Bulan',
        'Belajar Menulis Kaligrafi Sederhana',
        'Outing Class ke Masjid Raya',
        'Halal Bihalal Santri & Wali Murid',
        'Praktik Sholat Fardhu Berjamaah',
        'Bimbingan Iqra Individu Pra-Iqra',
        'Karnaval Tematik Ramadhan',
        'Wisuda Tahfidz Juz 30',
        'Santunan Anak Yatim TPQ',
    ];

    private const KISAH = [
        ['Kisah Nabi Yusuf dan Sahabat-Sababnya', 'kisah_nabi', 'Dari Mimpi Sebelas Bintang hingga Penguasa Mesir'],
        ['Kesabaran Nabi Ayyub', 'kisah_nabi', 'Sabar dalam Ujian Sakit Bertahun-tahun'],
        ['Kisah Nabi Nuh dan Kapal Besar', 'kisah_nabi', 'Membenahkan Dakwah 950 Tahun'],
        ['Kisah Nabi Ibrahim Membinun Ka\'bah', 'kisah_nabi', 'Asal Mula Baitullah bersama Putranya'],
        ['Kisah Nabi Musa Menyeberangi Laut', 'kisah_nabi', 'Keajaiban Merah Terbelah Dua'],
        ['Keteladanan Abu Bakar Ash-Shiddiq', 'kisah_sahabat', 'Sahabat Sejati yang Selalu Pertama'],
        ['Keadilan Umar bin Khattab', 'kisah_sahabat', 'Pemimpin yang Berjalan Malam Mengintip Rakyat'],
        ['Kecerdasan Ali bin Abi Talib', 'kisah_sahabat', 'Pemuda Sahabat yang Penuh Ilmu'],
        ['Kedermawanan Utsman bin Affan', 'kisah_sahabat', 'Jumat yang Dua Kali Lipat Pahalanya'],
        ['Kisah Bilal bin Rabah', 'kisah_sahabat', 'Muadzin Pertama dalam Sejarah Islam'],
    ];

    public function run(): void
    {
        $this->hash = Hash::make('password');

        $this->resetDummy();
        $this->seedAdmins();
        $this->seedSantri();
        $this->seedLevelHistories();
        $this->seedAbsensi();
        $this->seedPenilaian();
        $this->seedPendaftar();
        $this->seedGaleri();
        $this->seedTestimoni();
        $this->seedPengurus();
        $this->seedPengumuman();
        $this->seedKisah();
        $this->seedPanduan();
        $this->seedFlashcard();

        $counts = [
            'admins' => DB::table('admins')->count(),
            'users' => DB::table('users')->count(),
            'pendaftars' => DB::table('pendaftars')->count(),
            'galleries' => DB::table('galleries')->count(),
            'testimonis' => DB::table('testimonis')->count(),
            'pengurus_profiles' => DB::table('pengurus_profiles')->count(),
            'pengumumans' => DB::table('pengumumans')->count(),
            'cerita_kisahs' => DB::table('cerita_kisahs')->count(),
            'panduan_praktiks' => DB::table('panduan_praktiks')->count(),
            'langkah_panduans' => DB::table('langkah_panduans')->count(),
            'absensis' => DB::table('absensis')->count(),
            'penilaian_bacas' => DB::table('penilaian_bacas')->count(),
            'penilaian_hafalans' => DB::table('penilaian_hafalans')->count(),
            'penilaian_tulises' => DB::table('penilaian_tulises')->count(),
            'penilaian_praktiks' => DB::table('penilaian_praktiks')->count(),
            'penilaian_praktik_komponens' => DB::table('penilaian_praktik_komponens')->count(),
            'flashcard_items' => DB::table('flashcard_items')->count(),
            'user_badges' => DB::table('user_badges')->count(),
        ];

        $this->command->info('BigDummySeeder selesai: ' . json_encode($counts));
    }

    // ===== RESET =====

    private function resetDummy(): void
    {
        // Santri kecuali Budi & Anita (FK cascade menghapus absensi, penilaian, riwayat level, badge)
        DB::table('users')->whereNotIn('username', ['budi', 'anita'])->delete();

        // Admin kecuali inti (FK cascade menghapus absensi/penilaian/konten miliknya)
        DB::table('admins')->whereNotIn('id', [1, 2])->delete();

        DB::table('pendaftars')->delete();
        DB::table('galleries')->where('id', '>', 4)->delete();
        DB::table('testimonis')->where('id', '>', 3)->delete();
        DB::table('pengurus_profiles')->where('id', '>', 3)->delete();
        DB::table('pengumumans')->delete();
        DB::table('cerita_kisahs')->delete();
        DB::table('panduan_praktiks')->delete(); // langkah cascade
        DB::table('flashcard_items')->delete();
    }

    // ===== ADMINS =====

    private function seedAdmins(): void
    {
        $rows = [];
        foreach (self::NAMA_ADMIN as $i => [$nama, $email, $noHp]) {
            $rows[] = [
                'nama' => $nama,
                'email' => $email,
                'password' => $this->hash,
                'no_hp' => '62' . substr($noHp, 1),
                'role' => 'admin',
                'is_active' => $i === 7 ? false : true, // 1 admin cuti
                'created_at' => Carbon::parse('2025-08-15')->addDays($i * 9)->setTime(9, 0),
                'updated_at' => now(),
            ];
        }
        DB::table('admins')->insert($rows);
        $this->adminIds = DB::table('admins')->where('id', '>', 2)->pluck('id')->all();
    }

    private function pickAdmin(): int
    {
        return mt_rand(0, 3) === 0
            ? 2 // Ustadz Ahmad (admin inti)
            : $this->adminIds[array_rand($this->adminIds)];
    }

    // ===== SANTRI =====

    private function seedSantri(): void
    {
        // Distribusi level utk 58 santri baru: [Pra-Iqra, Iqra1..6, AlQuran]
        $levelPool = array_merge(
            array_fill(0, 7, 1),
            array_fill(0, 9, 2),
            array_fill(0, 9, 3),
            array_fill(0, 8, 4),
            array_fill(0, 8, 5),
            array_fill(0, 7, 6),
            array_fill(0, 6, 7),
            array_fill(0, 4, 8),
        );
        shuffle($levelPool);

        $usernameTaken = DB::table('users')->pluck('username')->flip()->all();

        foreach (self::NAMA_SANTRI as $i => [$nama, $panggilan, $jk]) {
            $username = strtolower(preg_replace('/[^a-z0-9]/i', '', $panggilan));
            $n = 2;
            while (isset($usernameTaken[$username])) {
                $username = strtolower(preg_replace('/[^a-z0-9]/i', '', $panggilan)) . $n;
                $n++;
            }
            $usernameTaken[$username] = true;

            $level = $levelPool[$i];
            $masuk = Carbon::parse('2025-09-01')->addDays(mt_rand(0, 440));
            $lahir = Carbon::now()->subYears(mt_rand(6, 13))->subDays(mt_rand(0, 330));

            $userId = DB::table('users')->insertGetId([
                'nama_lengkap' => $nama,
                'nama_panggilan' => $panggilan,
                'username' => $username,
                'password' => $this->hash,
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => $lahir->toDateString(),
                'jenis_kelamin' => $jk,
                'nama_orang_tua' => self::NAMA_ORANG_TUA[array_rand(self::NAMA_ORANG_TUA)],
                'no_hp_orang_tua' => '08' . mt_rand(11, 89) . mt_rand(1000000, 9999999),
                'alamat' => self::ALAMAT_POOL[array_rand(self::ALAMAT_POOL)],
                'foto' => null,
                'tanggal_masuk' => $masuk->toDateString(),
                'current_level_id' => $level,
                'is_active' => mt_rand(0, 20) === 0 ? false : true, // ~5% nonaktif
                'points' => mt_rand(15, 250),
                'flashcard_completions_count' => mt_rand(0, 14),
                'created_at' => $masuk->copy()->setTime(8, 0),
                'updated_at' => now(),
            ]);

            $weekdays = (array) array_rand(array_flip(array_diff([1, 2, 3, 4, 5, 6], [mt_rand(1, 6)])), 2);

            $this->santri[$userId] = [
                'level' => $level,
                'masuk' => $masuk,
                'weekdays' => $weekdays,
                'sesi' => $this->pickSesi(),
            ];

            $this->attachBadges($userId);
        }
    }

    private function pickSesi(): string
    {
        $r = mt_rand(1, 100);
        return $r <= 70 ? 'Sore' : ($r <= 90 ? 'Pagi' : 'Malam');
    }

    private function attachBadges(int $userId): void
    {
        $nBadge = mt_rand(0, 4);
        if ($nBadge === 0) {
            return;
        }
        $badgeIds = (array) array_rand(array_flip([1, 2, 3, 4, 5]), $nBadge);
        $rows = array_map(fn ($id) => [
            'user_id' => $userId,
            'badge_id' => $id,
            'created_at' => Carbon::now()->subDays(mt_rand(1, 60)),
        ], $badgeIds);
        DB::table('user_badges')->insert($rows);
    }

    // ===== RIWAYAT LEVEL =====

    private function seedLevelHistories(): void
    {
        $rows = [];
        foreach ($this->santri as $userId => $s) {
            $rows[] = [
                'user_id' => $userId,
                'level_id' => $s['level'],
                'level_sebelumnya_id' => null,
                'admin_id' => $this->pickAdmin(),
                'tipe' => 'awal',
                'catatan' => 'Penempatan level awal hasil tes penempatan saat pendaftaran.',
                'created_at' => $s['masuk']->copy()->setTime(9, 30),
            ];
        }

        // ~20% santri pernah naik level dari penempatan awal
        $naikCount = max(1, (int) floor(count($this->santri) * 0.2));
        $ids = array_rand($this->santri, $naikCount);
        foreach ((array) $ids as $userId) {
            $s = $this->santri[$userId];
            if ($s['level'] <= 1) {
                continue;
            }
            $rows[] = [
                'user_id' => $userId,
                'level_id' => $s['level'],
                'level_sebelumnya_id' => $s['level'] - 1,
                'admin_id' => $this->pickAdmin(),
                'tipe' => 'naik',
                'catatan' => 'Naik level karena telah menyelesaikan target kurikulum level sebelumnya.',
                'created_at' => $s['masuk']->copy()->addDays(mt_rand(30, 200))->setTime(16, 30),
            ];
        }

        foreach (array_chunk($rows, 500) as $chunk) {
            DB::table('user_level_histories')->insert($chunk);
        }
    }

    // ===== ABSENSI =====

    private function seedAbsensi(): void
    {
        $hariIni = Carbon::parse('2026-12-12');
        $rows = [];

        foreach ($this->santri as $userId => $s) {
            [$wd1, $wd2] = $s['weekdays'];

            for ($date = $s['masuk']->copy(); $date->lte($hariIni); $date->addDay()) {
                $iso = $date->dayOfWeekIso;
                if ($iso !== $wd1 && $iso !== $wd2) {
                    continue;
                }

                $r = mt_rand(1, 100);
                $status = $r <= 88 ? 'hadir' : ($r <= 93 ? 'izin' : ($r <= 97 ? 'sakit' : 'alpha'));

                $rows[] = [
                    'user_id' => $userId,
                    'admin_id' => $this->pickAdmin(),
                    'tanggal' => $date->toDateString(),
                    'sesi' => $s['sesi'],
                    'status' => $status,
                    'catatan' => match ($status) {
                        'izin' => 'Izin dari orang tua via WhatsApp.',
                        'sakit' => 'Sakit, disertai keterangan orang tua.',
                        'alpha' => 'Tidak hadir tanpa keterangan.',
                        default => null,
                    },
                    'created_at' => $date->copy()->setTime(16, 0),
                    'updated_at' => $date->copy()->setTime(16, 0),
                ];

                if (count($rows) >= 500) {
                    DB::table('absensis')->insert($rows);
                    $rows = [];
                }
            }
        }

        if (! empty($rows)) {
            DB::table('absensis')->insert($rows);
        }
    }

    // ===== PENILAIAN =====

    private function seedPenilaian(): void
    {
        $suratPendek = DB::table('surahs')->whereBetween('id', [93, 114])->get(['nama_latin', 'jumlah_ayat'])->all();
        $doaJudul = DB::table('duas')->pluck('judul')->all();
        $hariIni = Carbon::parse('2026-12-12');

        $bacaRows = $hafalanRows = $tulisRows = $praktikRows = [];
        $praktikKomponenMap = []; // tempKey => komponen list

        foreach ($this->santri as $userId => $s) {
            // --- Baca ---
            $nBaca = mt_rand(4, 7);
            for ($k = 0; $k < $nBaca; $k++) {
                $tanggal = $this->randomTanggal($s['masuk'], $hariIni);
                [$jenis, $jilid, $posisi] = $this->posisiBaca($s['level']);
                $kelancaran = $this->weighted(['lancar' => 50, 'cukup' => 35, 'perlu_latihan' => 15]);

                $bacaRows[] = [
                    'user_id' => $userId,
                    'admin_id' => $this->pickAdmin(),
                    'tanggal' => $tanggal,
                    'jenis_bacaan' => $jenis,
                    'jilid_juz' => $jilid,
                    'halaman_ayat' => null,
                    'keterangan_posisi' => $posisi,
                    'kelancaran' => $kelancaran,
                    'catatan_tajwid' => $kelancaran === 'lancar' ? 'Tajwid sudah baik.' : 'Beberapa hukum tajwid perlu diulang bersama.',
                    'catatan_umum' => $this->catatanBaca($kelancaran),
                    'created_at' => $tanggal . ' 16:30:00',
                    'updated_at' => $tanggal . ' 16:30:00',
                ];
            }

            // --- Hafalan ---
            $nHafalan = mt_rand(2, 5);
            for ($k = 0; $k < $nHafalan; $k++) {
                $tanggal = $this->randomTanggal($s['masuk'], $hariIni);
                if (mt_rand(0, 1)) {
                    $surat = $suratPendek[array_rand($suratPendek)];
                    $namaItem = 'Surat ' . $surat->nama_latin . ' (' . $surat->jumlah_ayat . ' ayat)';
                    $jenisH = 'surat';
                } else {
                    $namaItem = $doaJudul[array_rand($doaJudul)];
                    $jenisH = 'doa';
                }
                $status = $this->weighted(['hafal_sempurna' => 55, 'hafal_dengan_kesalahan' => 30, 'perlu_diulang' => 15]);

                $hafalanRows[] = [
                    'user_id' => $userId,
                    'admin_id' => $this->pickAdmin(),
                    'tanggal' => $tanggal,
                    'jenis_hafalan' => $jenisH,
                    'nama_item' => $namaItem,
                    'status' => $status,
                    'catatan' => match ($status) {
                        'hafal_sempurna' => 'Hafal lancar tanpa salah, masha Allah.',
                        'hafal_dengan_kesalahan' => 'Ada satu-dua lafal terlewat, minta diulang pertemuan depan.',
                        default => 'Belum stabil, perlu pengulangan harian di rumah.',
                    },
                    'created_at' => $tanggal . ' 16:30:00',
                    'updated_at' => $tanggal . ' 16:30:00',
                ];
            }

            // --- Tulis ---
            $nTulis = mt_rand(2, 5);
            for ($k = 0; $k < $nTulis; $k++) {
                $tanggal = $this->randomTanggal($s['masuk'], $hariIni);
                $nilai = mt_rand(58, 98);
                $grade = $nilai >= 85 ? 'A' : ($nilai >= 70 ? 'B' : 'C');

                $tulisRows[] = [
                    'user_id' => $userId,
                    'admin_id' => $this->pickAdmin(),
                    'tanggal' => $tanggal,
                    'materi' => self::MATERI_TULIS[array_rand(self::MATERI_TULIS)],
                    'nilai' => $nilai,
                    'grade' => $grade,
                    'catatan' => match ($grade) {
                        'A' => 'Rapi dan proporsional, pertahankan.',
                        'B' => 'Sudah cukup rapi, masih ada huruf kurang pas.',
                        default => 'Perlu latihan menulis di rumah setiap hari.',
                    },
                    'created_at' => $tanggal . ' 16:30:00',
                    'updated_at' => $tanggal . ' 16:30:00',
                ];
            }

            // --- Praktik ---
            $nPraktik = mt_rand(1, 3);
            for ($k = 0; $k < $nPraktik; $k++) {
                $tanggal = $this->randomTanggal($s['masuk'], $hariIni);
                $jenis = $this->weighted(['wudhu' => 35, 'sholat_fardhu' => 30, 'membaca_doa' => 15, 'sholat_sunnah' => 10, 'tayamum' => 10]);
                $komponen = $this->komponenPraktik($jenis);

                $key = $userId . '_' . $k;
                $praktikKomponenMap[$key] = $komponen;

                $praktikRows[] = [
                    'tempKey' => $key,
                    'userId' => $userId,
                    'tanggal' => $tanggal,
                    'jenis' => $jenis,
                ];
            }
        }

        foreach (array_chunk($bacaRows, 500) as $chunk) {
            DB::table('penilaian_bacas')->insert($chunk);
        }
        foreach (array_chunk($hafalanRows, 500) as $chunk) {
            DB::table('penilaian_hafalans')->insert($chunk);
        }
        foreach (array_chunk($tulisRows, 500) as $chunk) {
            DB::table('penilaian_tulises')->insert($chunk);
        }

        // Praktik + komponen (butuh insertGetId)
        foreach ($praktikRows as $p) {
            $sempurna = mt_rand(0, 100) <= 60;
            $komponen = $praktikKomponenMap[$p['tempKey']];

            $praktikId = DB::table('penilaian_praktiks')->insertGetId([
                'user_id' => $p['userId'],
                'admin_id' => $this->pickAdmin(),
                'tanggal' => $p['tanggal'],
                'jenis_praktik' => $p['jenis'],
                'catatan' => $sempurna
                    ? 'Seluruh gerakan dan urutan benar, luar biasa.'
                    : 'Masih ada komponen yang perlu diulang, dinilai ulang pertemuan depan.',
                'created_at' => $p['tanggal'] . ' 16:30:00',
                'updated_at' => $p['tanggal'] . ' 16:30:00',
            ]);

            $komRows = [];
            foreach ($komponen as $namaKomponen) {
                $komRows[] = [
                    'penilaian_praktik_id' => $praktikId,
                    'nama_komponen' => $namaKomponen,
                    'is_terpenuhi' => $sempurna || mt_rand(0, 100) <= 75 ? 1 : 0,
                ];
            }
            DB::table('penilaian_praktik_komponens')->insert($komRows);
        }
    }

    private function randomTanggal(Carbon $min, Carbon $max): string
    {
        $diff = max(1, $min->diffInDays($max));
        return $min->copy()->addDays(mt_rand(0, $diff))->toDateString();
    }

    private function weighted(array $weights): string
    {
        $total = array_sum($weights);
        $r = mt_rand(1, $total);
        foreach ($weights as $value => $weight) {
            $r -= $weight;
            if ($r <= 0) {
                return $value;
            }
        }
        return array_key_first($weights);
    }

    private function posisiBaca(int $levelId): array
    {
        if ($levelId === 1) {
            return ['iqra', null, 'Pengenalan huruf hijaiyah, hal. ' . mt_rand(2, 8)];
        }
        if ($levelId >= 8) {
            $juz = mt_rand(1, 30);
            return ['alquran', $juz, 'Juz ' . $juz . ', hal. ' . mt_rand(2, 40)];
        }
        $jilid = $levelId - 1; // Iqra 1-6
        return ['iqra', $jilid, 'Jilid ' . $jilid . ', hal. ' . mt_rand(2, 60) . ', ayat ' . mt_rand(1, 5) . '-' . mt_rand(6, 10)];
    }

    private function catatanBaca(string $kelancaran): string
    {
        return match ($kelancaran) {
            'lancar' => 'Membaca mengalir dan percaya diri, pertahankan.',
            'cukup' => 'Sudah membaik, tempo perlu ditambah sedikit.',
            default => 'Masih terbata di beberapa huruf, perlu pendampingan ekstra.',
        };
    }

    private function komponenPraktik(string $jenis): array
    {
        return match ($jenis) {
            'wudhu' => ['Niat', 'Membasuh wajah', 'Membasuh kedua tangan', 'Mengusap kepala', 'Membasuh kedua kaki', 'Tertib urutannya', 'Doa setelah wudhu'],
            'sholat_fardhu' => ['Niat', 'Takbiratul ihram', 'Membaca Al-Fatihah', 'Ruku dan ifthiral', 'Duduk di antara dua sujud', 'Sujud', 'Salam'],
            'sholat_sunnah' => ['Niat', 'Membaca Al-Fatihah', 'Ruku', 'Sujud', 'Duduk tahiyat akhir', 'Salam'],
            'tayamum' => ['Niat', 'Menepukkan kedua telapak tangan ke tanah', 'Mengusap wajah', 'Mengusap kedua tangan', 'Tertib urutannya'],
            default => ['Doa sebelum makan', 'Doa sesudah makan', 'Doa sebelum tidur', 'Doa masuk masjid', 'Doa keluar masjid'],
        };
    }

    // ===== PENDAFTAR PSB =====

    private function seedPendaftar(): void
    {
        $statuses = [
            ...array_fill(0, 8, 'baru'),
            ...array_fill(0, 7, 'dihubungi'),
            ...array_fill(0, 10, 'diterima'),
            ...array_fill(0, 5, 'ditolak'),
        ];

        $rows = [];
        foreach ($statuses as $i => $status) {
            [$nama, $panggilan, $jk] = self::NAMA_SANTRI[$i + 20];
            $dibuat = Carbon::parse('2026-06-01')->addDays(mt_rand(0, 180));

            $rows[] = [
                'nama_lengkap' => $nama,
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => Carbon::now()->subYears(mt_rand(6, 11))->toDateString(),
                'jenis_kelamin' => $jk,
                'nama_orang_tua' => self::NAMA_ORANG_TUA[array_rand(self::NAMA_ORANG_TUA)],
                'no_wa' => '628' . mt_rand(10, 99) . mt_rand(1000000, 9999999),
                'alamat' => self::ALAMAT_POOL[array_rand(self::ALAMAT_POOL)],
                'pernah_mengaji' => mt_rand(0, 1),
                'level_mengaji_sebelumnya' => mt_rand(0, 1) ? 'Iqra ' . mt_rand(1, 6) : null,
                'catatan_tambahan' => mt_rand(0, 1) ? 'Anak ingin belajar sesi sore setelah pulang sekolah.' : null,
                'status' => $status,
                'catatan_internal' => match ($status) {
                    'baru' => null,
                    'dihubungi' => 'Sudah dikonfirmasi via WhatsApp, menunggu jadwal tes penempatan.',
                    'diterima' => 'Lulus tes penempatan, sudah terdaftar sebagai santri aktif.',
                    default => 'Ditolak: sudah terdaftar di TPQ lain dengan jadwal bentrok.',
                },
                'user_id' => null,
                'created_at' => $dibuat,
                'updated_at' => $dibuat->copy()->addDays(mt_rand(1, 10)),
            ];
        }
        DB::table('pendaftars')->insert($rows);
    }

    // ===== GALERI / TESTIMONI / PENGURUS =====

    private function seedGaleri(): void
    {
        $rows = [];
        foreach (self::JUDUL_GALERI as $i => $judul) {
            $rows[] = [
                'judul' => trim($judul),
                'gambar' => '/images/default-gallery-' . (($i % 4) + 1) . '.webp',
                'kategori' => self::KATEGORI_GALERI[$i % count(self::KATEGORI_GALERI)],
                'urutan' => 5 + $i,
                'is_active' => true,
                'created_at' => Carbon::parse('2026-06-15')->addDays($i * 7),
                'updated_at' => now(),
            ];
        }
        DB::table('galleries')->insert($rows);
    }

    private function seedTestimoni(): void
    {
        $isi = [
            'Alhamdulillah, anak saya dulu sama sekali belum bisa hijaiyah, sekarang sudah lancar baca Iqra jilid 3. Ustadz-ustadznya sabar banget.',
            'Lingkungan belajarnya nyaman dan tertib. Anak jadi semangat tiap mau sore ke TPQ, tidak perlu disuruh dua kali.',
            'Sistem pencatatan hafalannya rapi, orang tua bisa pantau perkembangan lewat laporan berkala. Recommended untuk warga sekitar.',
            'Program tahfidznya terstruktur, anak saya sudah hafal 5 juzuz dengan metode mengulang yang konsisten.',
            'Selain mengaji, anak juga diajari adab dan praktik sholat langsung. Pembiasaan doa harian jadi terbawa di rumah.',
            'Kegiatan outing dan manasik anak-anaknya seru-seru, bukan cuma belajar duduk. Konsep mengaji jadi menyenangkan.',
            'Guru-gurunya komunikatif, kalau anak sakit atau izin langsung ada notifikasi. Rasa aman orang tua terjaga.',
            'Anak saya yang pemalu sekarang berani tampil adzan di depan kelas. Percaya dirinya berkembang pesat.',
            'Fasilitas lengkap dan bersih. Ruang kelas sejuk, tempat wudhu terawat, buku-buku pegangan juga disiapkan.',
            'Dua tahun jadi anggota, semua adik-adik saya juga didaftarkan ke sini. Terbukti membekali bacaan Al-Qur\'an dengan benar.',
            'Progress anak terlihat jelas tiap semester lewat rapor mengaji. Target jilid dan hafalannya terukur rapi.',
            'Alhamdulillah ada TPQ berkualitas dekat rumah. Harga bulakannya terjangkau dengan kualitas pembinaan seperti ini.',
        ];
        $roles = [
            'Orang Tua Santri Iqra 3', 'Orang Tua Santri Tahfidz', 'Orang Tua Santri Pra-Iqra',
            'Orang Tua Santri Al-Qur\'an', 'Orang Tua Dua Santri', 'Alumni TPQ',
            'Orang Tua Santri Iqra 5', 'Orang Tua Santri Iqra 1', 'Wali Murid',
            'Alumni & Kakak Santri', 'Orang Tua Santri Iqra 2', 'Orang Tua Santri Baru',
        ];

        $rows = [];
        foreach ($isi as $i => $text) {
            $nama = self::NAMA_ORANG_TUA[$i];
            $rows[] = [
                'nama' => str_replace(['Bpk. ', 'Ibu '], ['H. ', 'Hj. '], $nama),
                'role' => $roles[$i],
                'foto' => null,
                'isi' => $text,
                'rating' => mt_rand(4, 5),
                'urutan' => 4 + $i,
                'is_active' => true,
                'created_at' => Carbon::parse('2026-07-01')->addDays($i * 6),
                'updated_at' => now(),
            ];
        }
        DB::table('testimonis')->insert($rows);
    }

    private function seedPengurus(): void
    {
        $rows = [
            ['Ustadzah Halimah Zahra', 'Sekretaris', 4],
            ['Ustadz Ridwan Kamil Hakim', 'Bendahara', 5],
            ['Ustadz Bagus Prasetyo', 'Ketua Pengajar', 6],
            ['Ustadzah Salma Rahmawati', 'Koordinator Tahfidz', 7],
            ['Ustadz Ilham Akbar Maulana', 'Humas & Publikasi', 8],
        ];
        DB::table('pengurus_profiles')->insert(array_map(fn ($r) => [
            'nama' => $r[0],
            'jabatan' => $r[1],
            'foto' => null,
            'urutan' => $r[2],
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ], $rows));
    }

    // ===== PENGUMUMAN =====

    private function seedPengumuman(): void
    {
        $items = [
            ['Jadwal Ujian Kenaikan Jilid Semester Ini', 'Ujian kenaikan jilid akan dilaksanakan mulai pekan ketiga bulan ini. Mohon santri menyiapkan halaman yang telah ditargetkan ustadz/ustadzah pengampu.', true, null],
            ['Libur Idulfitri & Jadwal Masuk Kembali', 'TPQ libur selama Idulfitri dan kegiatan belajar mengajar kembali sepekan setelahnya. Silakan pantau grup wali murid untuk info detail.', true, '2026-04-15'],
            ['Pendaftaran Santri Baru Gelombang II Dibuka', 'Gelombang kedua pendaftaran santri baru dibuka hingga kuota terpenuhi. Formulir tersedia online melalui menu Daftar Santri di situs ini.', true, null],
            ['Rapat Koordinasi Pengajar Bulanan', 'Seluruh ustadz/ustadzah diharapkan hadir pada rapat koordinasi evaluasi kurikulum, hari Sabtu pukul 16.00 di aula.', true, null],
            ['Simulasi Manasik Haji Anak', 'Kegiatan simulasi manasik haji akan digelar akhir bulan di halaman TPQ. Santri diminta membawa mukena/pelekat dan buku panduan.', true, '2026-08-30'],
            ['Pembaruan Kartu Absensi Santri', 'Kartu absensi digital akan diterbitkan ulang. Santri memotret ulang di sekretariat mulai pekan depan.', true, null],
            ['Pengumpulan Sumbangan Buku Al-Qur\'an', 'TPQ menerima sumbangan mushaf Al-Qur\'an dan buku Iqra baru/bekas layak pakai untuk perpustakaan santri.', true, null],
            ['Wisuda Tahfidz Angkatan Ketiga', 'Acara wisuda tahfidz angkatan ketiga insya Allah diselenggarakan bersama haul TPQ. Detail rundown menyusul.', true, '2026-11-20'],
            ['Perpanjangan Pembayaran SPP Triwulan', 'Pembayaran SPP triwulan diperpanjang hingga tanggal 10. Pembayaran dapat diterima bendahara saat jam kegiatan.', true, null],
            ['Kelas Tambahan Tajwid untuk Al-Qur\'an', 'Kelas tambahan tajwid praktis untuk santri level Al-Qur\'an digelar setiap Sabtu pekan pertama dan ketiga.', true, null],
            ['[Draft] Lomba Tahfidz Antar Kelas', 'Draf rencana lomba tahfidz antar kelas menyambut bulan sukses. Menunggu persetujuan ketua pengajar.', false, null],
            ['[Draft] Kerja Bakti Akhir Tahun', 'Rencana kerja bakti pembersihan aula dan tempat wudhu bersama wali murid, menunggu penetapan tanggal.', false, null],
        ];

        $rows = [];
        foreach ($items as $i => [$judul, $isi, $semua, $berakhir]) {
            $mulai = Carbon::parse('2026-06-10')->addDays($i * 14);
            $rows[] = [
                'admin_id' => $this->pickAdmin(),
                'judul' => $judul,
                'isi' => $isi,
                'target_semua' => $semua,
                'level_target_id' => null,
                'tanggal_mulai' => $mulai->toDateString(),
                'tanggal_berakhir' => $berakhir,
                'status' => str_starts_with($judul, '[Draft]') ? 'draft' : 'published',
                'created_at' => $mulai->copy()->subDays(2)->setTime(8, 0),
                'updated_at' => $mulai->copy()->setTime(8, 30),
            ];
        }
        DB::table('pengumumans')->insert($rows);
    }

    // ===== KISAH ISLAMI =====

    private function seedKisah(): void
    {
        $rows = [];
        foreach (self::KISAH as $i => [$judul, $kategori, $paragrafUtama]) {
            $konten = <<<HTML
<p><strong>$paragrafUtama.</strong> Kisah ini menjadi salah satu teladan paling menginspirasi dalam sejarah Islam yang disukai para santri saat sesi cerita sore.</p>
<p>Dari peristiwa tersebut, para ustadz dan ustadzah mengambil benang merah kesabaran, ketulusan, serta ketergantungan penuh kepada Allah dalam setiap keadaan, baik saat lapang maupun sempit.</p>
<p>Di akhir sesi, santri diajak berpikir: bagaimana menerapkan nilai kisah ini dalam keseharian di rumah dan di sekolah, misalnya berbagi dengan teman, jujur saat ujian, dan rajin berdoa.</p>
HTML;

            $rows[] = [
                'admin_id' => $this->pickAdmin(),
                'judul' => $judul,
                'thumbnail' => null,
                'konten' => $konten,
                'kategori' => $kategori,
                'level_target_id' => null,
                'status' => $i === 9 ? 'draft' : 'published',
                'created_at' => Carbon::parse('2026-07-05')->addDays($i * 5),
                'updated_at' => now(),
            ];
        }
        DB::table('cerita_kisahs')->insert($rows);
    }

    // ===== PANDUAN PRAKTIK =====

    private function seedPanduan(): void
    {
        $panduan = [
            ['Tata Cara Wudhu yang Benar', 'wudhu', 'Panduan lengkap urutan wudhu sesuai tuntunan Rasulullah, lengkap dengan doa-doa pendeknya.', [
                ['Niat dan Bismillah', 'Berniat dalam hati hendak berwudhu untuk menghilangkan hadas kecil, lalu membaca Bismillah.'],
                ['Membasuh Kedua Telapak Tangan', 'Membasuh kedua telapak tangan tiga kali hingga bersih di sela-sela jarinya.'],
                ['Berkumur-kumur', 'Mengambil air dengan tangan kanan, berkumur tiga kali dengan lembut.'],
                ['Menghirup Air ke Hidung', 'Menghirup air sedikit ke hidung lalu mengeluarkannya, tiga kali.'],
                ['Membasuh Wajah', 'Membasuh seluruh wajah dari tumbuh rambut hingga dagu, telinga ke telinga, tiga kali.'],
                ['Membasuh Kedua Tangan hingga Siku', 'Tangan kanan dulu kemudian kiri, masing-masing tiga kali hingga siku.'],
                ['Mengusap Kepala dan Telinga', 'Mengusap sebagian kepala dengan tangan basah, lalu mengusap telinga bagian dalam dan luar.'],
                ['Membasuh Kedua Kaki hingga Mata Kaki', 'Kaki kanan lalu kiri, tiga kali, hingga bersih termasuk sela jari.'],
            ]],
            ['Tata Cara Sholat Fardhu untuk Pemula', 'sholat_fardhu', 'Langkah sholat fardhu dari takbir hingga salam dengan bacaan yang mudah dihafal santri.', [
                ['Berdiri dan Berniat', 'Menghadap kiblat, berniat sholat yang akan dikerjakan jumlah rakaatnya.'],
                ['Takbiratul Ihram', 'Mengangkat kedua tangan sejajar telinga sambil mengucapkan Allahu Akbar, lalu menutup tangan di dada.'],
                ['Membaca Doa Iftitah dan Al-Fatihah', 'Membaca doa iftitah, ta\'awudz, lalu surat Al-Fatihah dan bacaan surat pendek.'],
                ['Ruku dengan Tumaqninah', 'Membungkuk dengan punggung rata sambil membaca Subhaana Rabbiyal Adziim tiga kali.'],
                ['Iktidal dan Sujud', 'Kembali berdiri membaca Sami\'allahu liman hamidah, lalu sujud membaca Subhaana Rabbiyal A\'laa tiga kali.'],
                ['Duduk di Antara Dua Sujud', 'Duduk tenang membaca Rabbighfirlii, lalu sujud kedua.'],
                ['Tahiyat Akhir dan Salam', 'Setelah rakaat terakhir duduk membaca tahiyat dan sholawat, lalu mengucapkan salam ke kanan dan kiri.'],
            ]],
            ['Tata Cara Tayamum', 'tayamum', 'Cara bersuci dengan debu suci saat tidak ada air, dijelaskan sederhana untuk santri.', [
                ['Berniat Tayamum', 'Berniat dalam hati melakukan tayamum untuk menghilangkan hadas kecil karena tidak ada air.'],
                ['Menepukkan Kedua Telapak Tangan', 'Menepukkan kedua telapak tangan di atas debu tanah/batu suci satu kali.'],
                ['Mengusap Wajah', 'Mengusap seluruh wajah dengan kedua telapak tangan.'],
                ['Menepukkan Kembali dan Mengusap Tangan', 'Menepukkan kembali lalu mengusap tangan kanan hingga siku dengan tangan kiri, dan sebaliknya.'],
                ['Menutup dengan Doa', 'Membaca doa setelah tayamum dan berdzikir kepada Allah.'],
            ]],
            ['Doa-Doa Harian Santri', 'membaca_doa', 'Kumpulan doa wajib hafal yang diamalkan sehari-hari: makan, tidur, masuk masjid, dan lainnya.', [
                ['Doa Sebelum dan Sesudah Makan', 'Membiasakan bismillah sebelum makan dan alhamdulillah setelah selesai.'],
                ['Doa Sebelum Tidur', 'Berbaring miring kanan, membaca doa dan tiga kali pengampun dosa sebelum tidur.'],
                ['Doa Masuk dan Keluar Kamar Mandi', 'Membaca doa masuk dengan tangan kiri dulu, keluar dengan kaki kanan dulu.'],
                ['Doa Masuk dan Keluar Masjid', 'Doa masuk masjid membaca sholawat, keluar masjid berdoa keberkahan ilmu.'],
                ['Doa Untuk Orang Tua', 'Membaca doa rabbighfirlii wa liwalidaya setiap selesai sholat.'],
            ]],
            ['Sholat Sunnah Witir', 'sholat_sunnah', 'Panduan sholat sunnah witir tiga rakaat dengan doa qunut pendek.', [
                ['Niat Dua Rakaat Pertama', 'Berniat sholat witir, mengerjakan dua rakaat pertama seperti sholat biasa dengan tahiyat awal.'],
                ['Rakaat Ketiga dengan Al-Fatihah', 'Berdiri lagi, membaca Al-Fatihah dan surat pendek tambahan.'],
                ['Doa Qunut Sebelum Ruku', 'Mengangkat tangan membaca doa qunut pendek sebelum ruku rakaat ketiga.'],
                ['Ruku, Sujud, Tahiyat Akhir', 'Melanjutkan ruku, dua sujud, tahiyat akhir, dan salam seperti biasa.'],
            ]],
            ['Adab Makan yang Baik', 'akhlak', 'Latihan adab makan sesuai tuntunan: basmalah, makan tiga jari, dan syukur setelah kenyang.', [
                ['Mencuci Tangan Sebelum Makan', 'Membiasakan cuci tangan sebelum dan sesudah makan.'],
                ['Membaca Bismillah', 'Membaca bismillah di awal, dan jika lupa: bismillahi awwalahu wa aakhirahu.'],
                ['Makan dengan Tangan Kanan', 'Mengambil dan menyuapkan makanan dengan tangan kanan, tiga jari.'],
                ['Makan dari Sisi Terdekat', 'Tidak mengambil makanan dari tengah piring atau sisi yang jauh.'],
                ['Duduk dengan Adab', 'Duduk tenang, tidak berdiri atau berjalan saat makan.'],
                ['Membaca Doa Setelah Makan', 'Membaca doa syukur setelah selesai dan mengucap alhamdulillah.'],
            ]],
        ];

        foreach ($panduan as $i => [$judul, $jenis, $deskripsi, $langkah]) {
            $panduanId = DB::table('panduan_praktiks')->insertGetId([
                'admin_id' => $this->pickAdmin(),
                'judul' => $judul,
                'cover_image' => null,
                'deskripsi' => $deskripsi,
                'jenis_praktik' => $jenis,
                'level_target_id' => null,
                'status' => $i === 5 ? 'draft' : 'published',
                'created_at' => Carbon::parse('2026-07-10')->addDays($i * 6),
                'updated_at' => now(),
            ]);

            $rows = [];
            foreach ($langkah as $urut => [$judulLangkah, $deskripsiLangkah]) {
                $rows[] = [
                    'panduan_praktik_id' => $panduanId,
                    'nomor_urut' => $urut + 1,
                    'judul_langkah' => $judulLangkah,
                    'deskripsi' => $deskripsiLangkah,
                    'gambar' => null,
                ];
            }
            DB::table('langkah_panduans')->insert($rows);
        }
    }

    // ===== FLASHCARD =====

    private function seedFlashcard(): void
    {
        // Deck 1: Doa Harian Santri (sistem doa)
        $doas = DB::table('duas')->orderBy('urutan')->get(['judul', 'transliterasi', 'terjemahan'])->all();
        $rows = [];
        foreach ($doas as $i => $doa) {
            $rows[] = [
                'deck_id' => 1,
                'front_content' => $doa->judul,
                'back_content' => $doa->transliterasi . "\n\n" . $doa->terjemahan,
                'urutan' => $i + 1,
            ];
        }

        // Deck 2: Hadits Akhlak Mulia (sistem hadist)
        $hadiths = DB::table('hadiths')->orderBy('id')->get(['terjemahan', 'sumber_kitab'])->all();
        foreach ($hadiths as $i => $hadith) {
            $rows[] = [
                'deck_id' => 2,
                'front_content' => $hadith->terjemahan,
                'back_content' => 'Sumber: ' . $hadith->sumber_kitab,
                'urutan' => $i + 1,
            ];
        }

        DB::table('flashcard_items')->insert($rows);
    }
}
