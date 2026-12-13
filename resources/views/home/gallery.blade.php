<section class="py-5" style="color: #2B1206;">
    <div class="container py-3">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 pb-3 mb-4"
            style="border-bottom: 2px solid #2B1206;">
            <div>
                <h2 class="fw-bolder text-uppercase mb-0"
                    style="font-size: clamp(1.8rem, 3.5vw, 2.6rem); letter-spacing: -1px;">
                    GALERI KAMI
                </h2>
            </div>

            <a href="{{ route('produk.index') }}" class="text-decoration-none fw-bold text-uppercase small"
                style="color: #2B1206; letter-spacing: 0.5px;">
                Lihat Semua Produk ↗
            </a>
        </div>

        <div class="row g-3">
            <div class="col-6 col-md-4">
                <div class="bg-white p-2" style="border: 1.5px solid #2B1206;">
                    <img src="{{ asset('images/singkong_balado.jpg') }}" alt="Keripik Singkong Balado" class="w-100"
                        style="height: 240px; object-fit: cover;">
                    <div class="pt-2 px-1 fw-bold small text-uppercase">Singkong Balado</div>
                </div>
            </div>

            <div class="col-6 col-md-4">
                <div class="bg-white p-2" style="border: 1.5px solid #2B1206;">
                    <img src="{{ asset('images/kue_lapis_legit.jpg') }}" alt="Kue Lapis Legit" class="w-100"
                        style="height: 240px; object-fit: cover;">
                    <div class="pt-2 px-1 fw-bold small text-uppercase">Kue Lapis Legit</div>
                </div>
            </div>

            <div class="col-6 col-md-4">
                <div class="bg-white p-2" style="border: 1.5px solid #2B1206;">
                    <img src="{{ asset('images/brownies_kukus.jpg') }}" alt="Brownies Kukus" class="w-100"
                        style="height: 240px; object-fit: cover;">
                    <div class="pt-2 px-1 fw-bold small text-uppercase">Brownies Kukus</div>
                </div>
            </div>

            <div class="col-6 col-md-4">
                <div class="bg-white p-2" style="border: 1.5px solid #2B1206;">
                    <img src="{{ asset('images/nasi_kuning_box.jpg') }}" alt="Nasi Kuning Box" class="w-100"
                        style="height: 240px; object-fit: cover;">
                    <div class="pt-2 px-1 fw-bold small text-uppercase">Nasi Kuning Box</div>
                </div>
            </div>

            <div class="col-6 col-md-4">
                <div class="bg-white p-2" style="border: 1.5px solid #2B1206;">
                    <img src="{{ asset('images/pisang_coklat.jpg') }}" alt="Pisang Coklat" class="w-100"
                        style="height: 240px; object-fit: cover;">
                    <div class="pt-2 px-1 fw-bold small text-uppercase">Pisang Coklat</div>
                </div>
            </div>

            <div class="col-6 col-md-4">
                <div class="bg-white p-2" style="border: 1.5px solid #2B1206;">
                    <img src="{{ asset('images/sambal_bawang_botol.jpg') }}" alt="Sambal Bawang Botol" class="w-100"
                        style="height: 240px; object-fit: cover;">
                    <div class="pt-2 px-1 fw-bold small text-uppercase">Sambal Bawang</div>
                </div>
            </div>
        </div>
    </div>
</section>
