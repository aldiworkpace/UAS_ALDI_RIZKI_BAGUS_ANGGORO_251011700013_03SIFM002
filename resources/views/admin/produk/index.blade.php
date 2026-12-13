@extends('admin.template')

@section('title', 'Halaman Produk')
@section('page_title', 'Kelola Produk')

@section('content')
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
                <div>
                    <h5 class="fw-bold mb-0">Daftar Produk UMKM</h5>
                    <small class="text-secondary">Kelola data produk yang tampil di halaman utama.</small>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.produk.pdf') }}" class="btn btn-danger btn-sm px-3 py-2 fw-semibold"
                        target="_blank">
                        <i class="bi bi-file-earmark-pdf me-1"></i> Export PDF
                    </a>
                    <a href="{{ route('admin.produk.create') }}" class="btn btn-primary btn-sm px-3 py-2 fw-semibold">
                        <i class="bi bi-plus-lg me-1"></i> Tambah Data
                    </a>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle w-100" id="tb_produk">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 50px;">No</th>
                            <th style="width: 110px;">ID Produk</th>
                            <th style="width: 100px;">Gambar</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Deskripsi</th>
                            <th style="width: 130px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($produks as $index => $produk)
                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td class="fw-semibold text-nowrap">{{ $produk->id_produk }}</td>
                                <td class="text-center">
                                    @if ($produk->gambar)
                                        <img src="{{ asset('images/' . $produk->gambar) }}" class="img-thumbnail"
                                            style="width: 80px; height: 55px; object-fit: cover;"
                                            alt="{{ $produk->nama_produk }}">
                                    @else
                                        <span class="badge bg-secondary">Tidak ada gambar</span>
                                    @endif
                                </td>
                                <td class="fw-semibold">{{ $produk->nama_produk }}</td>
                                <td>
                                    <span class="badge bg-info text-dark rounded-pill px-3">
                                        {{ $produk->kategori }}
                                    </span>
                                </td>
                                <td class="text-nowrap fw-semibold">
                                    Rp {{ number_format($produk->harga, 0, ',', '.') }}
                                </td>
                                <td>{{ Str::limit($produk->deskripsi, 60) }}</td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="{{ route('admin.produk.edit', $produk->id_produk) }}"
                                            class="btn btn-warning btn-sm" title="Edit">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>
                                        <form action="{{ route('admin.produk.destroy', $produk->id_produk) }}"
                                            method="POST"
                                            onsubmit="return confirm('Apakah yakin ingin menghapus produk ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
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
            $('#tb_produk').DataTable();
        });
    </script>
@endpush
