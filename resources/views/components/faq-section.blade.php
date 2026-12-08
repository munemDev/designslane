@props(['faqs', 'title' => 'Frequently asked <em>questions</em>', 'lead' => 'Here are some common questions clients ask before starting their design project with us.', 'class' => ''])
@if ($faqs->isNotEmpty())
    @php([$left, $right] = $faqs->count() > 4 ? $faqs->split(2)->pad(2, collect())->all() : [$faqs, collect()])
    <section class="section {{ $class }}" aria-labelledby="faq-title">
        <div class="container">
            <x-section-head eyebrow="FAQs" :title="$title" :lead="$lead" id="faq-title" />
            <div class="row g-3">
                <div class="{{ $right->isNotEmpty() ? 'col-lg-6' : 'col-lg-9 mx-auto' }}" data-reveal><x-faq :faqs="$left" id="faq-a" /></div>
                @if ($right->isNotEmpty())
                    <div class="col-lg-6" data-reveal data-reveal-delay="100"><x-faq :faqs="$right" id="faq-b" /></div>
                @endif
            </div>
        </div>
    </section>
@endif
