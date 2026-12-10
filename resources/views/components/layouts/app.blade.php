@props(['title' => null])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ? $title.' — FELINE' : 'FELINE' }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">
    <x-navbar />

    <main class="flex-grow-1 py-4">
        <div class="container">
            <x-flash-status />
            {{ $slot }}
        </div>
    </main>

    <footer class="border-top bg-white py-3 small text-muted">
        <div class="container d-flex justify-content-between">
            <span><i class="bi bi-github"></i> FELINE</span>
            <span><i class="bi bi-heart-fill text-danger"></i> Galeri kucing santai.</span>
        </div>
    </footer>

    @if (auth()->user()?->isAdmin())
        <x-delete-modal />
    @endif

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
