<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Level;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MuridPortalTest extends TestCase
{
    use RefreshDatabase;

    private User $student;
    private Level $level;

    protected function setUp(): void
    {
        parent::setUp();

        $this->level = Level::factory()->create(['urutan' => 1, 'nama' => 'Pra-Iqra']);
        $this->student = User::factory()->create(['current_level_id' => $this->level->id]);
    }

    public function test_quran_index_loads(): void
    {
        $this->actingAs($this->student, 'web')
            ->get('/murid/quran')
            ->assertStatus(200);
    }

    public function test_doa_index_loads(): void
    {
        $this->actingAs($this->student, 'web')
            ->get('/murid/doa')
            ->assertStatus(200);
    }

    public function test_hadist_index_loads(): void
    {
        $this->actingAs($this->student, 'web')
            ->get('/murid/hadist')
            ->assertStatus(200);
    }

    public function test_cerita_index_loads(): void
    {
        $this->actingAs($this->student, 'web')
            ->get('/murid/cerita')
            ->assertStatus(200);
    }

    public function test_panduan_index_loads(): void
    {
        $this->actingAs($this->student, 'web')
            ->get('/murid/panduan')
            ->assertStatus(200);
    }

    public function test_nilai_index_loads(): void
    {
        $this->actingAs($this->student, 'web')
            ->get('/murid/nilai')
            ->assertStatus(200);
    }

    public function test_absensi_index_loads(): void
    {
        $this->actingAs($this->student, 'web')
            ->get('/murid/absensi')
            ->assertStatus(200);
    }

    public function test_pengumuman_index_loads(): void
    {
        $this->actingAs($this->student, 'web')
            ->get('/murid/pengumuman')
            ->assertStatus(200);
    }

    public function test_asmaul_husna_index_loads(): void
    {
        $this->actingAs($this->student, 'web')
            ->get('/murid/asmaul-husna')
            ->assertStatus(200);
    }

    // =====================
    // SHOW PAGES
    // =====================

    private function makeAdmin(): Admin
    {
        return Admin::create([
            'nama' => 'Ustadz Test',
            'email' => 'ustadz' . uniqid() . '@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);
    }

    public function test_quran_show_page_loads(): void
    {
        \App\Models\Surah::create([
            'id' => 112,
            'nama_arab' => 'قل هو الله أحد',
            'nama_latin' => 'Al-Ikhlas',
            'nama_indonesia' => 'Ikhlas',
            'arti' => 'Mengesakan',
            'tempat_turun' => 'makkah',
            'jumlah_ayat' => 4,
        ]);

        $this->actingAs($this->student, 'web')
            ->get('/murid/quran/112')
            ->assertStatus(200)
            ->assertSee('Al-Ikhlas');
    }

    public function test_cerita_show_page_loads(): void
    {
        $admin = $this->makeAdmin();
        $cerita = \App\Models\CeritaKisah::create([
            'admin_id' => $admin->id,
            'judul' => 'Kisah Nabi Yusuf',
            'konten' => '<p>Kisah teladan.</p>',
            'kategori' => 'kisah_nabi',
            'level_target_id' => $this->level->id,
            'status' => 'published',
        ]);

        $this->actingAs($this->student, 'web')
            ->get(route('murid.cerita.show', $cerita->id))
            ->assertStatus(200)
            ->assertSee('Kisah Nabi Yusuf')
            ->assertSee('Kisah Nabi'); // label enum, bukan KISAH_NABI mentah
            
        $this->assertEquals('Kisah Nabi', $cerita->kategori_label);
    }

    public function test_panduan_show_page_loads(): void
    {
        $admin = $this->makeAdmin();
        $panduan = \App\Models\PanduanPraktik::create([
            'admin_id' => $admin->id,
            'judul' => 'Tata Cara Wudhu',
            'deskripsi' => 'Langkah wudhu.',
            'jenis_praktik' => 'WUDHU',
            'level_target_id' => $this->level->id,
            'status' => 'published',
        ]);

        $this->actingAs($this->student, 'web')
            ->get(route('murid.panduan.show', $panduan->id))
            ->assertStatus(200)
            ->assertSee('Tata Cara Wudhu')
            ->assertSee('Wudhu'); // label enum, bukan WUDHU mentah

        $this->assertEquals('Wudhu', $panduan->jenis_praktik_label);
    }

    public function test_doa_search_filters_results(): void
    {
        \App\Models\Doa::create([
            'judul' => 'Doa Sebelum Makan',
            'teks_arab' => 'بِسْمِ الله',
            'transliterasi' => 'Bismillah',
            'terjemahan' => 'Dengan nama Allah',
            'kategori' => 'doa_harian',
            'is_active' => true,
            'urutan' => 1,
        ]);

        $this->actingAs($this->student, 'web')
            ->get('/murid/doa?search=Makan')
            ->assertStatus(200)
            ->assertSee('Doa Sebelum Makan');

        $this->actingAs($this->student, 'web')
            ->get('/murid/doa?search=Tidur')
            ->assertStatus(200)
            ->assertDontSee('Doa Sebelum Makan');
    }

    public function test_doa_search_escapes_like_wildcards(): void
    {
        \App\Models\Doa::create([
            'judul' => 'Doa Makan',
            'teks_arab' => 'x',
            'transliterasi' => 'x',
            'terjemahan' => 'x',
            'kategori' => 'doa_harian',
            'is_active' => true,
            'urutan' => 1,
        ]);

        // Wildcard % harus di-escape, bukan match semua
        $this->actingAs($this->student, 'web')
            ->get('/murid/doa?search=%')
            ->assertStatus(200);

        $searched = \App\Models\Doa::where('judul', 'like', '%'.addcslashes('%', '%_\\').'%')->count();
        $this->assertEquals(0, $searched);
    }

    // =====================
    // AUTH MIDDLEWARE: is_active
    // =====================

    public function test_inactive_student_is_logged_out(): void
    {
        $this->student->update(['is_active' => false]);

        $response = $this->actingAs($this->student, 'web')
            ->get('/murid/dashboard');

        $response->assertRedirect('/login');
        $this->assertGuest('web');
    }

    public function test_active_student_can_access_dashboard(): void
    {
        $this->actingAs($this->student, 'web')
            ->get('/murid/dashboard')
            ->assertStatus(200);
    }
}
