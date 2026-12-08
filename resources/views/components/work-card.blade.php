@props(['item', 'size' => null, 'eager' => false])
@php($cat = $item->category?->slug)
<figure class="work-card {{ $size ? 'work-card--'.$size : '' }} {{ $cat === 'web' ? 'work-web' : '' }}" data-category="{{ $cat }}" @if ($cat !== 'web') style="--work-bg: url('{{ $item->thumbUrl() }}')" @endif>
    <button type="button" data-lightbox data-full="{{ $item->imageUrl() }}" data-title="{{ $item->title }}" aria-label="View {{ $item->title }}">
        <img src="{{ $item->thumbUrl() }}" alt="{{ $item->altText() }}" @if ($item->width) width="{{ $item->width }}" height="{{ $item->height }}" @endif loading="{{ $eager ? 'eager' : 'lazy' }}" decoding="async">
    </button>
    <figcaption class="work-card__label"><span>{{ $item->title }}</span><span class="text-muted">{{ $item->category?->name }}</span></figcaption>
</figure>
