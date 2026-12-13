@extends('admin.template')

@section('title', 'Tambah Produk')
@section('page_title', 'Tambah Produk')

@section('content')
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-4">Tambah Produk Baru</h5>

            <form action="{{ route('admin.produk.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label for="gambar" class="form-label fw-semibold">Gambar Produk</label>
                    <div class="mb-2">
                        <img id="preview" src="" alt="Preview" class="img-thumbnail d-none"
                            style="width: 260px; height: 180px; object-fit: cover;">
                    </div>
                    <input type="file" name="gambar" id="gambar"
                        class="form-control @error('gambar') is-invalid @enderror" accept="image/*" required>
                    @error('gambar')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-12 col-md-4">
                        <label for="id_produk" class="form-label fw-semibold">ID Produk</label>
                        <input type="text" name="id_produk" id="id_produk"
                            class="form-control @error('id_produk') is-invalid @enderror" value="{{ old('id_produk') }}"
                            placeholder="Contoh: UMKM-0009" required>
                        @error('id_produk')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 col-md-8">
                        <label for="nama_produk" class="form-label fw-semibold">Nama Produk</label>
                        <input type="text" name="nama_produk" id="nama_produk"
                            class="form-control @error('nama_produk') is-invalid @enderror" value="{{ old('nama_produk') }}"
                            placeholder="Contoh: Keripik Singkong Balado" required>
                        @error('nama_produk')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-12 col-md-6">
                        <label for="kategori" class="form-label fw-semibold">Kategori</label>
                        <select name="kategori" id="kategori" class="form-select @error('kategori') is-invalid @enderror"
                            required>
                            <option value="" disabled @selected(old('kategori') == '')>-- Pilih Kategori --</option>
                            <option value="Camilan" @selected(old('kategori') == 'Camilan')>Camilan</option>
                            <option value="Kue" @selected(old('kategori') == 'Kue')>Kue</option>
                            <option value="Makanan" @selected(old('kategori') == 'Makanan')>Makanan</option>
                            <option value="Minuman" @selected(old('kategori') == 'Minuman')>Minuman</option>
                        </select>
                        @error('kategori')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="harga" class="form-label fw-semibold">Harga (Rp)</label>
                        <input type="number" name="harga" id="harga"
                            class="form-control @error('harga') is-invalid @enderror" value="{{ old('harga') }}"
                            placeholder="Contoh: 15000" min="0" required>
                        @error('harga')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label for="deskripsi" class="form-label fw-semibold">Deskripsi</label>
                    <textarea name="deskripsi" id="deskripsi" rows="4" class="form-control @error('deskripsi') is-invalid @enderror"
                        placeholder="Tulis deskripsi singkat produk..." required>{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <a href="{{ route('admin.produk.index') }}" class="btn btn-secondary px-4">
                        Kembali
                    </a>
                    <button type="submit" class="btn btn-primary px-4 fw-semibold">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.getElementById('gambar').addEventListener('change', function(e) {
            const file = e.target.files[0];
            const preview = document.getElementById('preview');

            if (file) {
                preview.src = URL.createObjectURL(file);
                preview.classList.remove('d-none');
            } else {
                preview.src = '';
                preview.classList.add('d-none');
            }
        });
    </script>
@endpush
