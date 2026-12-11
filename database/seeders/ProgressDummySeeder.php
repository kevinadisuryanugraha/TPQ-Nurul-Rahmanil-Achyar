<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

/**
 * Seeder data dummy progres untuk murid Budi & Anita.
 *
 * Mengisi: absensi, penilaian (baca, hafalan, tulis, praktik + komponen),
 * badge, riwayat level, poin, dan jumlah flashcard.
 *
 * Jalankan: php artisan db:seed --class=ProgressDummySeeder
 * Idempotent: data progres lama kedua user dihapus dulu.
 */
class ProgressDummySeeder extends Seeder
{
    private int $adminId = 2; // Ustadz Ahmad

    public function run(): void
    {
        $budi = User::where('username', 'budi')->firstOrFail();
        $anita = User::where('username', 'anita')->firstOrFail();

        $this->resetProgress([$budi->id, $anita->id]);

        // ===== BUDI (Iqra 3 → naik Iqra 4) =====
        $this->seedAbsensi($budi->id, Carbon::parse('2026-10-19'), Carbon::parse('2026-12-10'), [1, 4], 'Sore', [
            'izin'  => ['2026-10-26', '2026-11-13'],
            'sakit' => ['2026-11-09', '2026-11-30'],
            'alpha' => ['2026-11-23'],
        ]);

        $this->seedLevelHistory($budi->id, fromLevel: 3, promotedAt: Carbon::parse('2026-11-16'));
        $budi->update(['current_level_id' => 5]); // Iqra 4

        $this->seedPenilaianBaca($budi->id, [
            ['2026-10-19', 'iqra', 3, 'Hal. 12, Ayat 1-5', 'cukup', 'Tajwid nun sukun masih terbata, perlu latihan rutin.'],
            ['2026-10-22', 'iqra', 3, 'Hal. 12, Ayat 6-10', 'cukup', 'Mad thabiil sudah benar, tempo masih lambat.'],
            ['2026-10-26', 'iqra', 3, 'Hal. 13, Ayat 1-4', 'lancar', 'Sudah lancar, makhraj huruf tebal membaik.'],
            ['2026-10-29', 'iqra', 3, 'Hal. 13, Ayat 5-9', 'lancar', 'Kelanjutan bagus, pertahankan.'],
            ['2026-11-02', 'iqra', 3, 'Hal. 14, Ayat 1-6', 'lancar', 'Sudah lancar, tangghal tambah tempo.'],
            ['2026-11-05', 'iqra', 3, 'Hal. 14, Ayat 7-10', 'cukup', 'Ada pengulangan di ayat 9, sudah dibetulkan.'],
            ['2026-11-09', 'iqra', 3, 'Hal. 15, Ayat 1-5', 'lancar', 'Ulangan halaman lalu sudah lancar semua.'],
            ['2026-11-12', 'iqra', 3, 'Hal. 15, Ayat 6-10', 'lancar', 'Siap naik jilid, tinggal polish akhir.'],
            ['2026-11-16', 'iqra', 4, 'Hal. 1, Ayat 1-4', 'cukup', 'Awal jilid 4, huruf-huruf baru masih hati-hati.'],
            ['2026-11-19', 'iqra', 4, 'Hal. 1, Ayat 5-8', 'cukup', 'Sudah mulai terbiasa pola baru.'],
            ['2026-11-23', 'iqra', 4, 'Hal. 2, Ayat 1-5', 'lancar', 'Progres cepat setelah penyesuaian.'],
            ['2026-11-26', 'iqra', 4, 'Hal. 2, Ayat 6-10', 'lancar', 'Membaca mengalir, tajwid rapi.'],
            ['2026-11-30', 'iqra', 4, 'Hal. 3, Ayat 1-5', 'lancar', 'Sangat baik, tanpa koreksi.'],
            ['2026-12-03', 'iqra', 4, 'Hal. 3, Ayat 6-10', 'lancar', 'Konsisten lancar dua sesi terakhir.'],
            ['2026-12-07', 'iqra', 4, 'Hal. 4, Ayat 1-4', 'lancar', 'Target selesai jilid 4 awal semester depan realistis.'],
            ['2026-12-10', 'iqra', 4, 'Hal. 4, Ayat 5-8', 'lancar', 'Lancar, bimbingan qiraah bagus.'],
        ]);

        $this->seedPenilaianHafalan($budi->id, [
            ['2026-10-26', 'surat', "Surat An-Nas (3 ayat)", 'hafal_sempurna', 'Hafal lancar tanpa salah.'],
            ['2026-11-02', 'surat', 'Surat Al-Falaq (5 ayat)', 'hafal_sempurna', 'Baca dan hafal sudah mantap.'],
            ['2026-11-09', 'surat', 'Surat Al-Ikhlas (4 ayat)', 'hafal_dengan_kesalahan', 'Ayat 3 terlewat sekali, minta diulang.'],
            ['2026-11-16', 'surat', 'Surat Al-Ikhlas (4 ayat)', 'hafal_sempurna', 'Ulangan sempurna, alhamdulillah.'],
            ['2026-11-23', 'surat', 'Surat An-Nasr (3 ayat)', 'hafal_dengan_kesalahan', 'Masih tertukar antara ayat 1 dan 2.'],
            ['2026-11-30', 'doa', 'Doa Sebelum Tidur', 'hafal_sempurna', 'Hafal dengan urutan lafal benar.'],
            ['2026-12-07', 'doa', 'Doa Setelah Makan', 'hafal_sempurna', 'Rutin diamalkan di rumah, bagus.'],
        ]);

        $this->seedPenilaianTulis($budi->id, [
            ['2026-10-28', 'Menulis kata bermad thabiil', 82, 'B', 'Rapi, ada 2 huruf kurang pas ukurannya.'],
            ['2026-11-11', 'Menulis kalimat panjang harakat', 88, 'A', 'Sudah rapi dan proporsional.'],
            ['2026-11-18', 'Menulis kata bertanwin', 79, 'B', 'Tanwin fathah kadang terlewat.'],
            ['2026-11-25', 'Menulis huruf berhubungan', 91, 'A', 'Sangat rapi, sambungan huruf benar semua.'],
            ['2026-12-02', 'Menulis ayat pendek surat An-Nas', 86, 'A', 'Menyalin ayat dari mushaf dengan benar.'],
            ['2026-12-09', 'Menulis kalimat bermad qashar', 93, 'A', 'Terbaik sejauh ini, konsisten rapi.'],
        ]);

        $this->seedPenilaianPraktik($budi->id, [
            ['2026-10-30', 'wudhu', 'Praktik wudhu di tempat wudhu', [
                ['Niat', true], ['Membasuh wajah', true], ['Membasuh kedua tangan', true],
                ['Mengusap kepala', true], ['Membasuh kedua kaki', true], ['Tertib urutannya', true],
            ], 'Wudhu lengkap dan tertib.'],
            ['2026-11-06', 'sholat_fardhu', 'Praktik sholat Subuh berjamaah', [
                ['Niat', true], ['Takbiratul ihram', true], ['Membaca Al-Fatihah', false],
                ['Ruku dan ifthiral', true], ['Duduk di antara dua sujud', true], ['Sujud', true], ['Salam', true],
            ], 'Bacaan fatihah masih terbata di ayat akhir, latihan di rumah.'],
            ['2026-11-20', 'wudhu', 'Ulangan wudhu + doa setelah wudhu', [
                ['Niat', true], ['Membasuh wajah', true], ['Membasuh kedua tangan', true],
                ['Mengusap kepala', true], ['Membasuh kedua kaki', true], ['Tertib urutannya', true],
                ['Doa setelah wudhu', true],
            ], 'Sempurna, doa setelah wudhu hafal.'],
            ['2026-12-04', 'sholat_fardhu', 'Praktik sholat Dzuhur', [
                ['Niat', true], ['Takbiratul ihram', true], ['Membaca Al-Fatihah', true],
                ['Ruku dan ifthiral', true], ['Duduk di antara dua sujud', true], ['Sujud', true], ['Salam', true],
            ], 'Seluruh gerakan dan bacaan benar, luar biasa.'],
        ]);

        $this->attachBadges($budi, [1, 2, 3, 5]); // Rajin Mengaji, Disiplin Santri, Penghafal Pemula, Santri Cerdas
        $budi->update(['points' => 130, 'flashcard_completions_count' => 2]);

        // ===== ANITA (Iqra 1) =====
        $this->seedAbsensi($anita->id, Carbon::parse('2026-10-20'), Carbon::parse('2026-12-10'), [2, 5], 'Sore', [
            'izin'  => ['2026-10-30', '2026-11-24'],
            'sakit' => ['2026-11-10', '2026-12-01'],
            'alpha' => ['2026-11-17'],
        ]);

        $this->seedLevelHistory($anita->id, fromLevel: 1, promotedAt: null);
        $anita->update(['current_level_id' => 2]); // Iqra 1

        $this->seedPenilaianBaca($anita->id, [
            ['2026-10-20', 'iqra', 1, 'Hal. 5, Ayat 1-4', 'perlu_latihan', 'Kenal huruf ba-ta-tsa sudah, perlu pengulangan harian.'],
            ['2026-10-23', 'iqra', 1, 'Hal. 5, Ayat 5-8', 'perlu_latihan', 'Masih butuh bimbingan huruf Jim-Ha-Khaf.'],
            ['2026-10-27', 'iqra', 1, 'Hal. 6, Ayat 1-4', 'cukup', 'Membaik, huruf baru mulai dikenali.'],
            ['2026-10-30', 'iqra', 1, 'Hal. 6, Ayat 5-8', 'cukup', 'Cukup lancar dengan koreksi 2 kali.'],
            ['2026-11-03', 'iqra', 1, 'Hal. 7, Ayat 1-4', 'cukup', 'Fathah sudah bisa, tempo lambat tapi benar.'],
            ['2026-11-06', 'iqra', 1, 'Hal. 7, Ayat 5-8', 'lancar', 'Lancar! Antusias sekali saat belajar.'],
            ['2026-11-13', 'iqra', 1, 'Hal. 8, Ayat 1-4', 'lancar', 'Lanjutan halaman 7 lancar semua.'],
            ['2026-11-20', 'iqra', 1, 'Hal. 8, Ayat 5-8', 'cukup', 'Sedikit terbata di ayat 7, sudah dibetulkan.'],
            ['2026-11-27', 'iqra', 1, 'Hal. 9, Ayat 1-4', 'lancar', 'Kasrah sudah konsisten dibaca.'],
            ['2026-12-04', 'iqra', 1, 'Hal. 9, Ayat 5-8', 'lancar', 'Membaca mengalir, siap halaman 10.'],
            ['2026-12-08', 'iqra', 1, 'Hal. 10, Ayat 1-4', 'lancar', 'Progres bagus, semangat belajar tinggi.'],
        ]);

        $this->seedPenilaianHafalan($anita->id, [
            ['2026-11-02', 'doa', 'Doa Sebelum Makan', 'hafal_dengan_kesalahan', 'Lafal "alhamdulillah" masih terpotong, diulang pelan-pelan.'],
            ['2026-11-09', 'surat', 'Surat Al-Fatihah (7 ayat)', 'hafal_sempurna', 'Hafal utuh, bacaan jelas.'],
            ['2026-11-23', 'doa', 'Doa Masuk Kamar Mandi', 'hafal_sempurna', 'Sudah hafal dan rutin diamalkan.'],
            ['2026-12-07', 'doa', 'Doa Sebelum Makan (ulan)', 'hafal_sempurna', 'Ulangan sempurna, alhamdulillah.'],
        ]);

        $this->seedPenilaianTulis($anita->id, [
            ['2026-10-29', 'Menulis huruf hijaiyah Alif-Ba', 65, 'C', 'Bentuk huruf perlu lebih rapi.'],
            ['2026-11-12', 'Menulis huruf hijaiyah Jim-Ha', 70, 'C', 'Ada kemajuan, titik huruf perlu teliti.'],
            ['2026-11-19', 'Menulis huruf Dzal-Ra', 74, 'C', 'Rapi, tetap perlu latihan di rumah.'],
            ['2026-11-26', 'Menulis huruf Zai-Sin-Syin', 78, 'B', 'Sudah cukup rapi dan proporsional.'],
            ['2026-12-09', 'Menulis huruf Shad-Dhad', 88, 'A', 'Luar biasa, progres sangat cepat.'],
        ]);

        $this->seedPenilaianPraktik($anita->id, [
            ['2026-11-06', 'wudhu', 'Perkenalan tata cara wudhu', [
                ['Niat', true], ['Membasuh wajah', true], ['Membasuh kedua tangan', false],
                ['Mengusap kepala', false], ['Membasuh kedua kaki', true], ['Tertib urutannya', false],
            ], 'Baru mengenal urutan, pelan-pelan sudah oke.'],
            ['2026-11-27', 'wudhu', 'Praktik wudhu mandiri', [
                ['Niat', true], ['Membasuh wajah', true], ['Membasuh kedua tangan', true],
                ['Mengusap kepala', true], ['Membasuh kedua kaki', true], ['Tertib urutannya', true],
            ], 'Sudah bisa mandiri, urutan benar semua.'],
            ['2026-12-04', 'membaca_doa', 'Praktik doa harian', [
                ['Doa sebelum makan', true], ['Doa sesudah makan', false], ['Doa sebelum tidur', true],
            ], 'Doa sesudah makan masih dihafalkan minggu depan.'],
        ]);

        $this->attachBadges($anita, [1, 2, 3]); // Rajin Mengaji, Disiplin Santri, Penghafal Pemula
        $anita->update(['points' => 60, 'flashcard_completions_count' => 1]);

        $this->command->info('Data dummy progres Budi & Anita selesai diisi.');
    }

