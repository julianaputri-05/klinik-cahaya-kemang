<?php

namespace Tests\Feature;

use App\Models\Kegiatan;
use Database\Seeders\KegiatanSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebsitePagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_displays(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Klinik Cahaya Kemang')
            ->assertSee('Beranda')
            ->assertSee('Tentang Kami')
            ->assertSee('Pelayanan')
            ->assertSee('Kegiatan');
    }

    public function test_tentang_page_displays(): void
    {
        $this->get('/tentang')
            ->assertOk()
            ->assertSee('Tentang Kami')
            ->assertSee('Nilai dan Komitmen Pelayanan');
    }

    public function test_pelayanan_page_displays(): void
    {
        $this->get('/pelayanan')
            ->assertOk()
            ->assertSee('Dokter Umum')
            ->assertSee('Dokter Gigi')
            ->assertSee('Bidan')
            ->assertSee('Tenaga Kesehatan');
    }

    public function test_kegiatan_index_displays_seeded_data(): void
    {
        $this->seed(KegiatanSeeder::class);

        $this->get('/kegiatan')
            ->assertOk()
            ->assertSee('Kegiatan')
            ->assertSee(Kegiatan::first()->judul);
    }

    public function test_kegiatan_index_paginates_six_per_page(): void
    {
        $this->seed(KegiatanSeeder::class);

        $ordered = Kegiatan::orderByDesc('tanggal')->pluck('judul');

        $this->assertCount(12, $ordered);

        $this->get('/kegiatan')
            ->assertOk()
            ->assertSee($ordered[0])
            ->assertSee($ordered[5])
            ->assertDontSee($ordered[6])
            ->assertSee('page=2');

        $this->get('/kegiatan?page=2')
            ->assertOk()
            ->assertSee($ordered[6])
            ->assertSee($ordered[11])
            ->assertDontSee($ordered[0]);
    }

    public function test_kegiatan_pagination_preserves_search_query(): void
    {
        $this->seed(KegiatanSeeder::class);

        $this->get('/kegiatan?q=e')
            ->assertOk()
            ->assertSee('q=e');
    }

    public function test_kegiatan_detail_page_displays(): void
    {
        $kegiatan = Kegiatan::factory()->create();

        $this->get('/kegiatan/'.$kegiatan->slug)
            ->assertOk()
            ->assertSee($kegiatan->judul)
            ->assertSee('Kembali ke Kegiatan');
    }

    public function test_kegiatan_seeder_creates_at_least_ten_records_with_images(): void
    {
        $this->seed(KegiatanSeeder::class);

        $this->assertGreaterThanOrEqual(10, Kegiatan::count());

        foreach (Kegiatan::all() as $kegiatan) {
            $this->assertNotEmpty($kegiatan->gambar);
            $this->assertFileExists(public_path($kegiatan->gambar));
        }
    }
}
