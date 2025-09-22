import './bootstrap';
import 'bootstrap-icons/font/bootstrap-icons.css';
// Variables globales
let depenseCount = 0;

// Initialisation quand le modal s'ouvre
document.getElementById('nouvelleNoteFraisModal').addEventListener('shown.bs.modal', function () {
    // Reset du compteur et du container
    depenseCount = 0;
    document.getElementById('depensesContainer').innerHTML = '';
    // Ajouter une première dépense
    ajouterDepense();
});

// Ajouter une dépense
function ajouterDepense() {
    depenseCount++;
    const container = document.getElementById('depensesContainer');
    
    const depenseHtml = `
        <div class="depense-item" data-index="${depenseCount}">
            <div class="depense-header">
                <h6 class="mb-0">Dépense #${depenseCount}</h6>
                ${depenseCount > 1 ? `<button type="button" class="btn btn-sm btn-light remove-depense" onclick="supprimerDepense(${depenseCount})"><i class="bi bi-trash"></i></button>` : ''}
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Type de Dépense *</label>
                    <select name="depenses[${depenseCount}][type_depense_id]" class="form-select type-depense" required onchange="changerTypeDepense(${depenseCount})">
                        <option value="">Sélectionner un type</option>
                        @foreach($typesDepenses as $type)
                            <option value="{{ $type->id }}" 
                                data-tva-obligatoire="{{ $type->avec_tva_obligatoire }}" 
                                data-taux-tva="{{ $type->taux_tva_defaut }}"
                                data-plafond="{{ $type->plafond_montant }}"
                                data-justificatif="{{ $type->justificatif_obligatoire }}">
                                {{ $type->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">Date de la dépense *</label>
                    <input type="date" name="depenses[${depenseCount}][date_depense]" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Description *</label>
                <textarea name="depenses[${depenseCount}][description]" class="form-control" rows="2" placeholder="Décrivez la dépense..." required></textarea>
            </div>
            
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Montant HT *</label>
                    <div class="input-group">
                        <input type="number" name="depenses[${depenseCount}][montant_ht]" class="form-control montant-ht" step="0.01" min="0" required onchange="calculerMontants(${depenseCount})">
                        <span class="input-group-text">€</span>
                    </div>
                    <div class="plafond-info-${depenseCount}" style="display: none;">
                        <small class="text-warning"></small>
                    </div>
                </div>
                
                <div class="col-md-4 mb-3 tva-section tva-section-${depenseCount}" style="display: none;">
                    <label class="form-label">TVA (%)</label>
                    <div class="input-group">
                        <input type="number" class="form-control taux-tva" name="depenses[${depenseCount}][taux_tva]" step="0.01" min="0" max="100" onchange="calculerMontants(${depenseCount})">
                        <span class="input-group-text">%</span>
                    </div>
                    <small class="text-muted">Montant TVA: <span class="montant-tva-${depenseCount}">0.00 €</span></small>
                    <input type="hidden" name="depenses[${depenseCount}][avec_tva]" class="avec-tva" value="0">
                </div>
                
                <div class="col-md-4 mb-3">
                    <label class="form-label">Montant TTC</label>
                    <div class="input-group">
                        <input type="number" class="form-control montant-ttc" readonly>
                        <span class="input-group-text">€</span>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Moyen de Paiement *</label>
                    <select name="depenses[${depenseCount}][moyen_paiement]" class="form-select" required>
                        <option value="">Sélectionner</option>
                        <option value="especes">Espèces</option>
                        <option value="carte_bancaire">Carte Bancaire</option>
                        <option value="virement">Virement</option>
                        <option value="cheque">Chèque</option>
                        <option value="autre">Autre</option>
                    </select>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">Justificatif <span class="justificatif-requis-${depenseCount}" style="display: none; color: red;">*</span></label>
                    <input type="file" name="depenses[${depenseCount}][justificatif]" class="form-control justificatif-input" accept=".pdf,.jpg,.jpeg,.png">
                    <small class="text-muted">PDF, JPG, PNG (Max: 5MB)</small>
                </div>
            </div>
        </div>
    `;
    
    container.insertAdjacentHTML('beforeend', depenseHtml);
}

