<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login ALDI UMKM</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            background-color: #FBF7F4;
            color: #2B1206;
            min-height: 100vh;
            overflow-x: hidden;
            position: relative;
        }

        .wave-top {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 0;
            pointer-events: none;
            transform: rotate(180deg);
        }

        .wave-bottom {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            z-index: 0;
            pointer-events: none;
        }

        .wave-top img,
        .wave-bottom img {
            width: 100%;
            height: 150px;
            object-fit: cover;
            display: block;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            background-color: #FFFFFF;
            border: 2px solid #2B1206;
            border-radius: 18px 0px;
            box-shadow: 6px 6px 0px #2B1206;
        }

        .form-control-custom {
            border: 1.5px solid #2B1206;
            border-radius: 8px;
            padding: 10px 14px;
            color: #2B1206;
        }

        .form-control-custom:focus {
            border-color: #0099ff;
            box-shadow: 0 0 0 0.2rem rgba(0, 153, 255, 0.2);
        }

        .btn-login {
            background-color: #2B1206;
            color: #FFFFFF;
            border: 2px solid #2B1206;
            border-radius: 8px;
            font-weight: 700;
            letter-spacing: 0.5px;
            transition: 0.2s ease;
        }

        .btn-login:hover {
            background-color: #FCE83A;
            color: #2B1206;
        }
    </style>
</head>

<body>
    <div class="wave-top">
        <img src="{{ asset('images/wave.svg') }}" alt="Wave Top"
            style="filter: drop-shadow(0px -8px 0px #FCE83A) drop-shadow(0px -6px 10px rgba(0, 0, 0, 0.35));">
    </div>

    <div class="container min-vh-100 d-flex justify-content-center align-items-center py-5 position-relative z-1">
        <div class="login-card p-4 p-md-5">
            <div class="text-center mb-4">
                <h2 class="fw-bolder mb-1" style="letter-spacing: -1px;">
                    ALDI UMKM<span style="color: #F26722;">.</span>
                </h2>
                <small class="text-uppercase fw-bold text-secondary" style="letter-spacing: 1px;">
                    Login Admin Panel
                </small>
            </div>

            @if (session('error'))
                <div class="alert alert-danger py-2 small fw-semibold rounded-3">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('login.action') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label fw-bold small text-uppercase">Email</label>
                    <input type="email" class="form-control form-control-custom" id="email" name="email"
                        placeholder="Masukkan email" value="{{ old('email') }}" required>
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label fw-bold small text-uppercase">Password</label>
                    <input type="password" class="form-control form-control-custom" id="password" name="password"
                        placeholder="Masukkan password" required>
                </div>

                <button type="submit" class="btn btn-login py-2 w-100 text-uppercase">
                    Login
                </button>
            </form>

            <div class="mt-4 pt-3 text-center" style="border-top: 1px solid rgba(43, 18, 6, 0.15);">
                <p class="mb-1 small text-secondary">
                    <strong>Email:</strong> aldirizki@gmail.com &nbsp;|&nbsp; <strong>Pass:</strong> password
                </p>
                <small class="text-secondary fw-semibold">ALDI UMKM</small>
            </div>
        </div>
    </div>

    <div class="wave-bottom">
        <img src="{{ asset('images/wave.svg') }}" alt="Wave Bottom"
            style="filter: drop-shadow(0px -8px 0px #FCE83A) drop-shadow(0px -6px 10px rgba(0, 0, 0, 0.35));">
    </div>
</body>

</html>
