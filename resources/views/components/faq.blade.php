@props(['faqs', 'id' => 'faq'])
<div class="accordion faq" id="{{ $id }}">
    @foreach ($faqs as $i => $faq)
        <div class="accordion-item">
            <h3 class="accordion-header" id="{{ $id }}-h{{ $i }}">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#{{ $id }}-c{{ $i }}" aria-expanded="false" aria-controls="{{ $id }}-c{{ $i }}">{{ $faq->question }}</button>
            </h3>
            {{-- No data-bs-parent: each column/group opens independently --}}
            <div id="{{ $id }}-c{{ $i }}" class="accordion-collapse collapse" aria-labelledby="{{ $id }}-h{{ $i }}">
                <div class="accordion-body">{{ $faq->answer }}</div>
            </div>
        </div>
    @endforeach
</div>
