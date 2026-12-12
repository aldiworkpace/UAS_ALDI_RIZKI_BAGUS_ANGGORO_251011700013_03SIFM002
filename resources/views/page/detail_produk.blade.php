@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="card detail-card border-0 p-3 p-md-4 p-lg-5">
            <div class="mb-3 position-relative z-3">
                <a href="{{ route('produk.index') }}"
                    class="btn btn-light border rounded-pill px-3 py-1 fw-bold small d-inline-flex align-items-center gap-2 text-dark">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>

            <div class="row g-4 g-lg-5 align-items-center">

                <div class="col-12 col-lg-6">
                    <div class="detail-img-wrapper position-relative overflow-hidden">
                        <span class="badge detail-category-badge rounded-pill px-3 py-2">
                            {{ strtoupper($produks->kategori) }}
                        </span>
                        <img src="{{ asset('images/' . $produks->gambar) }}" alt="{{ $produks->nama_produk }}"
                            class=" w-100 h-100 object-fit-cover">
                    </div>
                </div>

                <div class="col-12 col-lg-6">
                    <div class="d-flex flex-column h-100">
                        <span class="meta-label text-uppercase mb-1">ALDI UMKM • PRODUK PILIHAN</span>

                        <h1 class="detail-title text-uppercase mb-2">
                            {{ $produks->nama_produk }}
                        </h1>

                        <div class="detail-price mb-4">
                            Rp {{ number_format($produks->harga, 0, ',', '.') }}
                        </div>

                        <hr class="opacity-10 my-2">

                        <div class="my-3">
                            <h6 class="fw-bold text-uppercase small mb-2" style="letter-spacing: 0.5px;">
                                Deskripsi Produk
                            </h6>
                            <p class="detail-desc mb-0">
                                {{ $produks->deskripsi }}
                            </p>
                        </div>

                        <div class="row g-2 my-3">
                            <div class="col-6">
                                <div class="detail-info-box p-3 rounded-3">
                                    <span class="meta-label d-block">KATEGORI</span>
                                    <span class="fw-bold small">{{ $produks->kategori }}</span>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="detail-info-box p-3 rounded-3">
                                    <span class="meta-label d-block">KODE PRODUK</span>
                                    <span
                                        class="fw-bold small">UMKM-{{ str_pad($produks->id_produk, 4, '0', STR_PAD_LEFT) }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap gap-3 mt-3">
                            <a href="https://wa.me/6281234567890?text={{ urlencode('Halo Aldi UMKM, saya tertarik memesan ' . $produks->nama_produk) }}"
                                target="_blank" class="btn btn-rollin-yellow rounded-pill px-4 py-2 flex-grow-1">
                                <i class="bi bi-whatsapp me-2"></i> PESAN SEKARANG
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
