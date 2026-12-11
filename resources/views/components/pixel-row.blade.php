@props(['items' => ['mochi', 'carrot', 'kopi', 'heart', 'abu', 'star', 'jahe', 'carrot', 'oreo', 'heart', 'sakura']])

{{-- decorative row of hopping pixel sprites --}}
<div {{ $attributes->merge(['class' => 'pixel-row']) }} aria-hidden="true">
    @foreach ($items as $i => $sprite)
        <img src="{{ asset('images/pixel/'.$sprite.'.svg') }}" alt="" style="--i: {{ $i }}" class="{{ in_array($sprite, ['carrot', 'heart', 'star']) ? 'tiny' : '' }}">
    @endforeach
</div>
