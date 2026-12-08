@if (site('whatsapp'))
<div class="float-actions">
    <a class="float-btn float-btn--wa" href="https://wa.me/{{ preg_replace('/\D/', '', site('whatsapp')) }}" target="_blank" rel="noopener" aria-label="Chat on WhatsApp"><i class="bi bi-whatsapp" aria-hidden="true"></i></a>
</div>
@endif
