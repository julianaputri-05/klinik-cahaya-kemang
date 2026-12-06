<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Website resmi Klinik Cahaya Kemang - Menjadi Jembatan Menuju Masyarakat Sehat. FKTP di Kemang, Kabupaten Bogor yang melayani peserta BPJS dan pasien umum.">
    <title>@yield('title', 'Klinik Cahaya Kemang')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    @include('partials.navbar')

    <main>
        @yield('content')
    </main>

    @include('partials.footer')

    <button type="button" class="back-to-top" id="back-to-top" aria-label="Kembali ke atas">
        <i class="bi bi-arrow-up"></i>
    </button>

    @stack('scripts')
</body>

</html>
