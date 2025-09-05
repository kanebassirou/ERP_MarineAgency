<div class="modal fade" id="contractModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="contractModalTitle">Nouveau contrat</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <form id="contractForm">
                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label">Employé</label>
                        <select name="employee_id" class="form-select" required>
                            <option value="">-- Sélectionner un employé --</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Type de contrat</label>
                        <select name="contract_type_id" class="form-select" required>
                            <option value="">-- Sélectionner un type de contrat --</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Salaire</label>
                        <input type="number" name="salaire" class="form-control" step="0.01" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Date début</label>
                            <input type="date" name="date_debut" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Date fin</label>
                            <input type="date" name="date_fin" class="form-control">
                        </div>
                    </div>

                    <div class="form-check form-switch mb-3">
                        <input type="checkbox" name="actif" class="form-check-input" checked>
                        <label class="form-check-label">Contrat actif</label>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-save me-2"></i> Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
