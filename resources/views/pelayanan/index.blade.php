@extends('layouts.app')

@section('title', 'Pelayanan - Klinik Cahaya Kemang')

@section('content')
    {{-- HEADER HALAMAN --}}
    <section class="page-header">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb breadcrumb-ck mb-3">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Pelayanan</li>
                </ol>
            </nav>
            <h1>Pelayanan</h1>
            <p>Pelayanan kesehatan Klinik Cahaya Kemang untuk masyarakat umum dan peserta BPJS Kesehatan.</p>
        </div>
    </section>

    {{-- DAFTAR PELAYANAN --}}
    <section class="section">
        <div class="container">
            <div class="text-center">
                <h2 class="section-title section-title-center">Layanan Kami</h2>
                <p class="section-subtitle">Pelayanan yang tersedia di Klinik Cahaya Kemang</p>
            </div>

            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="card-ck">
                        <img src="@img('images/pelayanan/pelayanan-1.jpg')" class="card-img-ck"
                            alt="Dokter Umum">
                        <div class="card-body">
                            <div class="card-icon">
                                <i class="bi bi-person-vcard-fill"></i>
                            </div>
                            <h5 class="card-title">Poli Umum</h5>
                            <p class="card-text mb-0">
                                Konsultasi dan pemeriksaan kesehatan umum bagi masyarakat oleh dokter
                                umum Klinik Cahaya Kemang.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card-ck">
                        <img src="@img('images/pelayanan/pelayanan-2.jpg')" class="card-img-ck"
                            alt="Dokter Gigi">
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
                                Pemeriksaan dan konsultasi kesehatan gigi bagi masyarakat umum dan
                                peserta BPJS Kesehatan.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card-ck">
                        <img src="@img('images/pelayanan/pelayanan-3.jpg')" class="card-img-ck" alt="Bidan">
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

                <div class="col-lg-4 col-md-6">
                    <div class="card-ck">
                        <img src="@img('images/pelayanan/pelayanan-4.jpg')" class="card-img-ck"
                            alt="Pemeriksaan Kesehatan">
                        <div class="card-body">
                            <div class="card-icon">
                                <i class="bi bi-clipboard2-pulse-fill"></i>
                            </div>
                            <h5 class="card-title">Pelayanan Laboratorium</h5>
                            <p class="card-text mb-0">
                                    Pelayanan laboratorium sebagai fasilitas penunjang medis untuk mendukung diagnosis dan pengobatan pasien.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card-ck">
                        <img src="@img('images/pelayanan/pelayanan-5.jpg')" class="card-img-ck"
                            alt="BPJS dan Umum">
                        <div class="card-body">
                            <div class="card-icon">
                                <i class="bi bi-card-checklist"></i>
                            </div>
                            <h5 class="card-title">BPJS & Umum</h5>
                            <p class="card-text mb-0">
                                Pelayanan untuk peserta BPJS Kesehatan maupun pasien umum sesuai
                                ketentuan yang berlaku.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card-ck">
                        <div class="card-body h-100 d-flex flex-column">
                            <div class="card-icon">
                                <i class="bi bi-clock-fill"></i>
                            </div>
                            <h5 class="card-title">Jam Pelayanan</h5>
                            <p class="card-text">
                                Senin - Sabtu<br>
                                08.00 - 21.00
                            </p>
                            <a href="{{ config('clinic.whatsapp_link') }}" target="_blank" rel="noopener noreferrer"
                                class="btn btn-ck-primary mt-auto align-self-start">
                                <i class="bi bi-whatsapp me-1"></i> Tanya Layanan
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- TENAGA KESEHATAN --}}
    <section class="section section-light">
        <div class="container">
            <div class="text-center">
                <h2 class="section-title section-title-center">Tenaga Kesehatan</h2>
                <p class="section-subtitle">Kategori tenaga kesehatan yang bertugas di klinik</p>
            </div>

            <div class="row g-4 justify-content-center">
                <div class="col-lg-3 col-md-6">
                    <div class="card-ck text-center">
                        <img src="@img('images/dokter/dokter-1.jpg')" class="card-img-ck"
                            alt="Dokter Klinik Cahaya Kemang">
                        <div class="card-body">
                            <h5 class="card-title">Dokter</h5>
                            <p class="card-text mb-0">Dokter Klinik Cahaya Kemang</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="card-ck text-center">
                        <img src="@img('images/dokter/dokter-2.jpg')" class="card-img-ck"
                            alt="Dokter Gigi Klinik Cahaya Kemang">
                        <div class="card-body">
                            <h5 class="card-title">Dokter Gigi</h5>
                            <p class="card-text mb-0">Dokter Gigi Klinik Cahaya Kemang</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="card-ck text-center">
                        <img src="@img('images/dokter/dokter-3.jpg')" class="card-img-ck"
                            alt="Bidan Klinik Cahaya Kemang">
                        <div class="card-body">
                            <h5 class="card-title">Bidan</h5>
                            <p class="card-text mb-0">Bidan Klinik Cahaya Kemang</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="card-ck text-center">
                        <img src="@img('images/dokter/dokter-4.jpg')" class="card-img-ck"
                            alt="Tim Perawat Klinik Cahaya Kemang">
                        <div class="card-body">
                            <h5 class="card-title">Perawat</h5>
                            <p class="card-text mb-0">Tim Perawat Klinik Cahaya Kemang</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="alert alert-hours mt-4 d-flex align-items-start gap-2">
                <i class="bi bi-info-circle-fill mt-1"></i>
                <span>
                    Informasi tenaga kesehatan dapat diperbarui sesuai data resmi Klinik Cahaya Kemang.
                    Nama tenaga kesehatan tidak ditampilkan karena belum tersedia dari sumber resmi.
                </span>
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
