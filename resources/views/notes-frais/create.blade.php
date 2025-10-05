@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- En-tête -->
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('notes-frais.index') }}">Notes de frais</a>
                    </li>
                    <li class="breadcrumb-item active">Nouvelle note</li>
                </ol>
            </nav>
            
            <h1 class="h3 mb-0 text-gray-800">
                <i class="bi bi-plus-circle me-2 text-primary"></i>
                Nouvelle Note de Frais
            </h1>
            <p class="text-muted">Créez une nouvelle note de frais avec plusieurs dépenses</p>
        </div>
    </div>

    <form action="{{ route('notes-frais.store') }}" method="POST" enctype="multipart/form-data" id="notefraisForm">
        @csrf
        
        <div class="row">
            <!-- Formulaire principal -->
            <div class="col-lg-8">
                <!-- Informations générales -->
                <div class="card shadow mb-4">
                    <div class="card-header bg-primary text-white">
                        <h6 class="m-0 font-weight-bold">
                            <i class="bi bi-info-circle me-2"></i>
                            Informations générales
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="numero" class="form-label fw-bold">
                                    <i class="bi bi-hash me-1"></i>Numéro
                                </label>
                                <input type="text" class="form-control bg-light" id="numero" 
                                       value="{{ $numero }}" readonly>
                                <small class="text-muted">Généré automatiquement</small>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="date" class="form-label fw-bold">
                                    <i class="bi bi-calendar me-1"></i>Date <span class="text-danger">*</span>
                                </label>
                                <input type="date" class="form-control @error('date') is-invalid @enderror" 
                                       id="date" name="date" value="{{ old('date', date('Y-m-d')) }}" required>
                                @error('date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="employe_id" class="form-label fw-bold">
                                    <i class="bi bi-person me-1"></i>Employé <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('employe_id') is-invalid @enderror" 
                                        id="employe_id" name="employe_id" required>
                                    <option value="">Sélectionner un employé</option>
                                    @foreach($employes as $employe)
                                        <option value="{{ $employe->id }}" {{ old('employe_id') == $employe->id ? 'selected' : '' }}>
                                            {{ $employe->nom_complet }} ({{ $employe->numero_employe }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('employe_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="mt-2">
                                    <a href="{{ route('employes.create') }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-plus me-1"></i>Ajouter un employé
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="objet" class="form-label fw-bold">
                                <i class="bi bi-journal-text me-1"></i>Objet de la note de frais
                            </label>
                            <input type="text" class="form-control @error('objet') is-invalid @enderror" 
                                   id="objet" name="objet" value="{{ old('objet') }}"
                                   placeholder="Ex: Déplacement client Paris, Formation Laravel...">
                            @error('objet')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Dépenses -->
                <div class="card shadow mb-4">
                    <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold">
                            <i class="bi bi-list-check me-2"></i>
                            Dépenses <span class="text-warning">*</span>
                        </h6>
                        <button type="button" class="btn btn-light btn-sm" id="ajouterDepense">
                            <i class="bi bi-plus-circle me-1"></i>Ajouter une dépense
                        </button>
                    </div>
                    <div class="card-body">
                        <div id="depensesContainer">
                            <!-- Les dépenses seront ajoutées ici dynamiquement -->
                        </div>
                        
                        <!-- Template de dépense (caché) -->
                        <div id="depenseTemplate" style="display: none;">
                            <div class="depense-item card border-secondary mb-3">
                                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                    <strong>Dépense <span class="depense-numero">1</span></strong>
                                    <button type="button" class="btn btn-sm btn-outline-danger supprimerDepense">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-bold">Type de dépense *</label>
                                            <select class="form-select" name="depenses[INDEX][type_depense_id]" required>
                                                <option value="">Sélectionner</option>
                                                @foreach($typesDepenses as $type)
                                                    <option value="{{ $type->id }}" 
                                                            data-tva-obligatoire="{{ $type->avec_tva_obligatoire }}"
                                                            data-taux-defaut="{{ $type->taux_tva_defaut }}"
                                                            data-plafond="{{ $type->plafond_montant }}"
                                                            data-justificatif-obligatoire="{{ $type->justificatif_obligatoire }}">
                                                        {{ $type->nom }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <div class="mt-1">
                                                <a href="{{ route('types-depenses.create') }}" class="btn btn-sm btn-outline-success">
                                                    <i class="bi bi-plus me-1"></i>Nouveau type
                                                </a>
                                            </div>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-bold">Date de la dépense *</label>
                                            <input type="date" class="form-control" name="depenses[INDEX][date_depense]" 
                                                   value="{{ date('Y-m-d') }}" required>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Description *</label>
                                        <textarea class="form-control" name="depenses[INDEX][description]" rows="2" 
                                                  placeholder="Décrivez la dépense..." required></textarea>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label fw-bold">Montant HT * (€)</label>
                                            <input type="number" step="0.01" min="0" class="form-control montant-ht" 
                                                   name="depenses[INDEX][montant_ht]" required>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <div class="form-check mt-4">
                                                <input class="form-check-input avec-tva-checkbox" type="checkbox" 
                                                       name="depenses[INDEX][avec_tva]" value="1">
                                                <label class="form-check-label fw-bold">
                                                    Avec TVA
                                                </label>
                                            </div>
                                            <div class="tva-section" style="display: none;">
                                                <label class="form-label">Taux TVA (%)</label>
                                                <input type="number" step="0.01" min="0" max="100" 
                                                       class="form-control taux-tva" name="depenses[INDEX][taux_tva]" value="20">
                                            </div>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label fw-bold">Montant TTC (€)</label>
                                            <input type="text" class="form-control bg-light montant-ttc" readonly>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-bold">Moyen de paiement *</label>
                                            <select class="form-select" name="depenses[INDEX][moyen_paiement]" required>
                                                <option value="">Sélectionner</option>
                                                <option value="especes">Espèces</option>
                                                <option value="carte_bancaire">Carte bancaire</option>
                                                <option value="virement">Virement</option>
                                                <option value="cheque">Chèque</option>
                                                <option value="autre">Autre</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-bold">Justificatif</label>
                                            <input type="file" class="form-control justificatif-input" 
                                                   name="depenses[INDEX][justificatif]" 
                                                   accept=".pdf,.jpg,.jpeg,.png">
                                            <small class="text-muted">PDF, JPG, PNG (max 5 Mo)</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Totaux -->
                        <div class="card border-primary mt-4">
                            <div class="card-header bg-primary text-white">
                                <h6 class="m-0">
                                    <i class="bi bi-calculator me-2"></i>Totaux
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row text-center">
                                    <div class="col-md-4">
                                        <h6 class="text-muted">Total HT</h6>
                                        <h4 class="text-success" id="totalHT">0,00 €</h4>
                                    </div>
                                    <div class="col-md-4">
                                        <h6 class="text-muted">Total TVA</h6>
                                        <h4 class="text-warning" id="totalTVA">0,00 €</h4>
                                    </div>
                                    <div class="col-md-4">
                                        <h6 class="text-muted">Total TTC</h6>
                                        <h3 class="text-primary" id="totalTTC">0,00 €</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Boutons d'action -->
                <div class="card shadow">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('notes-frais.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left me-1"></i>Annuler
                            </a>
                            <div>
                                <button type="submit" name="action" value="save" class="btn btn-success me-2">
                                    <i class="bi bi-save me-1"></i>Enregistrer en brouillon
                                </button>
                                <button type="submit" name="action" value="submit" class="btn btn-primary">
                                    <i class="bi bi-send me-1"></i>Enregistrer et soumettre
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Raccourcis -->
                <div class="card shadow mb-4">
                    <div class="card-header bg-warning text-dark">
                        <h6 class="m-0 font-weight-bold">
                            <i class="bi bi-lightning me-2"></i>Raccourcis
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="{{ route('employes.create') }}" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-person-plus me-1"></i>Ajouter un employé
                            </a>
                            <a href="{{ route('types-depenses.create') }}" class="btn btn-outline-success btn-sm">
                                <i class="bi bi-tag-fill me-1"></i>Ajouter un type de dépense
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Guide -->
                <div class="card shadow mb-4">
                    <div class="card-header bg-info text-white">
                        <h6 class="m-0 font-weight-bold">
                            <i class="bi bi-question-circle me-2"></i>Guide d'utilisation
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="small">
                            <div class="mb-3">
                                <h6 class="text-primary">Étapes :</h6>
                                <ol class="ps-3">
                                    <li>Sélectionnez l'employé concerné</li>
                                    <li>Ajoutez une ou plusieurs dépenses</li>
                                    <li>Remplissez les détails de chaque dépense</li>
                                    <li>Ajoutez les justificatifs</li>
                                    <li>Vérifiez les totaux</li>
                                    <li>Enregistrez ou soumettez</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Statuts -->
                <div class="card shadow">
                    <div class="card-header bg-secondary text-white">
                        <h6 class="m-0 font-weight-bold">
                            <i class="bi bi-info-circle me-2"></i>Statuts des notes
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="small">
                            <div class="mb-2">
                                <span class="badge bg-secondary me-2">Brouillon</span>
                                <span class="text-muted">En cours de création</span>
                            </div>
                            <div class="mb-2">
                                <span class="badge bg-warning me-2">Soumise</span>
                                <span class="text-muted">En attente de validation</span>
                            </div>
                            <div class="mb-2">
                                <span class="badge bg-success me-2">Validée</span>
                                <span class="text-muted">Approuvée pour remboursement</span>
                            </div>
                            <div class="mb-2">
                                <span class="badge bg-danger me-2">Refusée</span>
                                <span class="text-muted">Non approuvée</span>
                            </div>
                            <div class="mb-2">
                                <span class="badge bg-primary me-2">Remboursée</span>
                                <span class="text-muted">Remboursement effectué</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- JavaScript pour la gestion dynamique -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    let depenseIndex = 0;

    // Ajouter la première dépense au chargement
    ajouterDepense();

    // Bouton ajouter dépense
    document.getElementById('ajouterDepense').addEventListener('click', ajouterDepense);

    function ajouterDepense() {
        const container = document.getElementById('depensesContainer');
        const template = document.getElementById('depenseTemplate');
        const clone = template.cloneNode(true);
        
        clone.style.display = 'block';
        clone.id = 'depense-' + depenseIndex;
        
        // Remplacer INDEX par l'index actuel
        clone.innerHTML = clone.innerHTML.replace(/INDEX/g, depenseIndex);
        clone.querySelector('.depense-numero').textContent = depenseIndex + 1;
        
        container.appendChild(clone);
        
        // Ajouter les événements pour cette dépense
        ajouterEvenementsDepense(clone, depenseIndex);
        
        depenseIndex++;
        mettreAJourTotaux();
    }

    function ajouterEvenementsDepense(depenseElement, index) {
        // Bouton supprimer
        const btnSupprimer = depenseElement.querySelector('.supprimerDepense');
        btnSupprimer.addEventListener('click', function() {
            if (document.querySelectorAll('.depense-item').length > 1) {
                depenseElement.remove();
                mettreAJourTotaux();
                mettreAJourNumerosDepenses();
            } else {
                alert('Vous devez avoir au moins une dépense.');
            }
        });

        // Calculs automatiques
        const montantHT = depenseElement.querySelector('.montant-ht');
        const avecTVA = depenseElement.querySelector('.avec-tva-checkbox');
        const tauxTVA = depenseElement.querySelector('.taux-tva');
        const montantTTC = depenseElement.querySelector('.montant-ttc');
        const tvaSection = depenseElement.querySelector('.tva-section');

        // Gestion de la TVA
        avecTVA.addEventListener('change', function() {
            if (this.checked) {
                tvaSection.style.display = 'block';
            } else {
                tvaSection.style.display = 'none';
            }
            calculerTTCDepense(depenseElement);
        });

        // Calculs montants
        montantHT.addEventListener('input', () => calculerTTCDepense(depenseElement));
        tauxTVA.addEventListener('input', () => calculerTTCDepense(depenseElement));

        // Gestion des types de dépenses
        const selectType = depenseElement.querySelector('select[name*="type_depense_id"]');
        selectType.addEventListener('change', function() {
            const option = this.options[this.selectedIndex];
            if (option.value) {
                // TVA obligatoire
                if (option.dataset.tvaObligatoire === '1') {
                    avecTVA.checked = true;
                    avecTVA.disabled = true;
                    tvaSection.style.display = 'block';
                } else {
                    avecTVA.disabled = false;
                }

                // Taux par défaut
                if (option.dataset.tauxDefaut) {
                    tauxTVA.value = option.dataset.tauxDefaut;
                }

                // Justificatif obligatoire
                const justificatifInput = depenseElement.querySelector('.justificatif-input');
                if (option.dataset.justificatifObligatoire === '1') {
                    justificatifInput.required = true;
                    justificatifInput.parentElement.querySelector('label').innerHTML += ' <span class="text-danger">*</span>';
                }

                calculerTTCDepense(depenseElement);
            }
        });
    }

    function calculerTTCDepense(depenseElement) {
        const montantHT = parseFloat(depenseElement.querySelector('.montant-ht').value) || 0;
        const avecTVA = depenseElement.querySelector('.avec-tva-checkbox').checked;
        const tauxTVA = parseFloat(depenseElement.querySelector('.taux-tva').value) || 0;
        
        let montantTTC = montantHT;
        if (avecTVA) {
            montantTTC = montantHT + (montantHT * tauxTVA / 100);
        }
        
        depenseElement.querySelector('.montant-ttc').value = montantTTC.toFixed(2);
        mettreAJourTotaux();
    }

    function mettreAJourTotaux() {
        let totalHT = 0;
        let totalTVA = 0;
        let totalTTC = 0;

        document.querySelectorAll('.depense-item').forEach(function(depense) {
            const montantHT = parseFloat(depense.querySelector('.montant-ht').value) || 0;
            const montantTTC = parseFloat(depense.querySelector('.montant-ttc').value) || 0;
            const montantTVADepense = montantTTC - montantHT;

            totalHT += montantHT;
            totalTVA += montantTVADepense;
            totalTTC += montantTTC;
        });

        document.getElementById('totalHT').textContent = totalHT.toFixed(2).replace('.', ',') + ' €';
        document.getElementById('totalTVA').textContent = totalTVA.toFixed(2).replace('.', ',') + ' €';
        document.getElementById('totalTTC').textContent = totalTTC.toFixed(2).replace('.', ',') + ' €';
    }

    function mettreAJourNumerosDepenses() {
        document.querySelectorAll('.depense-item').forEach(function(depense, index) {
            depense.querySelector('.depense-numero').textContent = index + 1;
        });
    }

    // Validation du formulaire
    document.getElementById('notefraisForm').addEventListener('submit', function(e) {
        const depenses = document.querySelectorAll('.depense-item');
        if (depenses.length === 0) {
            e.preventDefault();
            alert('Vous devez ajouter au moins une dépense.');
            return false;
        }

        // Vérifier que tous les champs obligatoires sont remplis
        let erreur = false;
        depenses.forEach(function(depense) {
            const champs = depense.querySelectorAll('input[required], select[required], textarea[required]');
            champs.forEach(function(champ) {
                if (!champ.value.trim()) {
                    champ.classList.add('is-invalid');
                    erreur = true;
                } else {
                    champ.classList.remove('is-invalid');
                }
            });
        });

        if (erreur) {
            e.preventDefault();
            alert('Veuillez remplir tous les champs obligatoires.');
            return false;
        }
    });
});
</script>

<style>
.card {
    box-shadow: 0 0.15rem 1.75rem 0 rgba(33, 40, 50, 0.15);
    border: 1px solid #e3e6f0;
}

.form-label {
    color: #5a5c69;
    font-weight: 600;
}

.input-group-text {
    background-color: #f8f9fc;
    border-color: #d1d3e2;
    color: #6e707e;
}

.btn {
    font-weight: 600;
}

.text-danger {
    color: #e74a3b !important;
}

.depense-item {
    animation: slideIn 0.3s ease-in-out;
}

@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.is-invalid {
    border-color: #e74a3b;
}
</style>
@endsection