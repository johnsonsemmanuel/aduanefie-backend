<div class="modal fade" id="new-dynamic-submit-model" tabindex="-1" role="dialog" aria-labelledby="toggle-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered status-warning-modal" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="{{ translate('messages.Close') }}">
                    <span aria-hidden="true" class="tio-clear"></span>
                </button>
            </div>
            <div class="modal-body pb-5 pt-0">
                <div class="max-349 mx-auto mb-20">
                    <div class="text-center">
                        <img id="image-src" class="mb-20" alt="">
                        <h5 class="modal-title" id="toggle-title"></h5>
                    </div>
                    <div class="text-center" id="toggle-message">
                        <h3 id="modal-title"></h3>
                        <div id="modal-text"></div>
                    </div>
                    <div class="mb-4 d-none" id="note-data">
                        <label class="sr-only" for="get-text-note">{{ translate('your_note_here') }}</label>
                        <textarea class="form-control" placeholder="{{ translate('your_note_here') }}" id="get-text-note" cols="5"></textarea>
                    </div>
                    <div class="btn--container justify-content-center">
                        <div id="hide-buttons">
                            <div class="d-flex justify-content-center flex-wrap gap-3">
                                <button data-dismiss="modal" id="cancel_btn_text" class="btn btn--cancel min-w-120">{{ translate('Not_Now') }}</button>
                                <button type="button" id="new-dynamic-ok-button" class="btn btn-primary confirm-model min-w-120">{{ translate('Yes') }}</button>
                            </div>
                        </div>
                        <button data-dismiss="modal" type="button" id="new-dynamic-ok-button-show" class="btn btn--primary d-none min-w-120">{{ translate('Okay') }}</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
