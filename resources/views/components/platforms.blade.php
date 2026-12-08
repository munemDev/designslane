@props(['platforms'])
<div class="platforms">
    @foreach ($platforms as $p)
        <a class="platform-pill" href="{{ $p->url }}" target="_blank" rel="noopener">
            <span class="platform-pill__icon" aria-hidden="true">{{ mb_substr($p->name, 0, 1) }}</span>
            <span><strong>{{ $p->name }}</strong><br><small>{{ $p->rating_label }}</small></span>
        </a>
    @endforeach
</div>
