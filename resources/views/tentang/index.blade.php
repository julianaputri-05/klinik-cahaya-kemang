@extends('layouts.app')

@section('title', 'Tentang Kami - Klinik Cahaya Kemang')

@section('content')
    {{-- HEADER HALAMAN --}}
    <section class="page-header">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb breadcrumb-ck mb-3">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Tentang Kami</li>
                </ol>
            </nav>
            <h1>Tentang Kami</h1>
            <p>Kenali lebih dekat Klinik Cahaya Kemang, fasilitas pelayanan kesehatan untuk masyarakat.</p>
        </div>
    </section>

    {{-- PROFIL KLINIK --}}
    <section class="section">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-6">
                    <h2 class="section-title">Profil Klinik Cahaya Kemang</h2>
                    <p class="text-secondary">
                        Klinik Cahaya Kemang (Klinik KCK) merupakan fasilitas pelayanan kesehatan
                        tingkat pertama (FKTP) yang berlokasi di Jl. Raya Kemang Parung Bogor No.08,
                        Pondok Udik, Kecamatan Kemang, Kabupaten Bogor, Jawa Barat.
                    </p>
                    <p class="text-secondary">
                        Sebagai FKTP, Klinik Cahaya Kemang menjadi pintu pertama pelayanan kesehatan
                        bagi masyarakat. Klinik melayani pasien dengan sistem rujukan berjenjang sesuai
                        prosedur yang berlaku, serta melayani masyarakat umum dan peserta BPJS
                        Kesehatan.
                    </p>
                    <p class="text-secondary">
                        Klinik beroperasi pada jam pelayanan Senin - Sabtu pukul 08.00 - 21.00 dengan
                        komitmen memberikan pelayanan kesehatan yang mudah dijangkau bagi warga
                        sekitar Kemang dan sekitarnya.
                    </p>
                </div>
                <div class="col-lg-6">
                    <div class="row g-3">
                        <div class="col-6">
                            <img src="@img('images/klinik/klinik-1.jpg')" alt="Foto Klinik Cahaya Kemang 1"
                                class="gallery-img" style="height: 170px;">
                        </div>
                        <div class="col-6">
                            <img src="@img('images/klinik/klinik-2.jpg')" alt="Foto Klinik Cahaya Kemang 2"
                                class="gallery-img" style="height: 170px;">
                        </div>
                        <div class="col-6">
                            <img src="@img('images/klinik/klinik-3.jpg')" alt="Foto Klinik Cahaya Kemang 3"
                                class="gallery-img" style="height: 170px;">
                        </div>
                        <div class="col-6">
                            <img src="@img('images/klinik/klinik-4.jpg')" alt="Foto Klinik Cahaya Kemang 4"
                                class="gallery-img" style="height: 170px;">
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
    </section>

    {{-- LOKASI DAN JAM PELAYANAN --}}
    <section class="section section-light">
        <div class="container">
            <div class="text-center">
                <h2 class="section-title section-title-center">Lokasi dan Jam Pelayanan</h2>
                <p class="section-subtitle">Kunjungi Klinik Cahaya Kemang pada jam pelayanan kami</p>
            </div>

            <div class="row g-4 justify-content-center">
                <div class="col-lg-5 col-md-6">
                    <div class="card-ck h-100">
                        <div class="card-body text-center">
                            <div class="card-icon mx-auto">
                                <i class="bi bi-geo-alt-fill"></i>
                            </div>
                            <h5 class="card-title">Alamat Klinik</h5>
                            <p class="card-text mb-0">{{ config('clinic.address') }}</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5 col-md-6">
                    <div class="card-ck h-100">
                        <div class="card-body text-center">
                            <div class="card-icon mx-auto">
                                <i class="bi bi-clock-fill"></i>
                            </div>
                            <h5 class="card-title">Jam Pelayanan</h5>
                            <p class="card-text mb-1">Senin - Sabtu</p>
                            <p class="card-text mb-0"><strong>08.00 - 21.00</strong></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- STATUS PELAYANAN --}}
    <section class="section">
        <div class="container">
            <div class="text-center">
                <h2 class="section-title section-title-center">Status Pelayanan</h2>
                <p class="section-subtitle">Klinik Cahaya Kemang melayani kategori pasien berikut</p>
            </div>

            <div class="row g-4 justify-content-center">
                <div class="col-lg-4 col-md-4">
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <h5>FKTP</h5>
                        <p>Fasilitas Pelayanan Kesehatan Tingkat Pertama</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-4">
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="bi bi-card-checklist"></i>
                        </div>
                        <h5>BPJS</h5>
                        <p>Melayani peserta BPJS Kesehatan</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-4">
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="bi bi-people-fill"></i>
                        </div>
                        <h5>Pasien Umum</h5>
                        <p>Melayani masyarakat umum</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- NILAI DAN KOMITMEN PELAYANAN --}}
    <section class="section section-light">
        <div class="container">
            <div class="text-center">
                <h2 class="section-title section-title-center">Nilai dan Komitmen Pelayanan</h2>
                <p class="section-subtitle">Prinsip yang kami pegang dalam melayani masyarakat</p>
            </div>

            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="bi bi-award-fill"></i>
                        </div>
                        <h5>Profesional</h5>
                        <p>Pelayanan dilakukan oleh tenaga kesehatan yang kompeten.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="bi bi-emoji-smile-fill"></i>
                        </div>
                        <h5>Ramah</h5>
                        <p>Melayani setiap pasien dengan sikap ramah dan menyenangkan.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="bi bi-house-heart-fill"></i>
                        </div>
                        <h5>Nyaman</h5>
                        <p>Menciptakan suasana klinik yang nyaman bagi seluruh pasien.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="bi bi-star-fill"></i>
                        </div>
                        <h5>Berkualitas</h5>
                        <p>Berupaya memberikan pelayanan kesehatan yang berkualitas.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="bi bi-heart-fill"></i>
                        </div>
                        <h5>Peduli</h5>
                        <p>Peduli terhadap kebutuhan kesehatan masyarakat sekitar.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="bi bi-hand-thumbs-up-fill"></i>
                        </div>
                        <h5>Mengutamakan Pelayanan</h5>
                        <p>Mengutamakan pelayanan kesehatan yang mudah dijangkau.</p>
                    </div>
                </div>
            </div>

            <div class="alert alert-hours mt-4 d-flex align-items-start gap-2">
                <i class="bi bi-info-circle-fill mt-1"></i>
                <span>
                    Nilai dan komitmen di atas merupakan gambaran umum sikap pelayanan klinik,
                    bukan visi-misi resmi. Informasi profil dapat diperbarui sesuai informasi resmi
                    Klinik Cahaya Kemang.
                </span>
            </div>
        </div>
    </section>
@endsection
