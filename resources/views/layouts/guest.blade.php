<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Selamat Datang') | Vibrasi Kawan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/vibrasi-kawan.css') }}">
    <link rel="icon" type="image/png" href="{{ asset('assets/VIBRASI KAWAN LOGO.png') }}">
    @stack('styles')
</head>
<body class="vk-guest">
    @yield('content')
    <script src="{{ asset('js/vibrasi-kawan.js') }}"></script>
    @stack('scripts')
</body>
</html>
