<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>@yield('title', 'EduFun')</title>

    @include('layout.bootstrap')
</head>
<body>

    {{-- NAVBAR selalu full width --}}
    @include('layout.header')

    {{-- KONTEN UTAMA --}}
    <main class="container my-4">
        @yield('konten')
    </main>

    {{-- FOOTER --}}
    @include('layout.footer')

    <script src="{{ asset('bootstrap-5.0.2-dist/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