    private function resetProgress(array $userIds): void
    {
        DB::table('penilaian_praktik_komponens')
            ->whereIn('penilaian_praktik_id', DB::table('penilaian_praktiks')->whereIn('user_id', $userIds)->pluck('id'))
            ->delete();

        foreach (['penilaian_praktiks', 'penilaian_tulises', 'penilaian_hafalans', 'penilaian_bacas', 'absensis', 'user_badges', 'user_level_histories'] as $table) {
            DB::table($table)->whereIn('user_id', $userIds)->delete();
        }
    }

    private function seedAbsensi(int $userId, Carbon $start, Carbon $end, array $weekdays, string $sesi, array $exceptions): void
    {
        $rows = [];
        $tanggalSet = [];
        for ($date = $start->copy(); $date->lte($end); $date->addDay()) {
            if (! in_array($date->dayOfWeekIso, $weekdays)) {
                continue;
            }
            $key = $date->toDateString();
            if (in_array($key, $tanggalSet)) {
                continue;
            }
            $tanggalSet[] = $key;

            $status = 'hadir';
            foreach ($exceptions as $st => $dates) {
                if (in_array($key, $dates)) {
                    $status = $st;
                }
            }

            $catatan = match ($status) {
                'izin'  => 'Izin dari orang tua via WhatsApp.',
                'sakit' => 'Sakit, disertai keterangan orang tua.',
                'alpha' => 'Tidak hadir tanpa keterangan.',
                default => null,
            };

            $rows[] = [
                'user_id' => $userId,
                'admin_id' => $this->adminId,
                'tanggal' => $key,
                'sesi' => $sesi,
                'status' => $status,
                'catatan' => $catatan,
                'created_at' => $key.' 16:00:00',
                'updated_at' => $key.' 16:00:00',
            ];
        }

        DB::table('absensis')->insert($rows);
    }

