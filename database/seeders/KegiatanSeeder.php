<?php

namespace Database\Seeders;

use App\Models\Kegiatan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class KegiatanSeeder extends Seeder
{
    /**
     * Seed data kegiatan Klinik Cahaya Kemang.
     *
     * Catatan: data di bawah adalah data contoh untuk keperluan tugas.
     * Sesuaikan tanggal dan detail dengan jadwal resmi klinik.
     */
    public function run(): void
    {
        $kegiatans = [
            [
                'judul' => 'Pemeriksaan Gula Darah Rutin',
                'tanggal' => '2026-10-15',
                'kategori' => 'Pemeriksaan',
                'deskripsi' => 'Layanan pemeriksaan gula darah bagi masyarakat umum dan peserta BPJS sebagai bagian dari deteksi dini diabetes. Pemeriksaan dilakukan oleh tenaga kesehatan Klinik Cahaya Kemang dan dilanjutkan dengan konsultasi hasil pemeriksaan.',
                'lokasi' => 'Klinik Cahaya Kemang',
            ],
            [
                'judul' => 'Sosialisasi Deteksi Dini Kanker Serviks (IVA Test)',
                'tanggal' => '2026-10-08',
                'kategori' => 'Edukasi',
                'deskripsi' => 'Kegiatan edukasi dan sosialisasi pentingnya deteksi dini kanker serviks melalui pemeriksaan IVA bagi wanita. Kegiatan ini bertujuan meningkatkan kesadaran masyarakat tentang pentingnya pencegahan dan deteksi sejak dini.',
                'lokasi' => 'Klinik Cahaya Kemang',
            ],
            [
                'judul' => 'Donor Darah Bersama PMI',
                'tanggal' => '2026-09-27',
                'kategori' => 'Sosial',
                'deskripsi' => 'Kegiatan donor darah bekerja sama dengan Palang Merah Indonesia untuk membantu memenuhi kebutuhan darah di Kabupaten Bogor. Masyarakat dapat berpartisipasi secara sukarela dengan didampingi tenaga kesehatan.',
                'lokasi' => 'Klinik Cahaya Kemang',
            ],
            [
                'judul' => 'Webinar Kesehatan Masyarakat',
                'tanggal' => '2026-09-20',
                'kategori' => 'Edukasi',
                'deskripsi' => 'Webinar kesehatan bertema gaya hidup sehat untuk masyarakat umum. Materi membahas pola makan, aktivitas fisik, dan kebiasaan sehat yang dapat diterapkan sehari-hari bersama keluarga.',
                'lokasi' => 'Daring (Online)',
            ],
            [
                'judul' => 'Pemeriksaan Gigi Anak',
                'tanggal' => '2026-09-13',
                'kategori' => 'Pemeriksaan',
                'deskripsi' => 'Pemeriksaan kesehatan gigi bagi anak-anak sebagai upaya pencegahan kerusakan gigi sejak dini. Orang tua dapat berkonsultasi mengenai perawatan gigi anak kepada dokter gigi klinik.',
                'lokasi' => 'Klinik Cahaya Kemang',
            ],
            [
                'judul' => 'Senam Jantung Sehat',
                'tanggal' => '2026-09-06',
                'kategori' => 'Olahraga',
                'deskripsi' => 'Kegiatan senam bersama untuk menjaga kebugaran jantung dan kebugaran tubuh masyarakat. Kegiatan terbuka untuk umum dan dipandu oleh instruktur kebugaran.',
                'lokasi' => 'Halaman Klinik Cahaya Kemang',
            ],
            [
                'judul' => 'Kegiatan Prolanis (Program Pengelolaan Penyakit Kronis)',
                'tanggal' => '2026-08-30',
                'kategori' => 'Program BPJS',
                'deskripsi' => 'Kegiatan rutin Program Pengelolaan Penyakit Kronis (Prolanis) bagi peserta BPJS Kesehatan, meliputi pemeriksaan kesehatan berkala dan edukasi pengelolaan penyakit kronis.',
                'lokasi' => 'Klinik Cahaya Kemang',
            ],
            [
                'judul' => 'Edukasi Hidup Sehat di Masyarakat',
                'tanggal' => '2026-08-23',
                'kategori' => 'Edukasi',
                'deskripsi' => 'Penyuluhan dan edukasi kesehatan bagi warga sekitar klinik tentang pola hidup sehat, kebersihan lingkungan, dan pentingnya pemeriksaan kesehatan secara berkala.',
                'lokasi' => 'Wilayah Kemang, Kabupaten Bogor',
            ],
            [
                'judul' => 'Rekredensialing BPJS Kesehatan',
                'tanggal' => '2026-08-16',
                'kategori' => 'Program BPJS',
                'deskripsi' => 'Klinik Cahaya Kemang melaksanakan rekredensialing sebagai fasilitas kesehatan tingkat pertama mitra BPJS Kesehatan. Rekredensialing merupakan evaluasi ulang secara berkala terhadap kerja sama yang telah berjalan, mencakup penilaian kesesuaian persyaratan administrasi, kelayakan sarana dan prasarana, ketersediaan serta kompetensi sumber daya manusia, dan mutu serta kesiapan pelayanan kesehatan sesuai ketentuan yang berlaku. Kegiatan ini menjadi bagian dari komitmen klinik dalam menjaga kualitas pelayanan bagi peserta JKN dan masyarakat umum.',
                'lokasi' => 'Klinik Cahaya Kemang',
                'gambar' => 'images/kegiatan/kegiatan-9 (2).jpg',
            ],
            [
                'judul' => 'Sosialisasi Program Kesehatan Ibu dan Anak',
                'tanggal' => '2026-08-09',
                'kategori' => 'Edukasi',
                'deskripsi' => 'Sosialisasi program kesehatan ibu dan anak bagi ibu-ibu di wilayah Kemang, mencakup pentingnya pemeriksaan kehamalan, imunisasi, dan tumbuh kembang anak.',
                'lokasi' => 'Klinik Cahaya Kemang',
            ],
            [
                'judul' => 'Kegiatan HUT Klinik Cahaya Kemang',
                'tanggal' => '2026-07-26',
                'kategori' => 'Peringatan',
                'deskripsi' => 'Peringatan Hari Ulang Tahun Klinik Cahaya Kemang bersama masyarakat dan mitra klinik. Kegiatan diisi dengan pemeriksaan kesehatan, donor darah, dan kegiatan sosial lainnya.',
                'lokasi' => 'Klinik Cahaya Kemang',
            ],
            [
                'judul' => 'Akreditasi Klinik Cahaya Kemang dengan Hasil Paripurna',
                'tanggal' => '2023-10-31',
                'kategori' => 'Akreditasi',
                'deskripsi' => 'Klinik Cahaya Kemang melaksanakan survei akreditasi sebagai bagian dari upaya menjaga dan meningkatkan mutu pelayanan kesehatan, keselamatan pasien, pemenuhan standar pelayanan, serta tata kelola klinik. Survei dilaksanakan oleh Lembaga Penyelenggara Akreditasi LAFKI dengan metode kombinasi daring dan tatap muka, sejalan dengan amanah Peraturan Menteri Kesehatan RI Nomor 34 Tahun 2022 tentang Akreditasi Pusat Kesehatan Masyarakat, Klinik, Laboratorium Kesehatan, Unit Transfusi Darah, Tempat Praktik Mandiri Dokter, dan Tempat Praktik Mandiri Dokter Gigi. Sesi tatap muka survei berlangsung pada 31 Oktober 2023. Berdasarkan sumber publik yang dapat diverifikasi, Klinik Cahaya Kemang memperoleh status akreditasi Paripurna pada tahun 2023.',
                'lokasi' => 'Klinik Cahaya Kemang',
            ],
        ];

        foreach ($kegiatans as $index => $kegiatan) {
            $kegiatan['slug'] = Str::slug($kegiatan['judul']);
            $kegiatan['gambar'] = $kegiatan['gambar'] ?? 'images/kegiatan/kegiatan-'.($index + 1).'.jpg';

            Kegiatan::create($kegiatan);
        }
    }
}
