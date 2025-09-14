<div class="modal fade" id="employeeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="employeeModalTitle">Nouvel employé</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <form id="employeeForm">
                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label">Matricule</label>
                        <input type="text" name="matricule" class="form-control" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nom</label>
                            <input type="text" name="nom" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Prénom</label>
                            <input type="text" name="prenom" class="form-control" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Téléphone</label>
                        <input type="text" name="telephone" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Date de naissance</label>
                        <input type="date" name="date_naissance" class="form-control">
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Date de départ</label>
                            <input type="date" name="date_depart" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Date d'arrivée</label>
                            <input type="date" name="date_arrivee" class="form-control" required>
                        </div>
                    </div>



                    <div class="mb-3">
                        <label class="form-label">Salaire de base (FCFA)</label>
                        <input type="number" name="salaire_base" class="form-control" step="0.01">
                    </div>

                    <div class="form-check form-switch mb-3">
                        <input type="checkbox" name="statut" class="form-check-input" checked>
                        <label class="form-check-label">Employé actif</label>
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
