<img src="{{ asset('images/wave.svg') }}" alt="wave" class="position-absolute top-0 start-0 w-100 z-0"
    style="transform: scaleY(-1);filter: drop-shadow(0px -8px 0px #FCE83A) drop-shadow(0px -6px 10px rgba(0, 0, 0, 0.35)); pointer-events: none;">

<nav class="navbar navbar-expand-lg navbar-rollin bg-transparent py-3 position-relative z-2">
    <div class="container">
        <a class="aldi-brand fw-black m-0" href="{{ url('/') }}">
            ALDI UMKM<span class="brand-dot">.</span>
        </a>

        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarRollin" aria-controls="navbarRollin" aria-expanded="false"
            aria-label="Toggle navigation">
            <i class="bi bi-list fs-2 text-dark"></i>
        </button>

        <div class="collapse navbar-collapse" id="navbarRollin">
            <ul class="navbar-nav mx-auto mb-3 mb-lg-0 gap-lg-3 align-items-lg-center">
                <li class="nav-item">
                    <a class="nav-link rollin-link {{ Request::is('/') ? 'active' : '' }}"
                        href="{{ url('/') }}">HOME</a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link rollin-link {{ Request::is('produk*') ? 'active' : '' }}"
                        href="{{ url('/produk') }}">
                        PRODUK
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link rollin-link {{ Request::is('about') ? 'active' : '' }}"
                        href="{{ url('/about') }}">ABOUT US</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link rollin-link {{ Request::is('contact') ? 'active' : '' }}"
                        href="{{ url('/contact') }}">CONTACT</a>
                </li>
            </ul>

            <div class="d-flex align-items-center gap-3 justify-content-center justify-content-lg-end">
                <a href="{{ url('/admin') }}" class="btn btn-rollin-yellow rounded-pill px-4 py-2">
                    ADMIN
                </a>
            </div>
        </div>
    </div>
</nav>
