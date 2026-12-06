@extends('admin.template')

@section('title', 'Tambah Kegiatan')
@section('page-title', 'Tambah Kegiatan')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
            <h5 class="mb-0 fw-bold" style="color: var(--ck-navy);">Form Tambah Kegiatan</h5>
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

            <form action="{{ route('admin.kegiatan.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row g-3">
                    <div class="col-12">
                        <label for="judul" class="form-label fw-semibold">Judul Kegiatan</label>
                        <input type="text" name="judul" id="judul" class="form-control" value="{{ old('judul') }}"
                            placeholder="Contoh: Bakti Sosial Kesehatan" required>
                    </div>

                    <div class="col-md-6">
                        <label for="tanggal" class="form-label fw-semibold">Tanggal</label>
                        <input type="date" name="tanggal" id="tanggal" class="form-control"
                            value="{{ old('tanggal') }}" required>
                    </div>

                    <div class="col-md-6">
                        <label for="kategori" class="form-label fw-semibold">Kategori</label>
                        <input type="text" name="kategori" id="kategori" class="form-control"
                            value="{{ old('kategori') }}" placeholder="Contoh: Sosial / Edukasi" required>
                    </div>

                    <div class="col-12">
                        <label for="lokasi" class="form-label fw-semibold">Lokasi</label>
                        <input type="text" name="lokasi" id="lokasi" class="form-control" value="{{ old('lokasi') }}"
                            placeholder="Contoh: Klinik Cahaya Kemang" required>
                    </div>

                    <div class="col-12">
                        <label for="deskripsi" class="form-label fw-semibold">Deskripsi</label>
                        <textarea name="deskripsi" id="deskripsi" rows="5" class="form-control" placeholder="Tuliskan detail kegiatan..."
                            required>{{ old('deskripsi') }}</textarea>
                    </div>

                    <div class="col-12">
                        <label for="gambar" class="form-label fw-semibold">Gambar</label>
                        <div class="mb-2 d-none" id="previewContainer">
                            <img id="gambarPreview" src="#" alt="Preview Gambar"
                                style="max-height: 200px; object-fit: cover;">
                        </div>
                        <input type="file" name="gambar" id="gambar" class="form-control" accept="image/*" required>
                        <small class="text-muted">Format: JPG, PNG, atau WEBP.</small>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('admin.kegiatan.index') }}" class="btn btn-light border rounded-pill px-4">Batal</a>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-plus-circle me-1"></i> Simpan Kegiatan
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

            if (file) {
                previewImg.src = URL.createObjectURL(file);
                previewContainer.classList.remove('d-none');
            } else {
                previewImg.src = '#';
                previewContainer.classList.add('d-none');
            }
        });
    </script>
@endpush
