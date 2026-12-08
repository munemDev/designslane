@props(['t'])
<article class="quote-card" data-review data-platform="{{ $t->platform }}">
    <div class="d-flex justify-content-between align-items-center">
        @if ($t->rating)<span class="rating-stars" aria-label="{{ $t->rating }} out of 5 stars">{{ str_repeat('★', $t->rating) }}</span>@endif
        @if ($t->platformLabel())<span class="tag">{{ $t->platformLabel() }}</span>@endif
    </div>
    <blockquote class="text-pretty">“{{ $t->body }}”</blockquote>
    <footer class="quote-card__author">
        <span class="quote-card__avatar" aria-hidden="true">
            @if ($t->avatar)<img src="{{ asset(ltrim($t->avatar, '/')) }}" alt="" loading="lazy" width="42" height="42">@else{{ $t->initials() }}@endif
        </span>
        <span>
            <span class="quote-card__name">{{ $t->author }}</span>
            <span class="quote-card__meta">{{ collect([$t->location, $t->review_date])->filter()->implode(' · ') ?: 'Verified review' }}</span>
        </span>
    </footer>
</article>
