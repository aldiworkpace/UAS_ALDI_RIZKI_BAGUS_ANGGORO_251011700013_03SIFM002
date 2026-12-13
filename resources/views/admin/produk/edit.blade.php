@extends('admin.template')

@section('title', 'Edit Produk')
@section('page_title', 'Edit Produk')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-4">Edit Produk</h5>

            <form action="{{ route('admin.produk.update', $produk->id_produk) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')


                <div class="mb-3">
                    <label for="gambar" class="form-label fw-semibold">Gambar Produk</label>
                    <div class="mb-2">
                        <img id="preview" src="{{ $produk->gambar ? asset('images/' . $produk->gambar) : '' }}"
                            alt="{{ $produk->nama_produk }}" class="img-thumbnail {{ $produk->gambar ? '' : 'd-none' }}"
                            style="width: 260px; height: 180px; object-fit: cover;">
                    </div>
                    <input type="file" name="gambar" id="gambar"
                        class="form-control @error('gambar') is-invalid @enderror" accept="image/*">
                    <small class="text-secondary">Kosongkan jika tidak ingin mengganti gambar.</small>
                    @error('gambar')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>


                <div class="row g-3 mb-3">
                    <div class="col-12 col-md-4">
                        <label for="id_produk" class="form-label fw-semibold">ID Produk</label>
                        <input type="text" id="id_produk" class="form-control" value="{{ $produk->id_produk }}" disabled>
                    </div>

                    <div class="col-12 col-md-8">
                        <label for="nama_produk" class="form-label fw-semibold">Nama Produk</label>
                        <input type="text" name="nama_produk" id="nama_produk"
                            class="form-control @error('nama_produk') is-invalid @enderror"
                            value="{{ old('nama_produk', $produk->nama_produk) }}" required>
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
                            <option value="Camilan" @selected(old('kategori', $produk->kategori) == 'Camilan')>Camilan</option>
                            <option value="Kue" @selected(old('kategori', $produk->kategori) == 'Kue')>Kue</option>
                            <option value="Makanan" @selected(old('kategori', $produk->kategori) == 'Makanan')>Makanan</option>
                            <option value="Minuman" @selected(old('kategori', $produk->kategori) == 'Minuman')>Minuman</option>
                        </select>
                        @error('kategori')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="harga" class="form-label fw-semibold">Harga (Rp)</label>
                        <input type="number" name="harga" id="harga"
                            class="form-control @error('harga') is-invalid @enderror"
                            value="{{ old('harga', $produk->harga) }}" min="0" required>
                        @error('harga')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>


                <div class="mb-4">
                    <label for="deskripsi" class="form-label fw-semibold">Deskripsi</label>
                    <textarea name="deskripsi" id="deskripsi" rows="4" class="form-control @error('deskripsi') is-invalid @enderror"
                        required>{{ old('deskripsi', $produk->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>


                <div class="d-flex gap-2">
                    <a href="{{ route('admin.produk.index') }}" class="btn btn-secondary px-4">
                        Kembali
                    </a>
                    <button type="submit" class="btn btn-primary px-4 fw-semibold">
                        Update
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
            }
        });
    </script>
@endpush
