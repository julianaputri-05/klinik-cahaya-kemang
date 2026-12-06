@extends('layouts.app')

@section('title', 'Klinik Cahaya Kemang - Beranda')

@section('content')
    {{-- HERO --}}
    <section class="hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="hero-title">Klinik Cahaya Kemang</h1>
                    <p class="hero-tagline">"{{ config('clinic.tagline') }}"</p>
                    <p class="hero-text">
                        Klinik Cahaya Kemang adalah fasilitas pelayanan kesehatan tingkat pertama (FKTP)
                        yang berlokasi di Kemang, Kabupaten Bogor. Kami melayani masyarakat umum dan
                        peserta BPJS Kesehatan dengan layanan kesehatan yang ramah, nyaman, dan
                        terpercaya.
                    </p>
                    <div class="d-flex flex-wrap gap-3 hero-buttons">
                        <a href="{{ route('pelayanan') }}" class="btn btn-ck-primary">Lihat Pelayanan</a>
                        <a href="{{ route('kegiatan.index') }}" class="btn btn-ck-outline">Lihat Kegiatan</a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <img src="@img('images/klinik/klinik-1.jpg')" alt="Foto Klinik Cahaya Kemang"
                        class="hero-image">
                </div>
            </div>
        </div>
    </section>

    {{-- HIGHLIGHT LAYANAN --}}
    <section class="section">
        <div class="container">
            <div class="text-center">
                <h2 class="section-title section-title-center">Layanan Utama</h2>
                <p class="section-subtitle">Pelayanan kesehatan yang tersedia di Klinik Cahaya Kemang</p>
            </div>

            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="card-ck">
                        <div class="card-body">
                            <div class="card-icon">
                                <i class="bi bi-person-vcard-fill"></i>
                            </div>
                            <h5 class="card-title">Poli Umum</h5>
                            <p class="card-text mb-0">
                                Pelayanan konsultasi dan pemeriksaan kesehatan umum bagi masyarakat
                                oleh dokter umum klinik.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="card-ck">
                        <div class="card-body">
                            <div class="card-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" fill="currentColor"
                                    viewBox="0 0 16 16">
                                    <path
                                        d="M8 2c1.5 0 2.4.6 3.2 1.8C12 2.6 13 2 14.5 2 16 2 17 3.2 17 4.8c0 2.4-1.2 4.3-2.1 6.3-.5 1.2-.8 2.5-1.8 3.4-.8.7-1.7.5-2.2-.5-.3-.6-.6-1.2-1-1.2s-.7.6-1 1.2c-.5 1-1.4 1.2-2.2.5-1-.9-1.3-2.2-1.8-3.4C2.2 9.1 1 7.2 1 4.8 1 3.2 2 2 3.5 2 5 2 6 2.6 6.8 3.8 7.6 2.6 8.5 2 8 2zm-.3 2.9c-.5-.6-1.2-1-1.9-1-1 0-1.7.8-1.7 1.9 0 .8.3 1.7.7 2.6.4.9.7 1.8 1.1 2.6.2.4.4.7.7.8.2.1.4 0 .6-.4.2-.5.4-1 .6-1.4.1-.3.2-.5.4-.5s.3.2.4.5c.2.4.4.9.6 1.4.2.4.4.5.6.4.3-.1.5-.4.7-.8.4-.8.7-1.7 1.1-2.6.4-.9.7-1.8.7-2.6 0-1.1-.7-1.9-1.7-1.9-.7 0-1.4.4-1.9 1-.2.2-.4.4-.7.4s-.5-.2-.7-.4z" />
                                </svg>
                            </div>
                            <h5 class="card-title">Poli Gigi</h5>
                            <p class="card-text mb-0">
                                Pelayanan pemeriksaan dan konsultasi kesehatan gigi bagi masyarakat
                                umum dan peserta BPJS.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="card-ck">
                        <div class="card-body">
                            <div class="card-icon">
                                <i class="bi bi-gender-female"></i>
                            </div>
                            <h5 class="card-title">Bidan</h5>
                            <p class="card-text mb-0">
                                Pelayanan kesehatan bagi ibu dan keluarga yang ditangani oleh bidan
                                Klinik Cahaya Kemang.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="card-ck">
                        <div class="card-body">
                            <div class="card-icon">
                                <i class="bi bi-clipboard2-pulse-fill"></i>
                            </div>
                            <h5 class="card-title">Pelayanan Laboratorium</h5>
                            <p class="card-text mb-0">
                                pelayanan laboratorium sebagai fasilitas penunjang medis untuk mendukung diagnosis dan pengobatan pasien.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- TENTANG SINGKAT --}}
    <section class="section section-light">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-6">
                    <img src="@img('images/klinik/klinik-2.jpg')" alt="Suasana Klinik Cahaya Kemang"
                        class="gallery-img">
                </div>
                <div class="col-lg-6">
                    <h2 class="section-title">Tentang Klinik Cahaya Kemang</h2>
                    <p class="text-secondary">
                        Klinik Cahaya Kemang (Klinik KCK) adalah fasilitas pelayanan kesehatan tingkat
                        pertama (FKTP) yang berlokasi di Jl. Raya Kemang Parung Bogor No.08, Pondok Udik,
                        Kecamatan Kemang, Kabupaten Bogor, Jawa Barat.
                    </p>
                    <p class="text-secondary">
                        Klinik melayani masyarakat umum dan peserta BPJS Kesehatan dengan jam pelayanan
                        Senin - Sabtu pukul 08.00 - 21.00. Klinik hadir sebagai jembatan bagi masyarakat
                        untuk mendapatkan layanan kesehatan yang mudah dijangkau.
                    </p>
                    <div class="alert alert-hours d-flex align-items-center gap-2 mb-4">
                        <i class="bi bi-clock-fill"></i>
                        <span><strong>Jam Pelayanan:</strong> {{ config('clinic.hours') }}</span>
                    </div>
                    <a href="{{ route('tentang') }}" class="btn btn-ck-primary">Selengkapnya</a>
                </div>
            </div>
        </div>
    </section>

    {{-- STATISTIK --}}
    <section class="section">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="bi bi-clock-fill"></i>
                        </div>
                        <p class="stat-label">Jam Pelayanan</p>
                        <p class="stat-value mb-0">Senin - Sabtu<br>08.00 - 21.00</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="bi bi-heart-pulse-fill"></i>
                        </div>
                        <p class="stat-label">Pelayanan</p>
                        <p class="stat-value mb-0">Kesehatan Masyarakat</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="bi bi-people-fill"></i>
                        </div>
                        <p class="stat-label">Pasien</p>
                        <p class="stat-value mb-0">BPJS & Umum</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="bi bi-geo-alt-fill"></i>
                        </div>
                        <p class="stat-label">Lokasi</p>
                        <p class="stat-value mb-0">Kemang, Kabupaten Bogor</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- KEGIATAN TERBARU --}}
    <section class="section section-light">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
                <div>
                    <h2 class="section-title">Kegiatan Terbaru</h2>
                    <p class="section-subtitle mb-0">Informasi kegiatan terbaru Klinik Cahaya Kemang</p>
                </div>
                <a href="{{ route('kegiatan.index') }}" class="link-orange">
                    Lihat Semua Kegiatan <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            <div class="row g-4">
                @forelse ($kegiatanTerbaru as $kegiatan)
                    <div class="col-lg-4 col-md-6">
                        <div class="card-ck">
                            <img src="@img($kegiatan->gambar)" class="card-img-ck"
                                alt="{{ $kegiatan->judul }}">
                            <div class="card-body d-flex flex-column">
                                <div class="mb-2">
                                    <span class="badge-ck">{{ $kegiatan->kategori }}</span>
                                </div>
                                <h5 class="card-title">{{ $kegiatan->judul }}</h5>
                                <p class="mb-2 small text-muted">
                                    <i class="bi bi-calendar-event-fill me-1"></i>
                                    {{ $kegiatan->tanggal->format('d/m/Y') }}
                                </p>
                                <p class="card-text">{{ \Illuminate\Support\Str::limit($kegiatan->deskripsi, 90) }}</p>
                                <a href="{{ route('kegiatan.show', $kegiatan) }}"
                                    class="btn btn-ck-primary mt-auto align-self-start">Lihat Detail</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="empty-state">
                            <i class="bi bi-calendar-x"></i>
                            <p class="mt-2 mb-0">Belum ada kegiatan.</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="cta-section">
        <div class="container">
            <h2>Butuh Informasi Pelayanan?</h2>
            <p>
                Hubungi Klinik Cahaya Kemang untuk mendapatkan informasi lebih lanjut mengenai
                pelayanan yang tersedia.
            </p>
            <a href="{{ config('clinic.whatsapp_link') }}" target="_blank" rel="noopener noreferrer"
                class="btn btn-ck-primary">
                <i class="bi bi-whatsapp me-2"></i>Hubungi via WhatsApp
            </a>
        </div>
    </section>
@endsection
