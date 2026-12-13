<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Admin Dashboard') ALDI UMKM</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta name="api-token" content="{{ session('api_token') }}">
    <link rel="stylesheet" href="{{ asset('DataTables/datatables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('DataTables/toastr.min.css') }}">
    <script src="{{ asset('DataTables/jquery-3.6.1.js') }}"></script>
    <script src="{{ asset('DataTables/datatables.min.js') }}"></script>
    <script src="{{ asset('DataTables/toastr.min.js') }}"></script>
    <script>
        const API_TOKEN = "{{ session('api_token') }}";
    </script>

    <style>
        body {
            background-color: #FBF7F4;
            color: #2B1206;
            overflow-x: hidden;
        }

        .admin-sidebar {
            width: 260px !important;
            background-color: #FFFFFF !important;
            border-right: 1px solid rgba(43, 18, 6, 0.08);
        }

        .admin-sidebar .nav-link {
            color: #64748B;
            padding: 11px 16px;
            border-radius: 12px;
            margin: 3px 0;
            font-weight: 600;
            font-size: 0.94rem;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: all 0.2s ease;
        }

        .admin-sidebar .nav-link i {
            font-size: 1.1rem;
        }

        .admin-sidebar .nav-link:hover {
            background-color: #F0F9FF;
            color: #eeff00;
        }

        .admin-sidebar .nav-link.active {
            background-color: #0099ff;
            color: #FFFFFF !important;
            box-shadow: 0 6px 14px rgba(0, 153, 255, 0.28);
        }

        .admin-main {
            position: relative;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }

        .admin-wave-top {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 150px;
            object-fit: cover;
            object-position: bottom;
            transform: scaleY(-1);
            filter: drop-shadow(0px -6px 10px rgba(0, 0, 0, 0.15));
            pointer-events: none;
            z-index: 0;
        }

        .admin-wave-bottom {
            width: 100%;
            height: 200px;
            object-fit: cover;
            object-position: top;
            display: block;
            margin-top: auto;
            filter: drop-shadow(0px -6px 10px rgba(0, 0, 0, 0.12));
            pointer-events: none;
            z-index: 0;
        }

        @media (min-width: 992px) {
            .admin-sidebar {
                position: fixed;
                top: 0;
                bottom: 0;
                left: 0;
                z-index: 1030;
            }

            .admin-main {
                margin-left: 260px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>
    <aside class="offcanvas-lg offcanvas-start admin-sidebar shadow-sm d-flex flex-column" tabindex="-1"
        id="adminSidebar" aria-labelledby="adminSidebarLabel">

        <div class="p-4 d-flex justify-content-between align-items-center">
            <a href="{{ route('admin.dashboard') }}" class="text-decoration-none d-flex align-items-center gap-2">
                <div>
                    <h5 class="fw-bolder mb-0" style="color: #2B1206;" id="adminSidebarLabel">
                        ALDI UMKM<span style="color: #F26722;">.</span>
                    </h5>
                    <small class="text-secondary d-block" style="font-size: 0.72rem; line-height: 1;">Admin
                        Panel</small>
                </div>
            </a>

            <button type="button" class="btn-close d-lg-none" data-bs-dismiss="offcanvas"
                data-bs-target="#adminSidebar" aria-label="Close"></button>
        </div>

        <div class="offcanvas-body d-flex flex-column px-3 pb-4 flex-grow-1 overflow-y-auto">
            <ul class="nav flex-column flex-grow-1">
                <li class="nav-item">
                    <a class="nav-link {{ Request::routeIs('admin.home') ? 'active' : '' }}"
                        href="{{ route('admin.dashboard') }}">
                        <i class="bi bi-grid-fill"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Request::routeIs('admin.produk.*') ? 'active' : '' }}"
                        href="{{ route('admin.produk.index') }}">
                        <i class="bi bi-box-seam-fill"></i> Produk
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Request::routeIs('admin.users.*') ? 'active' : '' }}"
                        href="{{ route('admin.users.index') }}">
                        <i class="bi bi-people-fill"></i> Users
                    </a>
                </li>
                <li class="nav-item mt-3 pt-3 border-top">
                    <a class="nav-link" href="{{ url('/') }}" target="_blank">
                        <i class="bi bi-globe"></i> Kembali Ke Website
                    </a>
                </li>
            </ul>

            <div class="pt-3 mt-3 border-top">
                <a href="{{ route('logout') }}" class="nav-link text-danger fw-semibold">
                    <i class="bi bi-box-arrow-left"></i> Log Out
                </a>
            </div>
        </div>
    </aside>

    <div class="admin-main">
        <img src="{{ asset('images/wave.svg') }}" alt="wave top" class="admin-wave-top">
        <main class="position-relative z-1 p-3 p-md-4 flex-grow-1">
            <div class="d-flex justify-content-between align-items-center gap-2 p-3 px-md-4 mb-4 shadow-sm">
                <div class="d-flex align-items-center gap-3">
                    <button class="btn btn-light border d-lg-none rounded-3 px-2 py-1" type="button"
                        data-bs-toggle="offcanvas" data-bs-target="#adminSidebar" aria-controls="adminSidebar"
                        aria-label="Toggle Menu">
                        <i class="bi bi-list fs-4"></i>
                    </button>
                    <div>
                        <h2 class="fw-bold mb-0" style="color: #ffffff;">@yield('page_title', 'Admin Dashboard')</h5>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <span class="badge rounded-pill px-3 py-2 fw-bold"
                        style="background-color: #FCE83A; color: #2B1206; border: 1.5px solid #2B1206;">
                        <i class="bi bi-person-circle me-1"></i>
                        <span class="d-none d-sm-inline">Halo, </span>{{ Auth::user()->name ?? 'Admin' }}
                    </span>
                </div>
            </div>

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-4 shadow-sm border-0"
                    role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    <button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show rounded-4 shadow-sm border-0" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                    <button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @yield('content')
        </main>
        <img src="{{ asset('images/wave.svg') }}" alt="wave bottom" class="admin-wave-bottom">
    </div>

    @stack('scripts')
</body>

</html>
