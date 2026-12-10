@php
    $user = auth()->user();
    $isAdmin = $user?->isAdmin() ?? false;
    $homeRoute = $isAdmin ? route('admin.dashboard') : route('cats.index');
@endphp

<nav class="navbar navbar-expand-sm navbar-dark bg-feline sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ $homeRoute }}">
            <i class="bi bi-balloon-heart"></i> FELINE
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Buka menu navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto">
                @if ($isAdmin)
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Beranda</a>
                    </li>
                @endif
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('cats.*') ? 'active' : '' }}" href="{{ route('cats.index') }}">Koleksi Kucing</a>
                </li>
                @if ($isAdmin)
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.cats.create') ? 'active' : '' }}" href="{{ route('admin.cats.create') }}">Tambah</a>
                    </li>
                @endif
            </ul>

            <div class="d-flex align-items-center gap-3">
                @if ($isAdmin)
                    <span class="badge text-bg-warning">Kurator</span>
                @else
                    <span class="badge text-bg-info">Pengunjung</span>
                @endif
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-light">
                        <i class="bi bi-box-arrow-right"></i> Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>
