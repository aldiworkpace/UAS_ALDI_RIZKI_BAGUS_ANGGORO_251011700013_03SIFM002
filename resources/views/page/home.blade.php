@extends('layouts.app')

@section('title', 'HOME')

@section('content')
    <section class="py-5 py-lg-5" style="color: #2B1206;">
        <div class="py-3 px-5">
            <div class="p-4 p-md-5 mb-5 position-relative overflow-hidden">

                <div class="row align-items-center g-4 g-lg-5 position-relative z-1">
                    <div class="col-12 col-lg-6">
                        <h1 class="fw-bolder text-uppercase mb-3"
                            style="font-size: clamp(3rem, 7vw, 5.2rem); line-height: 0.92; letter-spacing: -2px;">
                            KULINER
                            <span class="badge rounded-pill text-white align-middle shadow-sm"
                                style="background-color: #2E8B57; font-size: 0.9rem; transform: rotate(-8deg); margin-left: -10px;">
                                TERLARIS
                            </span><br>
                            ASYIK
                            <span class="badge rounded-pill text-white align-middle shadow-sm"
                                style="background-color: #F26722; font-size: 0.9rem; transform: rotate(7deg); margin-left: -6px;">
                                RENYAH
                            </span>
                        </h1>

                        <h2 class="fw-bolder text-uppercase mb-3"
                            style="font-size: clamp(1.15rem, 2.2vw, 1.55rem); line-height: 1.25;">
                            PENYEDIA PROMOSI BERBAGAI JENIS PRODUK CAMILAN DAN MINUMAN UMKM
                        </h2>

                        <p class="text-secondary mb-4" style="max-width: 460px; font-size: 0.98rem;">
                            Keripik, kue, masakan tradisional, dan minuman serta jamu.
                            Dibuat dengan bahan pilihan, dari UMKM lokal.
                        </p>

                        <a href="{{ route('produk.index') }}"
                            class="btn rounded-pill fw-bold px-4 py-2 d-inline-flex align-items-center gap-2"
                            style="background-color: #2B1206; color: #FFFFFF; font-size: 0.92rem;">
                            LIHAT PRODUK <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>

                    <div class="col-12 col-lg-6 text-center position-relative">
                        <img src="{{ asset('images/hero.png') }}" alt="Keripik Singkong ALDI UMKM" class="img-fluid"
                            style="max-height: 470px; filter: drop-shadow(0 18px 25px rgba(43, 18, 6, 0.28));">

                        <div class="position-absolute bottom-0 end-0 bg-white fw-bolder text-center px-3 py-2 rounded-3 shadow-sm"
                            style="font-size: 0.85rem; line-height: 1.1; transform: rotate(-6deg);">
                            100%<br>HALAL
                        </div>
                    </div>
                </div>
            </div>

            <div class="row align-items-center g-4 px-2">
                <div class="col-12 col-lg-5">
                    <h2 class="fw-bolder text-uppercase mb-0 px-5" style="font-size: clamp(1.8rem, 3.5vw, 2.5rem);">
                        PRODUK TERBARU KAMI
                    </h2>
                </div>

                <div class="col-12 col-lg-7">
                    <div class="d-flex flex-wrap gap-3 justify-content-lg-end">
                        <a href="{{ route('produk.index') }}"
                            class="text-decoration-none fw-bold rounded-pill d-inline-flex align-items-center gap-3 py-2 ps-4 pe-3"
                            style="background-color: #E3CEB9; color: #2B1206; font-size: 0.9rem;">
                            CAMILAN
                            <span class="badge rounded-pill text-white px-2" style="background-color: #2B1206;">
                                {{ $countCamilan ?? 2 }}
                            </span>
                        </a>

                        <a href="{{ route('produk.index') }}"
                            class="text-decoration-none fw-bold rounded-pill d-inline-flex align-items-center gap-3 py-2 ps-4 pe-3"
                            style="background-color: #D9B8FF; color: #2B1206; font-size: 0.9rem;">
                            KUE
                            <span class="badge rounded-pill text-white px-2" style="background-color: #2B1206;">
                                {{ $countKue ?? 2 }}
                            </span>
                        </a>

                        <a href="{{ route('produk.index') }}"
                            class="text-decoration-none fw-bold rounded-pill d-inline-flex align-items-center gap-3 py-2 ps-4 pe-3"
                            style="background-color: #8CD3E8; color: #2B1206; font-size: 0.9rem;">
                            MAKANAN
                            <span class="badge rounded-pill text-white px-2" style="background-color: #2B1206;">
                                {{ $countMakanan ?? 2 }}
                            </span>
                        </a>

                        <a href="{{ route('produk.index') }}"
                            class="text-decoration-none fw-bold rounded-pill d-inline-flex align-items-center gap-3 py-2 ps-4 pe-3"
                            style="background-color: #FCE83A; color: #2B1206; font-size: 0.9rem;">
                            MINUMAN
                            <span class="badge rounded-pill text-white px-2" style="background-color: #2B1206;">
                                {{ $countMinuman ?? 2 }}
                            </span>
                        </a>


                    </div>

                </div>
                @include('home.produk')
                @include('home.gallery')
                @include('home.cta')

            </div>
        </div>
        <div class="position-relative w-100" style="height: 0; z-index: -1;">
            <img src="{{ asset('images/decor.png') }}" class="position-absolute"
                style="top: -700px; left: 8%; max-width: 500px;">
        </div>
    </section>
@endsection
