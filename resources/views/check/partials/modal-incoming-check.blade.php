<div class="modal fade" id="IncomingCheckModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h5 class="modal-title">
                    <i class="fa-duotone fa-file-contract me-2"></i>
                    <span id="contractTypeModalTitle" class="text-white">{{ __('Nouveau Cheque Entrant') }}</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="" action="{{ route('incoming.check.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">{{ __('Nom') }} <span class="text-danger">*</span></label>
                        <input type="text" id="contract-type" name="nom" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">{{ __('Jours de congé annuel') }} <span class="text-danger">*</span></label>
                        <input type="number" name="jours_conges_annuels" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">{{ __('Description') }}</label>
                        <textarea name="description" class="form-control"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Annuler') }}</button>
                    <button type="submit" class="btn btn-primary">{{ __('Enregistrer') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal de confirmation suppression -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-danger">
                    <i class="fa-duotone fa-exclamation-triangle me-2"></i>{{ __('Confirmer la suppression') }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p id="deleteMessage">{{ __('Êtes-vous sûr de vouloir supprimer cet élément ?') }}</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Annuler') }}</button>
                <button type="button" class="btn btn-danger" id="confirmDelete">{{ __('Supprimer') }}</button>
            </div>
        </div>
    </div>
</div>



