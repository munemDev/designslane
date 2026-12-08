{{--
    "Are you a new or existing business?" — opens when someone lands on the site and can only be
    closed by choosing one of the two answers (no close button, Esc or backdrop click). The answer
    is remembered and sent with the logo brief (business_stage). Without JavaScript nothing is shown.
--}}
<div class="modal fade stage-modal" id="stageModal" tabindex="-1" aria-labelledby="stageModalTitle" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false" data-stage-modal>
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <h2 class="stage-modal__title text-balance" id="stageModalTitle">Are you a <em>new</em> or <em>existing</em> business?</h2>
            <div class="stage-modal__options">
                <button type="button" class="stage-btn stage-btn--primary" data-stage="new">New Business</button>
                <button type="button" class="stage-btn stage-btn--outline" data-stage="existing">Existing Business</button>
            </div>
        </div>
    </div>
</div>
