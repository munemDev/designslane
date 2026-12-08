@props(['eyebrow' => null, 'index' => null, 'title', 'lead' => null, 'center' => false, 'id' => null])
<div {{ $attributes->class(['section-head', 'section-head--center' => $center]) }} data-reveal>
    <div>
        @if ($eyebrow)
            <p class="eyebrow">@if ($index)<span class="section-index">{{ $index }}</span>@endif{{ $eyebrow }}</p>
        @endif
        <h2 class="display-title text-balance" @if ($id) id="{{ $id }}" @endif>{!! $title !!}</h2>
    </div>
    @if ($lead)
        <p class="lead-text text-pretty">{{ $lead }}</p>
    @endif
    {{ $slot }}
</div>
