<x-layouts.guest title="Halaman nggak ketemu">
    <div class="card shadow mx-auto text-center p-5" style="max-width: 480px">
        <h1 class="display-1 fw-bold text-feline">404</h1>
        <h2 class="h4">Halaman nggak ketemu</h2>
        <p class="text-muted">Halaman yang kamu cari kayaknya udah pindah atau nggak ada nih.</p>
        @auth
            <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('cats.index') }}" class="btn btn-feline">Balik ke Galeri</a>
        @else
            <a href="{{ route('login') }}" class="btn btn-feline">Ke Halaman Login</a>
        @endauth
    </div>
</x-layouts.guest>
