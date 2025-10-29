<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" style="scroll-behavior: smooth;">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="icon" href="{{ asset('assets/images/icontitle/title.png') }}" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Google Maps --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
</head>

<body class="font-sans antialiased">
    <div class="min-h-screen bg-gray-100">
        @include('layouts.navigation')

        <!-- Page Heading -->
        @isset($header)
            <header class="relative h-96 mx-auto "
                style="background-image: url('{{ isset($hero_image) ? asset('storage/' . $hero_image) : 'images/4.JPG' }}'); background-size: cover; background-position: center;">

                <div class="absolute inset-0 bg-black bg-opacity-15"></div>

                <div class="relative flex items-center justify-center h-full">
                    {{ $header }}
                </div>
            </header>
        @endisset

        <!-- Page Content -->
        <main>
            {{ $slot }}
        </main>
    </div>
    @include('layouts.footer')

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const navbar = document.getElementById("navbar");
            const initialOffsetTop = navbar.offsetTop;

            // Fungsi untuk mengatur kelas rounded
            const updateNavbarRoundedClass = () => {
                if (window.innerWidth < 640) {
                    navbar.classList.add("rounded-xl");
                    navbar.classList.remove("rounded-full");
                } else {
                    navbar.classList.add("rounded-full");
                    navbar.classList.remove("rounded-xl");
                }
            };

            // Panggil fungsi saat halaman dimuat
            updateNavbarRoundedClass();

            window.addEventListener("scroll", () => {
                if (window.scrollY >= initialOffsetTop + 6) {
                    navbar.classList.add("sticky", "top-0", "shadow-md", "rounded-none", "transform-none");
                    navbar.classList.remove("absolute", "top-6", "rounded-full", "shadow-lg");
                } else {
                    navbar.classList.remove("sticky", "top-0", "shadow-md", "rounded-none");
                    navbar.classList.add("absolute", "top-6", "rounded-full", "shadow-lg");
                }
            });

            // Tambahkan event listener untuk perubahan ukuran layar
            window.addEventListener("resize", updateNavbarRoundedClass);
        });
    </script>

</body>

</html>