// Changer le type de dépense
function changerTypeDepense(index) {
    const select = document.querySelector(`[name="depenses[${index}][type_depense_id]"]`);
    const selectedOption = select.options[select.selectedIndex];
    
    if (!selectedOption.value) return;
    
    const tvaObligatoire = selectedOption.dataset.tvaObligatoire === '1';
    const tauxTva = parseFloat(selectedOption.dataset.tauxTva) || 20;
    const plafond = selectedOption.dataset.plafond;
    const justificatifObligatoire = selectedOption.dataset.justificatif === '1';
    
    // Gestion TVA
    const tvaSection = document.querySelector(`.tva-section-${index}`);
    const tauxTvaInput = document.querySelector(`[name="depenses[${index}][taux_tva]"]`);
    const avecTvaInput = document.querySelector(`[name="depenses[${index}][avec_tva]"]`);
    
    if (tvaObligatoire) {
        tvaSection.style.display = 'block';
        tauxTvaInput.value = tauxTva;
        tauxTvaInput.required = true;
        avecTvaInput.value = '1';
    } else {
        tvaSection.style.display = 'block';
        tauxTvaInput.value = tauxTva;
        tauxTvaInput.required = false;
        avecTvaInput.value = '0';
    }
    
    // Gestion plafond
    const plafondInfo = document.querySelector(`.plafond-info-${index}`);
    if (plafond && plafond !== 'null') {
        plafondInfo.style.display = 'block';
        plafondInfo.querySelector('small').textContent = `Plafond maximum: ${plafond} €`;
    } else {
        plafondInfo.style.display = 'none';
    }
    
    // Gestion justificatif obligatoire
    const justificatifRequis = document.querySelector(`.justificatif-requis-${index}`);
    const justificatifInput = document.querySelector(`[name="depenses[${index}][justificatif]"]`);
    
    if (justificatifObligatoire) {
        justificatifRequis.style.display = 'inline';
        justificatifInput.required = true;
    } else {
        justificatifRequis.style.display = 'none';
        justificatifInput.required = false;
    }
    
    calculerMontants(index);
}

// Calculer les montants
function calculerMontants(index) {
    const montantHT = parseFloat(document.querySelector(`[name="depenses[${index}][montant_ht]"]`).value) || 0;
    const tauxTva = parseFloat(document.querySelector(`[name="depenses[${index}][taux_tva]"]`).value) || 0;
    const avecTva = document.querySelector(`[name="depenses[${index}][avec_tva]"]`).value === '1';
    
    let montantTVA = 0;
    if (tauxTva > 0) {
        montantTVA = montantHT * tauxTva / 100;
        // Mettre à jour le champ avec_tva si TVA > 0
        document.querySelector(`[name="depenses[${index}][avec_tva]"]`).value = '1';
    }
    
    const montantTTC = montantHT + montantTVA;
    
    // Mise à jour de l'affichage
    document.querySelector(`[name="depenses[${index}][montant_ht]"]`).closest('.depense-item').querySelector('.montant-ttc').value = montantTTC.toFixed(2);
    const montantTvaSpan = document.querySelector(`.montant-tva-${index}`);
    if (montantTvaSpan) {
        montantTvaSpan.textContent = montantTVA.toFixed(2) + ' €';
    }
    
    // Vérifier le plafond
    const select = document.querySelector(`[name="depenses[${index}][type_depense_id]"]`);
    if (select.selectedIndex > 0) {
        const selectedOption = select.options[select.selectedIndex];
        const plafond = parseFloat(selectedOption.dataset.plafond);
        
        if (plafond && montantTTC > plafond) {
            const plafondInfo = document.querySelector(`.plafond-info-${index} small`);
            if (plafondInfo) {
                plafondInfo.textContent = `⚠️ Montant supérieur au plafond (${plafond} €)`;
                plafondInfo.className = 'text-danger';
            }
        }
    }
    
    calculerTotaux();
}

// Calculer les totaux
function calculerTotaux() {
    let totalHT = 0;
    let totalTVA = 0;
    let totalTTC = 0;
    
    document.querySelectorAll('.depense-item').forEach((item) => {
        const montantHT = parseFloat(item.querySelector('.montant-ht').value) || 0;
        const montantTTC = parseFloat(item.querySelector('.montant-ttc').value) || 0;
        const montantTVAElement = item.querySelector('[class*="montant-tva-"]');
        const montantTVA = montantTVAElement ? parseFloat(montantTVAElement.textContent.replace(' €', '')) || 0 : 0;
        
        totalHT += montantHT;
        totalTVA += montantTVA;
        totalTTC += montantTTC;
    });
    
    document.getElementById('total-ht').textContent = totalHT.toFixed(2) + ' €';
    document.getElementById('total-tva').textContent = totalTVA.toFixed(2) + ' €';
    document.getElementById('total-ttc').textContent = totalTTC.toFixed(2) + ' €';
}

