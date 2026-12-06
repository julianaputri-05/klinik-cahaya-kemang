@extends('layouts.app')

@section('title', $kegiatan->judul . ' - Klinik Cahaya Kemang')

@section('content')
    {{-- HEADER HALAMAN --}}
    <section class="page-header">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb breadcrumb-ck mb-3">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('kegiatan.index') }}">Kegiatan</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $kegiatan->judul }}</li>
                </ol>
            </nav>
            <h1>Detail Kegiatan</h1>
        </div>
    </section>

    {{-- DETAIL KEGIATAN --}}
    <section class="section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-9">
                    <div class="card-ck">
                        <img src="@img($kegiatan->gambar)" class="w-100"
                            style="max-height: 420px; object-fit: cover;" alt="{{ $kegiatan->judul }}">

                        <div class="card-body p-4 p-lg-5">
                            <div class="mb-3">
                                <span class="badge-ck">{{ $kegiatan->kategori }}</span>
                            </div>

                            <h1 class="section-title" style="font-size: 1.8rem;">{{ $kegiatan->judul }}</h1>

                            <div class="my-3">
                                <span class="meta-item">
                                    <i class="bi bi-calendar-event-fill"></i>
                                    {{ $kegiatan->tanggal->format('d/m/Y') }}
                                </span>
                                <span class="meta-item">
                                    <i class="bi bi-geo-alt-fill"></i>
                                    {{ $kegiatan->lokasi }}
                                </span>
                            </div>

                            <hr>

                            <p class="detail-deskripsi mb-4">{!! nl2br(e($kegiatan->deskripsi)) !!}</p>

                            <div class="d-flex flex-wrap gap-3">
                                <a href="{{ route('kegiatan.index') }}" class="btn btn-ck-primary">
                                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Kegiatan
                                </a>
                                <a href="{{ config('clinic.whatsapp_link') }}" target="_blank" rel="noopener noreferrer"
                                    class="btn btn-outline-secondary rounded-pill px-4">
                                    <i class="bi bi-whatsapp me-1"></i> Informasi via WhatsApp
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
