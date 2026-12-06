@extends('admin.template')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
            <h5 class="mb-0 fw-bold" style="color: var(--ck-navy);">Daftar Kegiatan</h5>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.kegiatan.pdf') }}" target="_blank" class="btn btn-danger btn-sm rounded-pill px-3">
                    <i class="bi bi-file-earmark-pdf me-1"></i> Export PDF
                </a>
                <a href="{{ route('admin.kegiatan.create') }}" class="btn btn-primary btn-sm">
                    + Tambah Kegiatan
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table id="kegiatanTable" class="table table-bordered table-striped align-middle w-100">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Gambar</th>
                            <th>Judul</th>
                            <th>Tanggal</th>
                            <th>Kategori</th>
                            <th>Lokasi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($kegiatans as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    @if ($item->gambar)
                                        <img src="@img($item->gambar)" alt="{{ $item->judul }}" width="70">
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>{{ $item->judul }}</td>
                                <td>{{ $item->tanggal->format('d M Y') }}</td>
                                <td>{{ $item->kategori }}</td>
                                <td>{{ $item->lokasi }}</td>
                                <td>
                                    <a href="{{ route('admin.kegiatan.edit', $item->id) }}"
                                        class="btn btn-sm btn-warning">Edit</a>

                                    <form action="{{ route('admin.kegiatan.destroy', $item->id) }}" method="POST"
                                        class="d-inline" onsubmit="return confirm('Yakin ingin menghapus kegiatan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            $('#kegiatanTable').DataTable({
                responsive: true
            });
        });
    </script>
@endpush
