@props(['t'])
<div class="video-card" data-video-card>
    <video preload="none" playsinline poster="{{ asset(ltrim($t->poster, '/')) }}" aria-label="Video testimonial from {{ $t->author }}">
        <source src="{{ asset(ltrim($t->video, '/')) }}" type="video/mp4">
    </video>
    <button type="button" class="video-card__play" data-video-play aria-label="Play testimonial from {{ $t->author }}"><i class="bi bi-play-fill" aria-hidden="true"></i></button>
    <div class="video-card__meta"><strong>{{ $t->author }}</strong><span class="small opacity-75">Client story</span></div>
</div>