    private function seedLevelHistory(int $userId, int $fromLevel, ?Carbon $promotedAt): void
    {
        $rows = [
            [
                'user_id' => $userId,
                'level_id' => $fromLevel,
                'level_sebelumnya_id' => null,
                'admin_id' => $this->adminId,
                'tipe' => 'awal',
                'catatan' => 'Penempatan level awal saat pendaftaran.',
                'created_at' => '2026-10-19 08:00:00',
            ],
        ];

        if ($promotedAt) {
            $rows[] = [
                'user_id' => $userId,
                'level_id' => $fromLevel + 1,
                'level_sebelumnya_id' => $fromLevel,
                'admin_id' => $this->adminId,
                'tipe' => 'naik',
                'catatan' => 'Naik level karena telah menyelesaikan target jilid sebelumnya.',
                'created_at' => $promotedAt->toDateString().' 16:30:00',
            ];
        }

        DB::table('user_level_histories')->insert($rows);
    }

    private function seedPenilaianBaca(int $userId, array $items): void
    {
        $rows = [];
        foreach ($items as [$tanggal, $jenis, $jilid, $posisi, $kelancaran, $catatan]) {
            $rows[] = [
                'user_id' => $userId,
                'admin_id' => $this->adminId,
                'tanggal' => $tanggal,
                'jenis_bacaan' => $jenis,
                'jilid_juz' => $jilid,
                'halaman_ayat' => null,
                'keterangan_posisi' => $posisi,
                'kelancaran' => $kelancaran,
                'catatan_tajwid' => $kelancaran === 'lancar' ? 'Tajwid sudah baik.' : 'Beberapa hukum tajwid perlu diulang.',
                'catatan_umum' => $catatan,
                'created_at' => $tanggal.' 16:30:00',
                'updated_at' => $tanggal.' 16:30:00',
            ];
        }
        DB::table('penilaian_bacas')->insert($rows);
    }

