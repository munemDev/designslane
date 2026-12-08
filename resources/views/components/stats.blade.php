@props(['stats'])
@if ($stats->isNotEmpty())
<div class="stats-band">
    @foreach ($stats as $i => $s)
        <div class="stat" data-reveal data-reveal-delay="{{ $i * 80 }}">
            <span class="stat__value"><span data-count="{{ $s->value }}">{{ number_format($s->value) }}</span><sup>{{ $s->suffix }}</sup></span>
            <span class="stat__label">{{ $s->label }}</span>
        </div>
    @endforeach
</div>
@endif
