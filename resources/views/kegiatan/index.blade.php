@extends('layouts.app')

@section('title', 'Kegiatan - Klinik Cahaya Kemang')

@section('content')
    {{-- HEADER HALAMAN --}}
    <section class="page-header">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb breadcrumb-ck mb-3">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Kegiatan</li>
                </ol>
            </nav>
            <h1>Kegiatan</h1>
            <p>Informasi kegiatan Klinik Cahaya Kemang untuk masyarakat.</p>
        </div>
    </section>

    {{-- DAFTAR KEGIATAN --}}
    <section class="section">
        <div class="container">
            {{-- PENCARIAN --}}
            <form action="{{ route('kegiatan.index') }}" method="GET" class="search-form">
                <div class="input-group">
                    <input type="search" name="q" class="form-control form-control-ck"
                        placeholder="Cari kegiatan..." value="{{ request('q') }}" aria-label="Cari kegiatan">
                    <button class="btn btn-search" type="submit">
                        <i class="bi bi-search me-1"></i> Cari
                    </button>
                </div>
            </form>

            <div class="row g-4">
                @forelse ($kegiatans as $kegiatan)
                    <div class="col-lg-4 col-md-6">
                        <div class="card-ck">
                            <img src="@img($kegiatan->gambar)" class="card-img-ck"
                                alt="{{ $kegiatan->judul }}">
                            <div class="card-body d-flex flex-column">
                                <div class="mb-2">
                                    <span class="badge-ck">{{ $kegiatan->kategori }}</span>
                                </div>
                                <h5 class="card-title">{{ $kegiatan->judul }}</h5>

                                <div class="mb-2 small text-muted">
                                    <div>
                                        <i class="bi bi-calendar-event-fill me-1"></i>
                                        {{ $kegiatan->tanggal->format('d/m/Y') }}
                                    </div>
                                    <div>
                                        <i class="bi bi-geo-alt-fill me-1"></i>
                                        {{ $kegiatan->lokasi }}
                                    </div>
                                </div>

                                <p class="card-text">{{ \Illuminate\Support\Str::limit($kegiatan->deskripsi, 100) }}</p>

                                <a href="{{ route('kegiatan.show', $kegiatan) }}"
                                    class="btn btn-ck-primary mt-auto align-self-start">Lihat Detail</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="empty-state">
                            <i class="bi bi-search"></i>
                            <p class="mt-2 mb-1"><strong>Kegiatan tidak ditemukan.</strong></p>
                            <p class="mb-0">Coba gunakan kata kunci lain atau
                                <a href="{{ route('kegiatan.index') }}" class="link-orange">lihat semua kegiatan</a>.
                            </p>
                        </div>
                    </div>
                @endforelse
            </div>

            @if ($kegiatans->hasPages())
                <div class="kegiatan-pagination mt-5">
                    {{ $kegiatans->onEachSide(1)->links() }}
                </div>
            @endif
        </div>
    </section>
@endsection
