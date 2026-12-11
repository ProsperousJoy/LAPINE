<x-layouts.guest title="Halaman nggak ketemu">
    <div class="narrow pixel-box hero" style="text-align:center">
        <img src="{{ asset('images/lapine.svg') }}" alt="" width="56" height="56" style="image-rendering:pixelated">
        <p class="big-code">404</p>
        <h2>Halaman nggak ketemu</h2>
        <p class="muted">Halaman yang kamu cari sudah pindah atau memang nggak ada.</p>
        <a href="{{ auth()->check() ? route('bunnies.index') : route('login') }}" class="btn">{{ auth()->check() ? 'Balik ke galeri' : 'Ke halaman login' }}</a>
    </div>
</x-layouts.guest>
