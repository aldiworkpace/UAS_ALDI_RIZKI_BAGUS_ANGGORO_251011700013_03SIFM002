@extends('layouts.app')

@section('content')
    <div class="container py-5" style="background-color:rgb(255, 255, 255) ; border-radius: 30px;">
        <div class="row px-4 g-4">
            <div
                class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4 pb-3 border-bottom">
                <div>
                    <h1 class="fw-bolder text-uppercase text-dark mb-1 display-6">
                        PRODUK KAMI<span class="text-warning">.</span>
                        <span class="badge bg-warning text-dark border border-dark rounded-pill fs-6 align-middle ms-1">
                            FRESH
                        </span>
                    </h1>
                </div>
            </div>

            @forelse ($produks as $produk)
                @php
                    $isBlue = $loop->even;
                @endphp

                <div class="col-12 col-sm-6 col-lg-3">

                    <div class="card produk-card h-100 border-0 {{ $isBlue ? 'card-theme-blue' : 'card-theme-cream' }}">

                        <div class="produk-img-wrapper position-relative overflow-hidden">
                            <img src="{{ asset('images/' . $produk->gambar) }}" alt="{{ $produk->nama_produk }}"
                                class="w-100 h-100 object-fit-cover">
                        </div>

                        <div class="card-body d-flex flex-column justify-content-between p-0 pt-3">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                <h5 class="produk-headline text-uppercase mb-0">
                                    {{ $produk->nama_produk }}
                                </h5>
                                <div class="text-end flex-shrink-0">
                                    <span class="meta-label d-block">KATEGORI</span>
                                    <span class="meta-value">{{ $produk->kategori }}</span>
                                </div>
                            </div>

                            <p class="produk-desc mb-3">
                                {{ Str::limit($produk->deskripsi, 65) }}
                            </p>


                            <div class="d-flex justify-content-between align-items-end gap-2 mt-auto pt-2">
                                <div class="produk-barcode">
                                    <div class="barcode-bars"></div>
                                    <span class="barcode-num">89900{{ str_pad($produk->id, 5, '0', STR_PAD_LEFT) }}</span>
                                </div>

                                <div class="text-end">
                                    <span class="meta-label d-block">PRICE</span>
                                    <span class="produk-price">
                                        Rp {{ number_format($produk->harga, 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>

                            <div class="mt-3">
                                <a href="{{ route('produk.show', $produk->id_produk) }}"
                                    class="btn btn-rollin-yellow w-100 rounded-pill py-2 fw-bold">
                                    DETAIL
                                </a>
                            </div>
                        </div>

                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <p class="text-muted fs-5">Belum ada data produk di database.</p>
                </div>
            @endforelse
        </div>
        <div class="d-flex justify-content-center mt-5">
            {{ $produks->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endsection
