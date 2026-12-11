@props(['bunny', 'number' => null])

<a href="{{ route('bunnies.show', $bunny) }}" class="pixel-box card">
    @if ($number)
        <span class="card-no pixel">#{{ str_pad($number, 2, '0', STR_PAD_LEFT) }}</span>
    @endif
    <div class="tube">
        <img src="{{ $bunny->imageUrl() }}" alt="{{ $bunny->name }}, kelinci {{ $bunny->breed }}" loading="lazy">
    </div>
    <h2>{{ $bunny->name }}</h2>
    <p class="muted small" style="margin:0">{{ $bunny->breed }} · {{ $bunny->age }} · {{ $bunny->gender }}</p>
</a>
