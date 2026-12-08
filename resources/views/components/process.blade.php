@props(['steps'])
<ol class="process" style="--steps: {{ min(count($steps), 5) }}">
    @foreach ($steps as $i => $step)
        <li class="process__step" data-reveal data-reveal-delay="{{ $i * 80 }}">
            @if (! empty($step['icon']))<img src="{{ asset(ltrim($step['icon'], '/')) }}" alt="" width="48" height="48" loading="lazy">@endif
            <h3>{{ $step['title'] }}</h3>
            <p>{{ $step['text'] }}</p>
        </li>
    @endforeach
</ol>