    private function seedPenilaianHafalan(int $userId, array $items): void
    {
        $rows = [];
        foreach ($items as [$tanggal, $jenis, $nama, $status, $catatan]) {
            $rows[] = [
                'user_id' => $userId,
                'admin_id' => $this->adminId,
                'tanggal' => $tanggal,
                'jenis_hafalan' => $jenis,
                'nama_item' => $nama,
                'status' => $status,
                'catatan' => $catatan,
                'created_at' => $tanggal.' 16:30:00',
                'updated_at' => $tanggal.' 16:30:00',
            ];
        }
        DB::table('penilaian_hafalans')->insert($rows);
    }

    private function seedPenilaianTulis(int $userId, array $items): void
    {
        $rows = [];
        foreach ($items as [$tanggal, $materi, $nilai, $grade, $catatan]) {
            $rows[] = [
                'user_id' => $userId,
                'admin_id' => $this->adminId,
                'tanggal' => $tanggal,
                'materi' => $materi,
                'nilai' => $nilai,
                'grade' => $grade,
                'catatan' => $catatan,
                'created_at' => $tanggal.' 16:30:00',
                'updated_at' => $tanggal.' 16:30:00',
            ];
        }
        DB::table('penilaian_tulises')->insert($rows);
    }

    private function seedPenilaianPraktik(int $userId, array $items): void
    {
        foreach ($items as [$tanggal, $jenis, $konteks, $komponen, $catatan]) {
            $praktikId = DB::table('penilaian_praktiks')->insertGetId([
                'user_id' => $userId,
                'admin_id' => $this->adminId,
                'tanggal' => $tanggal,
                'jenis_praktik' => $jenis,
                'catatan' => $catatan,
                'created_at' => $tanggal.' 16:30:00',
                'updated_at' => $tanggal.' 16:30:00',
            ]);

            $rows = array_map(fn ($k) => [
                'penilaian_praktik_id' => $praktikId,
                'nama_komponen' => $k[0],
                'is_terpenuhi' => $k[1] ? 1 : 0,
            ], $komponen);

            DB::table('penilaian_praktik_komponens')->insert($rows);
        }
    }

    private function attachBadges(User $user, array $badgeIds): void
    {
        $rows = array_map(fn ($id) => [
            'user_id' => $user->id,
            'badge_id' => $id,
            'created_at' => now(),
        ], $badgeIds);

        DB::table('user_badges')->insert($rows);
    }
}
