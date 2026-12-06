@extends('admin.template')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard')

@section('content')
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 h-100">
                <div class="card-body d-flex justify-content-between align-items-center p-4">
                    <div>
                        <p class="text-muted small mb-1">Total Kegiatan</p>
                        <h3 class="fw-bold mb-0" style="color: var(--ck-navy);">{{ $totalKegiatan }}</h3>
                    </div>
                    <div class="rounded-3 d-flex align-items-center justify-content-center"
                        style="width: 48px; height: 48px; background-color: rgba(18, 55, 99, 0.1); color: var(--ck-navy);">
                        <i class="bi bi-calendar-event fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 h-100">
                <div class="card-body d-flex justify-content-between align-items-center p-4">
                    <div>
                        <p class="text-muted small mb-1">Kegiatan Bulan Ini</p>
                        <h3 class="fw-bold mb-0" style="color: var(--ck-orange);">{{ $kegiatanBulanIni }}</h3>
                    </div>
                    <div class="rounded-3 d-flex align-items-center justify-content-center"
                        style="width: 48px; height: 48px; background-color: var(--ck-orange-soft); color: var(--ck-orange);">
                        <i class="bi bi-calendar-check fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 h-100">
                <div class="card-body d-flex justify-content-between align-items-center p-4">
                    <div>
                        <p class="text-muted small mb-1">Total Users</p>
                        <h3 class="fw-bold mb-0" style="color: var(--ck-navy);">{{ $totalUsers }}</h3>
                    </div>
                    <div class="rounded-3 d-flex align-items-center justify-content-center"
                        style="width: 48px; height: 48px; background-color: rgba(18, 55, 99, 0.1); color: var(--ck-navy);">
                        <i class="bi bi-people fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
            <h6 class="mb-0 fw-bold" style="color: var(--ck-navy);">Kegiatan Terbaru</h6>
            <a href="{{ route('admin.kegiatan.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                Lihat Semua
            </a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Judul</th>
                            <th>Kategori</th>
                            <th>Tanggal</th>
                            <th class="pe-4">Lokasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($kegiatanTerbaru as $item)
                            <tr>
                                <td class="ps-4 fw-medium">{{ $item->judul }}</td>
                                <td><span class="badge bg-light text-dark border">{{ $item->kategori }}</span></td>
                                <td>{{ $item->tanggal->format('d M Y') }}</td>
                                <td class="pe-4">{{ $item->lokasi }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">Belum ada data kegiatan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
