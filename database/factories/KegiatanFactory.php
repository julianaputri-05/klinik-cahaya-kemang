<?php

namespace Database\Factories;

use App\Models\Kegiatan;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Kegiatan>
 */
class KegiatanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $judul = 'Kegiatan '.$this->faker->unique()->words(3, true);

        return [
            'judul' => $judul,
            'slug' => Str::slug($judul),
            'tanggal' => $this->faker->date(),
            'kategori' => $this->faker->randomElement(['Pemeriksaan', 'Edukasi', 'Sosial', 'Olahraga']),
            'deskripsi' => $this->faker->paragraph(),
            'lokasi' => 'Klinik Cahaya Kemang',
            'gambar' => 'images/kegiatan/kegiatan-1.jpg',
        ];
    }
}
