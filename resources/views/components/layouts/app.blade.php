@props(['title' => null])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <x-head :title="$title" />
</head>
<body>
    <x-deco />
    <x-navbar />

    <main>
        <div class="container">
            <x-flash-status />
            {{ $slot }}
        </div>
    </main>

    <footer>
        <x-pixel-row />
        <div class="container">
            <span class="pixel">LAPINE</span>
            <span>Galeri kelinci santai.</span>
        </div>
    </footer>

    <x-crt />
</body>
</html>
