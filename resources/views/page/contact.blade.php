@extends('layouts.app')

@section('title', 'Contact')

@section('content')
    <section id="contact" class="py-5" style="color: #2B1206;">
        <div class="container py-5">
            <div class="pb-4 mb-5" style="border-bottom: 2px solid #2B1206;">
                <h1 class="fw-bolder text-uppercase mb-2"
                    style="font-size: clamp(2.2rem, 5vw, 3.8rem); letter-spacing: -1.5px; line-height: 1;">
                    KONTAK KAMI
                </h1>
            </div>

            <div class="row g-5">
                <div class="col-12 col-lg-5">
                    <div class="py-3" style="border-bottom: 1px solid rgba(43, 18, 6, 0.15);">
                        <small class="text-uppercase fw-bold text-secondary d-block mb-1" style="letter-spacing: 1px;">
                            Alamat
                        </small>
                        <div class="fw-bold fs-6">Pamulang, Tangerang Selatan, Banten</div>
                    </div>

                    <div class="py-3" style="border-bottom: 1px solid rgba(43, 18, 6, 0.15);">
                        <small class="text-uppercase fw-bold text-secondary d-block mb-1" style="letter-spacing: 1px;">
                            WhatsApp
                        </small>
                        <a href="https://wa.me/6281234567890" target="_blank" class="fw-bold fs-6 text-decoration-none"
                            style="color: #2B1206;">
                            +62 812-3456-7890 ↗
                        </a>
                    </div>

                    <div class="py-3" style="border-bottom: 1px solid rgba(43, 18, 6, 0.15);">
                        <small class="text-uppercase fw-bold text-secondary d-block mb-1" style="letter-spacing: 1px;">
                            Email
                        </small>
                        <a href="mailto:aldi.umkm@gmail.com" class="fw-bold fs-6 text-decoration-none"
                            style="color: #2B1206;">
                            aldi.umkm@gmail.com
                        </a>
                    </div>

                    <div class="py-3">
                        <small class="text-uppercase fw-bold text-secondary d-block mb-1" style="letter-spacing: 1px;">
                            Jam Operasional
                        </small>
                        <div class="fw-bold fs-6">Senin – Sabtu, 08.00 – 17.00 WIB</div>
                    </div>
                </div>

                <div class="col-12 col-lg-7">
                    <form action="#" method="POST">
                        @csrf
                        <div class="row g-4">
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-bold text-uppercase small" style="letter-spacing: 0.5px;">
                                    Nama Lengkap
                                </label>
                                <input type="text" name="nama"
                                    class="form-control bg-transparent rounded-0 px-0 py-2 shadow-none"
                                    style="border: 0; border-bottom: 1.5px solid #2B1206;" placeholder="Nama" required>
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label fw-bold text-uppercase small" style="letter-spacing: 0.5px;">
                                    Email / WhatsApp
                                </label>
                                <input type="text" name="kontak"
                                    class="form-control bg-transparent rounded-0 px-0 py-2 shadow-none"
                                    style="border: 0; border-bottom: 1.5px solid #2B1206;"
                                    placeholder="08xx / email@gmail.com" required>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-bold text-uppercase small" style="letter-spacing: 0.5px;">
                                    Pesan
                                </label>
                                <textarea name="pesan" rows="4" class="form-control bg-transparent rounded-0 px-0 py-2 shadow-none"
                                    style="border: 0; border-bottom: 1.5px solid #2B1206;" placeholder="Tulis pesan" required></textarea>
                            </div>

                            <div class="col-12 pt-2">
                                <button type="submit" class="btn rounded-0 fw-bold text-uppercase px-5 py-3"
                                    style="background-color: #2B1206; color: #FFFFFF; letter-spacing: 1px; font-size: 0.85rem;">
                                    Kirim Pesan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
