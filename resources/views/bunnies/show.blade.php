<x-layouts.app :title="$bunny->name">
    <p><a href="{{ route('bunnies.index') }}" class="pixel">&larr; Balik ke koleksi</a></p>

    <div class="detail">
        <div class="pixel-box card still" style="padding:1rem">
            <div class="tube">
                <img src="{{ $bunny->imageUrl() }}" alt="{{ $bunny->name }}, kelinci {{ $bunny->breed }}">
            </div>
            @if ($bunny->credit)
                <p class="credit">{{ $bunny->credit }}</p>
            @endif
        </div>
        <div class="pixel-box hero">
            <h1>{{ $bunny->name }}</h1>
            <table class="facts">
                <tr><th>Ras</th><td>{{ $bunny->breed }}</td></tr>
                <tr><th>Umur</th><td>{{ $bunny->age }}</td></tr>
                <tr><th>Kelamin</th><td>{{ $bunny->gender }}</td></tr>
            </table>
            <h2>Catatan</h2>
            <p>{{ $bunny->description }}</p>
            <x-pixel-row :items="['carrot', 'heart', 'carrot']" class="left" />
        </div>
    </div>
</x-layouts.app>
