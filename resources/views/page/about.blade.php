@extends('layouts.app')

@section('title', 'About Us')

@section('content')
    <section id="about" class="py-5" style="color: #2B1206;">
        <div class="container py-3">
            <div class="pb-4 mb-5" style="border-bottom: 2px solid #2B1206;">
                <h1 class="fw-bolder text-uppercase mb-2"
                    style="font-size: clamp(2.2rem, 5vw, 3.8rem); letter-spacing: -1.5px; line-height: 1;">
                    TENTANG KAMI
                </h1>
                <p class="mb-0 text-secondary" style="max-width: 560px;">
                    Mengenal lebih dekat ALDI UMKM dan komitmen kami menghadirkan produk kuliner dan cemilan UMKM.
                </p>
            </div>

            <div class="row g-5 align-items-center mb-5 pb-4" style="border-bottom: 1px solid rgba(43, 18, 6, 0.15);">
                <div class="col-12 col-lg-6">
                    <h2 class="fw-bolder text-uppercase mb-3"
                        style="font-size: clamp(1.5rem, 3vw, 2.2rem); line-height: 1.15;">
                        MENYEDIAKAN CAMILAN UNTUK SEMUA KALANGAN
                    </h2>
                    <p class="text-secondary mb-3" style="line-height: 1.75;">
                        <strong>ALDI UMKM</strong> Pamulang, Tangerang Selatan sebagai penyedia promosi produk kuliner UMKM
                        yang
                        menghadirkan
                        berbagai macam produk kuliner dan cemilan UMKM
                        lokal mulai dari keripik, kue tradisional, masakan rumahan, hingga minuman.
                    </p>
                    <p class="text-secondary mb-4" style="line-height: 1.75;">
                        Setiap produk dibuat dengan kualitas terbaik, dan
                        rasa serta kualitasnya selalu terjaga saat sampai di tangan pembeli.
                    </p>

                    <a href="{{ route('produk.index') }}" class="btn rounded-0 fw-bold text-uppercase px-4 py-3"
                        style="background-color: #2B1206; color: #FFFFFF; letter-spacing: 1px; font-size: 0.85rem;">
                        Lihat Produk
                    </a>
                </div>

                <div class="col-12 col-lg-6">
                    <div class="p-2 bg-white" style="border: 1.5px solid #2B1206;">
                        <img src="{{ asset('images/kue_lapis_legit.jpg') }}" alt="Produk ALDI UMKM" class="w-100"
                            style="height: 360px; object-fit: cover;">
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-12 col-md-4">
                    <div class="pt-3" style="border-top: 2px solid #2B1206;">
                        <small class="fw-bold text-secondary d-block mb-2" style="letter-spacing: 1px;">01</small>
                        <h5 class="fw-bolder text-uppercase mb-2">Bahan Pilihan</h5>
                        <p class="text-secondary mb-0 small" style="line-height: 1.7;">
                            Menggunakan bahan bahan pilihan untuk menjaga cita rasa asli di setiap produk.
                        </p>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="pt-3" style="border-top: 2px solid #2B1206;">
                        <small class="fw-bold text-secondary d-block mb-2" style="letter-spacing: 1px;">02</small>
                        <h5 class="fw-bolder text-uppercase mb-2">100% ENAK</h5>
                        <p class="text-secondary mb-0 small" style="line-height: 1.7;">
                            Menjaga Kualitas dan Rasa agar pembeli puas dengan produk kami.
                        </p>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="pt-3" style="border-top: 2px solid #2B1206;">
                        <small class="fw-bold text-secondary d-block mb-2" style="letter-spacing: 1px;">03</small>
                        <h5 class="fw-bolder text-uppercase mb-2">Harga Terjangkau</h5>
                        <p class="text-secondary mb-0 small" style="line-height: 1.7;">
                            Tersedia pembelian dengan harga yang terjangkau.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
