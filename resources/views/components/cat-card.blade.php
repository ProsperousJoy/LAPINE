@props([
    'cat',
    'isAdmin' => false,
    'returnTo' => 'gallery',
])

<div class="card h-100 shadow-sm cat-card">
    <a href="{{ route('cats.show', $cat) }}">
        <img src="{{ $cat->thumbnailUrl() }}" class="card-img-top" alt="{{ $cat->name }}, {{ $cat->breed }}" loading="lazy">
    </a>
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-start">
            <h2 class="h5 card-title mb-1">
                <a href="{{ route('cats.show', $cat) }}" class="text-decoration-none text-dark">{{ $cat->name }}</a>
            </h2>
            <span class="badge {{ $cat->gender === 'Jantan' ? 'text-bg-primary' : 'text-bg-danger' }}">{{ $cat->gender }}</span>
        </div>
        <p class="card-text text-muted small mb-0">{{ $cat->breed }} &middot; {{ $cat->age }}</p>
    </div>

    @if ($isAdmin)
        <div class="card-footer bg-white d-flex justify-content-between">
            <a href="{{ route('admin.cats.edit', $cat) }}" class="btn btn-sm btn-outline-warning">
                <i class="bi bi-pencil"></i> Edit
            </a>
            <button type="button" class="btn btn-sm btn-outline-danger"
                data-delete-trigger
                data-delete-url="{{ route('admin.cats.destroy', $cat) }}"
                data-cat-name="{{ $cat->name }}"
                data-return-to="{{ $returnTo }}">
                <i class="bi bi-trash"></i> Hapus
            </button>
        </div>
    @endif
</div>