// Supprimer une dépense
function supprimerDepense(index) {
    if (confirm('Êtes-vous sûr de vouloir supprimer cette dépense ?')) {
        document.querySelector(`[data-index="${index}"]`).remove();
        calculerTotaux();
        
        // Renuméroter les dépenses
        document.querySelectorAll('.depense-item').forEach((item, newIndex) => {
            const actualIndex = newIndex + 1;
            item.querySelector('.depense-header h6').textContent = `Dépense #${actualIndex}`;
        });
    }
}

// Event listener pour ajouter une dépense
document.addEventListener('DOMContentLoaded', function() {
    const addBtn = document.getElementById('addDepense');
    if (addBtn) {
        addBtn.addEventListener('click', ajouterDepense);
    }
});

// Validation du formulaire
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('noteForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            const depenses = document.querySelectorAll('.depense-item');
            if (depenses.length === 0) {
                e.preventDefault();
                alert('Vous devez ajouter au moins une dépense.');
                return false;
            }
            
            // Vérifier que chaque dépense est complète
            let valid = true;
            depenses.forEach((depense) => {
                const required = depense.querySelectorAll('[required]');
                required.forEach(field => {
                    if (!field.value.trim()) {
                        valid = false;
                        field.classList.add('is-invalid');
                    } else {
                        field.classList.remove('is-invalid');
                    }
                });
            });
            
            if (!valid) {
                e.preventDefault();
                alert('Veuillez remplir tous les champs obligatoires.');
                return false;
            }
        });
    }
});

        // Données des employés et types de dépenses (normalement récupérées du serveur)
        const employes = [
            {id: 1, nom: 'Dupont Jean', poste: 'Directeur Commercial'},
            {id: 2, nom: 'Martin Sophie', poste: 'Responsable RH'},
            {id: 3, nom: 'Bernard Paul', poste: 'Comptable'},
            {id: 4, nom: 'Lefebvre Marie', poste: 'Assistante Administrative'}
        ];

        const typesDepenses = [
            {
                id: 1, 
                nom: 'Frais de déplacement', 
                avec_tva_obligatoire: false, 
                taux_tva_defaut: 20,
                plafond_montant: null,
                justificatif_obligatoire: false
            },
            {
                id: 2, 
                nom: 'Repas clients', 
                avec_tva_obligatoire: true, 
                taux_tva_defaut: 20,
                plafond_montant: 150,
                justificatif_obligatoire: true
            },
            {
                id: 3, 
                nom: 'Hébergement', 
                avec_tva_obligatoire: true, 
                taux_tva_defaut: 20,
                plafond_montant: 200,
                justificatif_obligatoire: true
            },
            {
                id: 4, 
                nom: 'Fournitures bureau', 
                avec_tva_obligatoire: false, 
                taux_tva_defaut: 20,
                plafond_montant: null,
                justificatif_obligatoire: false
            },
            {
                id: 5, 
                nom: 'Transport public', 
                avec_tva_obligatoire: false, 
                taux_tva_defaut: 10,
                plafond_montant: 100,
                justificatif_obligatoire: false
            }
        ];

        // Initialisation
        document.addEventListener('DOMContentLoaded', function() {
            chargerEmployes();
            ajouterDepense(); // Ajouter une première dépense
        });

        // Charger les employés
        function chargerEmployes() {
            const select = document.getElementById('employe_id');
            employes.forEach(employe => {
                const option = document.createElement('option');
                option.value = employe.id;
                option.textContent = `${employe.nom} - ${employe.poste}`;
                select.appendChild(option);
            });
        }

        // Ajouter une dépense
        function ajouterDepense() {
            depenseCount++;
            const container = document.getElementById('depensesContainer');
            
            const depenseHtml = `
                <div class="depense-item position-relative" data-index="${depenseCount}">
                    <div class="depense-header">
                        <h6 class="mb-0">Dépense #${depenseCount}</h6>
                        ${depenseCount > 1 ? `<button type="button" class="btn btn-sm btn-light remove-depense" onclick="supprimerDepense(${depenseCount})"><i class="bi bi-trash"></i></button>` : ''}
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Type de Dépense *</label>
                            <select name="depenses[${depenseCount}][type_depense_id]" class="form-select type-depense" required onchange="changerTypeDepense(${depenseCount})">
                                <option value="">Sélectionner un type</option>
                                ${typesDepenses.map(type => 
                                    `<option value="${type.id}" 
                                        data-tva-obligatoire="${type.avec_tva_obligatoire}" 
                                        data-taux-tva="${type.taux_tva_defaut}"
                                        data-plafond="${type.plafond_montant || ''}"
                                        data-justificatif="${type.justificatif_obligatoire}">
                                        ${type.nom}
                                    </option>`
                                ).join('')}
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Date de la dépense *</label>
                            <input type="date" name="depenses[${depenseCount}][date_depense]" class="form-control" value="2024-01-15" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Description *</label>
                        <textarea name="depenses[${depenseCount}][description]" class="form-control" rows="2" placeholder="Décrivez la dépense..." required></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Montant HT *</label>
                            <div class="input-group">
                                <input type="number" name="depenses[${depenseCount}][montant_ht]" class="form-control montant-ht" step="0.01" min="0" required onchange="calculerMontants(${depenseCount})">
                                <span class="input-group-text">€</span>
                            </div>
                            <div class="plafond-info-${depenseCount}" style="display: none;">
                                <small class="text-warning"></small>
                            </div>
                        </div>
                        
                        <div class="col-md-4 mb-3 tva-section-${depenseCount}" style="display: none;">
                            <label class="form-label">TVA</label>
                            <div class="input-group">
                                <input type="number" class="form-control taux-tva" name="depenses[${depenseCount}][taux_tva]" step="0.01" min="0" max="100" onchange="calculerMontants(${depenseCount})">
                                <span class="input-group-text">%</span>
                            </div>
                            <small class="text-muted">Montant TVA: <span class="montant-tva-${depenseCount}">0.00 €</span></small>
                            <input type="hidden" name="depenses[${depenseCount}][avec_tva]" class="avec-tva" value="0">
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Montant TTC</label>
                            <div class="input-group">
                                <input type="number" class="form-control montant-ttc" readonly>
                                <span class="input-group-text">€</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Moyen de Paiement *</label>
                            <select name="depenses[${depenseCount}][moyen_paiement]" class="form-select" required>
                                <option value="">Sélectionner</option>
                                <option value="especes">Espèces</option>
                                <option value="carte_bancaire">Carte Bancaire</option>
                                <option value="virement">Virement</option>
                                <option value="cheque">Chèque</option>
                                <option value="autre">Autre</option>
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Justificatif <span class="justificatif-requis-${depenseCount}" style="display: none;">(Obligatoire) *</span></label>
                            <input type="file" name="depenses[${depenseCount}][justificatif]" class="form-control justificatif-input" accept=".pdf,.jpg,.jpeg,.png">
                            <small class="text-muted">Formats: PDF, JPG, PNG (Max: 5MB)</small>
                        </div>
                    </div>
                </div>
            `;
            
            container.insertAdjacentHTML('beforeend', depenseHtml);
        }

        // Changer le type de dépense
        function changerTypeDepense(index) {
            const select = document.querySelector(`[name="depenses[${index}][type_depense_id]"]`);
            const selectedOption = select.options[select.selectedIndex];
            
            if (!selectedOption.value) return;
            
            const tvaObligatoire = selectedOption.dataset.tvaObligatoire === 'true';
            const tauxTva = parseFloat(selectedOption.dataset.tauxTva) || 20;
            const plafond = selectedOption.dataset.plafond;
            const justificatifObligatoire = selectedOption.dataset.justificatif === 'true';
            
            // Gestion TVA
            const tvaSection = document.querySelector(`.tva-section-${index}`);
            const tauxTvaInput = document.querySelector(`[name="depenses[${index}][taux_tva]"]`);
            const avecTvaInput = document.querySelector(`[name="depenses[${index}][avec_tva]"]`);
            
            if (tvaObligatoire) {
                tvaSection.style.display = 'block';
                tauxTvaInput.value = tauxTva;
                tauxTvaInput.required = true;
                avecTvaInput.value = '1';
            } else {
                tvaSection.style.display = 'block';
                tauxTvaInput.value = tauxTva;
                tauxTvaInput.required = false;
                avecTvaInput.value = '0';
            }
            
            // Gestion plafond
            const plafondInfo = document.querySelector(`.plafond-info-${index}`);
            if (plafond) {
                plafondInfo.style.display = 'block';
                plafondInfo.querySelector('small').textContent = `Plafond maximum: ${plafond} €`;
            } else {
                plafondInfo.style.display = 'none';
            }
            
            // Gestion justificatif obligatoire
            const justificatifRequis = document.querySelector(`.justificatif-requis-${index}`);
            const justificatifInput = document.querySelector(`[name="depenses[${index}][justificatif]"]`);
            
            if (justificatifObligatoire) {
                justificatifRequis.style.display = 'inline';
                justificatifInput.required = true;
            } else {
                justificatifRequis.style.display = 'none';
                justificatifInput.required = false;
            }
            
            calculerMontants(index);
        }

        // Calculer les montants
        function calculerMontants(index) {
            const montantHT = parseFloat(document.querySelector(`[name="depenses[${index}][montant_ht]"]`).value) || 0;
            const tauxTva = parseFloat(document.querySelector(`[name="depenses[${index}][taux_tva]"]`).value) || 0;
            const avecTva = document.querySelector(`[name="depenses[${index}][avec_tva]"]`).value === '1';
            
            let montantTVA = 0;
            if (avecTva && tauxTva > 0) {
                montantTVA = montantHT * tauxTva / 100;
            }
            
            const montantTTC = montantHT + montantTVA;
            
            // Mise à jour de l'affichage
            document.querySelector(`[name="depenses[${index}][montant_ht]"]`).closest('.depense-item').querySelector('.montant-ttc').value = montantTTC.toFixed(2);
            document.querySelector(`.montant-tva-${index}`).textContent = montantTVA.toFixed(2) + ' €';
            
            // Vérifier le plafond
            const select = document.querySelector(`[name="depenses[${index}][type_depense_id]"]`);
            const selectedOption = select.options[select.selectedIndex];
            const plafond = parseFloat(selectedOption.dataset.plafond);
            
            if (plafond && montantTTC > plafond) {
                const plafondInfo = document.querySelector(`.plafond-info-${index} small`);
                plafondInfo.textContent = `⚠️ Montant supérieur au plafond (${plafond} €)`;
                plafondInfo.className = 'text-danger';
            }
            
            calculerTotaux();
        }

        // Calculer les totaux
        function calculerTotaux() {
            let totalHT = 0;
            let totalTVA = 0;
            let totalTTC = 0;
            
            document.querySelectorAll('.depense-item').forEach((item, index) => {
                const montantHT = parseFloat(item.querySelector('.montant-ht').value) || 0;
                const montantTTC = parseFloat(item.querySelector('.montant-ttc').value) || 0;
                const montantTVAText = item.querySelector('[class*="montant-tva-"]');
                const montantTVA = montantTVAText ? parseFloat(montantTVAText.textContent.replace(' €', '')) : 0;
                
                totalHT += montantHT;
                totalTVA += montantTVA;
                totalTTC += montantTTC;
            });
            
            document.getElementById('total-ht').textContent = totalHT.toFixed(2) + ' €';
            document.getElementById('total-tva').textContent = totalTVA.toFixed(2) + ' €';
            document.getElementById('total-ttc').textContent = totalTTC.toFixed(2) + ' €';
        }

        // Supprimer une dépense
        function supprimerDepense(index) {
            if (confirm('Êtes-vous sûr de vouloir supprimer cette dépense ?')) {
                document.querySelector(`[data-index="${index}"]`).remove();
                calculerTotaux();
                
                // Renuméroter les dépenses
                document.querySelectorAll('.depense-item').forEach((item, newIndex) => {
                    const actualIndex = newIndex + 1;
                    item.querySelector('.depense-header h6').textContent = `Dépense #${actualIndex}`;
                });
            }
        }

        // Event listener pour ajouter une dépense
        document.getElementById('addDepense').addEventListener('click', ajouterDepense);

        // Validation du formulaire
        document.getElementById('noteForm').addEventListener('submit', function(e) {
            const depenses = document.querySelectorAll('.depense-item');
            if (depenses.length === 0) {
                e.preventDefault();
                alert('Vous devez ajouter au moins une dépense.');
                return false;
            }
            
            // Vérifier que chaque dépense est complète
            let valid = true;
            depenses.forEach((depense, index) => {
                const required = depense.querySelectorAll('[required]');
                required.forEach(field => {
                    if (!field.value.trim()) {
                        valid = false;
                        field.classList.add('is-invalid');
                    } else {
                        field.classList.remove('is-invalid');
                    }
                });
            });
            
            if (!valid) {
                e.preventDefault();
                alert('Veuillez remplir tous les champs obligatoires.');
                return false;
            }
        })