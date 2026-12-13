<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>UMKM WITH ALDI</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
</head>

<body style="background-color: #fffaf4;">
    <header class="">
        @include('partials.header')
    </header>
    <div class="flex-grow-1 position-relative z-1">
        @yield('content')
    </div>
    @include('partials.footer')
</body>

</html>
