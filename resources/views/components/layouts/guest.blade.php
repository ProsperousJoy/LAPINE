@props(['title' => null])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <x-head :title="$title" />
</head>
<body>
    <x-deco />
    <main class="guest-main">
        <div class="container">
            {{ $slot }}
        </div>
    </main>

    <x-crt />
</body>
</html>
