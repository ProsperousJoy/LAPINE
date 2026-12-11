<x-layouts.guest title="Akses ditolak">
    <div class="narrow pixel-box hero" style="text-align:center">
        <img src="{{ asset('images/lapine.svg') }}" alt="" width="56" height="56" style="image-rendering:pixelated">
        <p class="big-code">403</p>
        <h2>Akses ditolak</h2>
        <p class="muted">Kamu nggak punya izin untuk membuka halaman ini.</p>
        <a href="{{ auth()->check() ? route('bunnies.index') : route('login') }}" class="btn">{{ auth()->check() ? 'Balik ke galeri' : 'Ke halaman login' }}</a>
    </div>
</x-layouts.guest>
