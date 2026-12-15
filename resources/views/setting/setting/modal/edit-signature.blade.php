<div class="modal fade trx-modal" id="editSignatureModal" tabindex="-1" aria-labelledby="editSignatureModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editSignatureModalLabel">Update Signature</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="signature-pad" class="m-signature-pad">
                    <div class="m-signature-pad--body">
                        <canvas id="canvas" class="ui-signature-pad" width="450" height="150"></canvas>
                        <span class="message_error signature_error"></span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button id="clear" type="button" class="btn btn-sm btn-outline-secondary mr-auto">Clear</button>
                <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Cancel</button>
                <button id="btnSaveSignature" type="button" class="btn btn-sm trx-btn-primary">Save</button>
            </div>
        </div>
    </div>
</div>
