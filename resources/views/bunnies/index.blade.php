<x-layouts.app title="Koleksi Kelinci">
    <section class="pixel-box hero hero-scene">
        <div>
            <p class="eyebrow pixel">Galeri kelinci</p>
            <h1>Koleksi Kelinci</h1>
            <p class="muted" style="margin:0">
                {{ $bunnies->total() > 0 ? $bunnies->total().' kelinci lagi nongkrong di galeri. Klik salah satu untuk kenalan.' : 'Belum ada kelinci di galeri.' }}
            </p>
        </div>
        <div class="meadow" aria-hidden="true">
            <x-pixel-row :items="['kopi', 'carrot', 'mochi', 'heart', 'jahe']" />
        </div>
    </section>

    @if ($bunnies->isEmpty())
        <x-empty-state />
    @else
        <div class="grid">
            @foreach ($bunnies as $bunny)
                <x-bunny-card :bunny="$bunny" :number="$bunnies->firstItem() + $loop->index" />
            @endforeach
        </div>

        @if ($bunnies->hasPages())
            <div class="pager">
                @if ($bunnies->previousPageUrl())<a class="btn ghost" href="{{ $bunnies->previousPageUrl() }}">&larr; Sebelumnya</a>@endif
                @if ($bunnies->nextPageUrl())<a class="btn ghost" href="{{ $bunnies->nextPageUrl() }}">Berikutnya &rarr;</a>@endif
            </div>
        @endif
    @endif
</x-layouts.app>
