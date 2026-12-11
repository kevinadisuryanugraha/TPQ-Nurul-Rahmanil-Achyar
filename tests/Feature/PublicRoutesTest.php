<?php

namespace Tests\Feature;

use App\Models\Galeri;
use App\Models\LandingSetting;
use App\Models\Level;
use App\Models\Testimoni;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicRoutesTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_loads(): void
    {
        Level::factory()->create(['urutan' => 1, 'nama' => 'Pra-Iqra']);

        $response = $this->get('/');

        $response->assertStatus(200)
            ->assertSee('EducationalOrganization')
            ->assertSee('Pra-Iqra')
            ->assertSee('/models/kubah.webp')
            ->assertSee('/models/bintang8.webp');
    }

    public function test_landing_page_renders_dynamic_settings_and_conditional_sections(): void
    {
        LandingSetting::setValue('hero_headline', 'Headline Kustom Pengujian');
        LandingSetting::setValue('psb_badge', 'PSB Gelombang Uji Coba');
        LandingSetting::setValue('psb_info', 'Daftar online dalam 2 menit · Observasi ringan penempatan level');

        $this->get('/')
            ->assertStatus(200)
            ->assertSee('Headline Kustom Pengujian')
            ->assertSee('PSB Gelombang Uji Coba')
            ->assertSee('Daftar online dalam 2 menit')
            ->assertSee('Observasi ringan penempatan level')
            ->assertDontSee('id="galeri"', false)
            ->assertDontSee('id="testimoni"', false);

        Galeri::create([
            'judul' => 'Foto Uji Galeri',
            'gambar' => '/images/default-gallery-1.webp',
            'kategori' => 'Kegiatan',
            'urutan' => 1,
            'is_active' => true,
        ]);
        Testimoni::create([
            'nama' => 'Ibu Uji',
            'role' => 'Wali Santri',
            'isi' => 'Sangat membantu memantau hafalan anak.',
            'rating' => 5,
            'urutan' => 1,
            'is_active' => true,
        ]);

        $this->get('/')
            ->assertStatus(200)
            ->assertSee('Foto Uji Galeri')
            ->assertSee('Ibu Uji');
    }

    public function test_daftar_page_loads_with_safe_footer_links(): void
    {
        $response = $this->get('/daftar');

        $response->assertStatus(200)
            ->assertSee(route('landing') . '#program', false)
            ->assertDontSee('formulir ini dilindungi Google reCAPTCHA');
    }

    public function test_login_page_loads_with_navigation_links(): void
    {
        $this->get('/login')
            ->assertStatus(200)
            ->assertSee(route('landing'), false)
            ->assertSee(route('daftar.create'), false);
    }

    public function test_offline_page_is_self_contained_without_cdn(): void
    {
        $this->get('/offline')
            ->assertStatus(200)
            ->assertDontSee('cdn.tailwindcss.com')
            ->assertDontSee('fa-wifi-slash')
            ->assertSee(route('landing'), false);
    }

    public function test_public_static_pwa_seo_and_3d_assets_exist(): void
    {
        $manifest = json_decode(file_get_contents(public_path('manifest.webmanifest')), true);
        $this->assertIsArray($manifest);
        $this->assertSame('/login', $manifest['start_url']);

        $this->assertFileExists(public_path('sw.js'));
        $this->assertFileExists(public_path('sitemap.xml'));
        $this->assertGreaterThan(0, filesize(public_path('favicon.ico')));

        foreach (['kubah', 'bintang8', 'buku', 'quran_rehal', 'sajadah', 'gulungan'] as $model) {
            $this->assertFileExists(public_path("models/{$model}.glb"));
            $this->assertFileExists(public_path("models/{$model}.png"));
            $this->assertFileExists(public_path("models/{$model}.webp"));
        }
    }
}
