<x-layouts.app title="Beranda Kurator">
    <div class="row g-3 mb-4">
        <div class="col-md-8">
            <div class="card h-100">
                <div class="card-body">
                    <h1 class="h3">Arsip FELINE</h1>
                    <p class="text-muted mb-0">Kelola koleksi kucing yang tampil di galeri.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 text-bg-dark">
                <div class="card-body">
                    <div class="small text-uppercase">Total Kucing</div>
                    <div class="display-6 fw-bold">{{ $totalCats }}</div>
                    <a href="{{ route('admin.cats.create') }}" class="btn btn-sm btn-feline mt-2"><i class="bi bi-plus-lg"></i> Tambah Kucing</a>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h5 mb-0">Terbaru</h2>
        @if ($totalCats > 0)
            <a href="{{ route('cats.index') }}">Lihat Semua &rarr;</a>
        @endif
    </div>

    @if ($recentCats->isEmpty())
        <x-empty-state :is-admin="true" />
    @else
        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4">
            @foreach ($recentCats as $cat)
                <div class="col">
                    <x-cat-card :cat="$cat" :is-admin="true" return-to="dashboard" />
                </div>
            @endforeach
        </div>
    @endif
</x-layouts.app>
