{{--
    "Start now" order form. One popup per page: resources/js/modules/order.js fills in the chosen package.
    Posts to /leads (type "package"), so orders appear under Leads with the usual email alerts. No payment is taken.
--}}
<div class="modal fade order-modal" id="orderModal" tabindex="-1" aria-labelledby="orderModalTitle" aria-hidden="true" data-order-modal>
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <button type="button" class="btn-close order-modal__close" data-bs-dismiss="modal" aria-label="Close"></button>
            <div data-order-body>
                <h2 class="order-modal__title" id="orderModalTitle">Start your <em>order</em></h2>
                <p class="order-modal__package"><span data-order-name></span><strong data-order-price></strong></p>
                <form method="POST" action="{{ route('leads.store') }}" class="needs-validation" novalidate data-ajax-form data-order-form>
                    @csrf
                    <input type="hidden" name="type" value="package">
                    <input type="hidden" name="package_slug" value="">
                    <input type="hidden" name="source_url" value="{{ url()->current() }}">
                    <input type="hidden" name="utm" value="">
                    <input type="hidden" name="_started" value="{{ encrypt(now()->timestamp) }}">
                    <div class="hp-field" aria-hidden="true">
                        <label for="order-website">Website</label>
                        <input type="text" id="order-website" name="website" tabindex="-1" autocomplete="off">
                    </div>
                    <div data-form-alert role="status" aria-live="polite" tabindex="-1" class="alert-inline mb-3" hidden></div>
                    <div class="mb-3">
                        <label class="form-label" for="order-name">Full name <span aria-hidden="true">*</span></label>
                        <input class="form-control" id="order-name" name="name" required minlength="2" maxlength="120" autocomplete="name" placeholder="Your name">
                        <div class="invalid-feedback" data-error-for="name">Please enter your name.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="order-email">Email <span aria-hidden="true">*</span></label>
                        <input class="form-control" type="email" id="order-email" name="email" required maxlength="190" autocomplete="email" placeholder="you@company.com">
                        <div class="invalid-feedback" data-error-for="email">Please enter a valid email.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="order-phone">Phone / WhatsApp <span aria-hidden="true">*</span></label>
                        <input class="form-control" type="tel" id="order-phone" name="phone" required maxlength="40" autocomplete="tel" placeholder="+1 555 000 0000" pattern="[0-9+\(\)\-.\s]{6,40}">
                        <div class="invalid-feedback" data-error-for="phone">Please enter a phone number.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="order-message">Project details (optional)</label>
                        <textarea class="form-control" id="order-message" name="message" rows="3" maxlength="5000" placeholder="Business name, style, timeline…"></textarea>
                        <div class="invalid-feedback" data-error-for="message"></div>
                    </div>
                    <div class="text-danger small mb-2" data-error-for="package_slug"></div>
                    <button type="submit" class="btn btn-brand btn-lg w-100">Place order <i class="bi bi-arrow-right" aria-hidden="true"></i></button>
                    <p class="form-note mt-3 mb-0 text-center">No payment is taken now. See our <a href="{{ route('legal', 'privacy-policy') }}">privacy policy</a>.</p>
                </form>
            </div>
            <div class="order-modal__done" data-order-done tabindex="-1" hidden>
                <i class="bi bi-check-circle" aria-hidden="true"></i>
                <h2 class="order-modal__title">Order <em>received</em></h2>
                <p data-order-message></p>
                <button type="button" class="btn btn-brand" data-bs-dismiss="modal">Done</button>
            </div>
        </div>
    </div>
</div>
