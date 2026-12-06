@extends('admin.template')

@section('title', 'Edit Kegiatan')
@section('page-title', 'Edit Kegiatan')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
            <h5 class="mb-0 fw-bold" style="color: var(--ck-navy);">Edit Kegiatan</h5>
            <a href="{{ route('admin.kegiatan.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>

        <div class="card-body p-4">
            @if ($errors->any())
                <div class="alert alert-danger rounded-4 border-0 shadow-sm mb-4">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.kegiatan.update', $kegiatan->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-12">
                        <label for="judul" class="form-label fw-semibold">Judul Kegiatan</label>
                        <input type="text" name="judul" id="judul" class="form-control"
                            value="{{ old('judul', $kegiatan->judul) }}" required>
                    </div>

                    <div class="col-md-6">
                        <label for="tanggal" class="form-label fw-semibold">Tanggal</label>
                        <input type="date" name="tanggal" id="tanggal" class="form-control"
                            value="{{ old('tanggal', $kegiatan->tanggal->format('Y-m-d')) }}" required>
                    </div>

                    <div class="col-md-6">
                        <label for="kategori" class="form-label fw-semibold">Kategori</label>
                        <input type="text" name="kategori" id="kategori" class="form-control"
                            value="{{ old('kategori', $kegiatan->kategori) }}" required>
                    </div>

                    <div class="col-12">
                        <label for="lokasi" class="form-label fw-semibold">Lokasi</label>
                        <input type="text" name="lokasi" id="lokasi" class="form-control"
                            value="{{ old('lokasi', $kegiatan->lokasi) }}" required>
                    </div>

                    <div class="col-12">
                        <label for="deskripsi" class="form-label fw-semibold">Deskripsi</label>
                        <textarea name="deskripsi" id="deskripsi" rows="5" class="form-control" required>{{ old('deskripsi', $kegiatan->deskripsi) }}</textarea>
                    </div>

                    <div class="col-12">
                        <label for="gambar" class="form-label fw-semibold">Gambar</label>
                        <div class="mb-2 {{ $kegiatan->gambar ? '' : 'd-none' }}" id="previewContainer">
                            <img id="gambarPreview"
                                src="{{ $kegiatan->gambar ? '' : '#' }}@if ($kegiatan->gambar) @img($kegiatan->gambar) @endif"
                                data-original="@if ($kegiatan->gambar) @img($kegiatan->gambar) @endif"
                                alt="{{ $kegiatan->judul }}" style="max-height: 200px; object-fit: cover;">
                        </div>
                        <input type="file" name="gambar" id="gambar" class="form-control" accept="image/*">
                        <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar.</small>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('admin.kegiatan.index') }}" class="btn btn-light border rounded-pill px-4">Batal</a>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-save me-1"></i> Update Kegiatan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.getElementById('gambar').addEventListener('change', function(event) {
            const file = event.target.files[0];
            const previewContainer = document.getElementById('previewContainer');
            const previewImg = document.getElementById('gambarPreview');
            const originalSrc = previewImg.getAttribute('data-original');

            if (file) {
                previewImg.src = URL.createObjectURL(file);
                previewContainer.classList.remove('d-none');
            } else if (originalSrc) {
                previewImg.src = originalSrc;
                previewContainer.classList.remove('d-none');
            } else {
                previewImg.src = '#';
                previewContainer.classList.add('d-none');
            }
        });
    </script>
@endpush
