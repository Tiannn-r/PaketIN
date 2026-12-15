<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('judul', 'PaketIN — Ekspedisi & Logistik')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/paketin-logo-mark.svg') }}">
    {{ Vite::fonts() }}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-bg text-ink font-sans antialiased">
    @yield('isi')
</body>
</html>
