<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Notes de Frais - MarineAgencie</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <style>
        .gradient-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .card-hover {
            transition: all 0.3s ease;
            border: none;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }
        .depense-item {
            border: 2px solid #e9ecef;
            border-radius: 15px;
            margin-bottom: 20px;
            padding: 20px;
            background: #f8f9fa;
            transition: all 0.3s ease;
        }
        .depense-item:hover {
            border-color: #667eea;
            background: white;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.1);
        }
        .depense-header {
            background: linear-gradient(45deg, #43e97b 0%, #38f9d7 100%);
            color: white;
            margin: -20px -20px 20px -20px;
            padding: 15px 20px;
            border-radius: 13px 13px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .form-control, .form-select {
            border-radius: 10px;
            border: 2px solid #e9ecef;
            transition: all 0.3s ease;
        }
        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .btn-gradient {
            background: linear-gradient(45deg, #667eea, #764ba2);
            border: none;
            color: white;
        }
        .btn-gradient:hover {
            background: linear-gradient(45deg, #5a67d8, #6b46c1);
            color: white;
        }
        .total-summary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px;
            padding: 20px;
            margin-top: 20px;
        }
        .calculation-display {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            padding: 15px;
            margin-top: 10px;
        }
        .warning-message {
            background: rgba(255, 193, 7, 0.1);
            border: 1px solid #ffc107;
            border-radius: 8px;
            padding: 10px;
            color: #856404;
            margin-top: 10px;
        }
    </style>
</head>
<body class="bg-light">
    <!-- Sidebar et Header (remplacez par vos composants) -->
    <x-sidebar />
    
    <div class="main-content" style="margin-left: 250px;">
        <x-header />
        
        <div class="content-area p-4" style="margin-top: 100px; min-height: calc(100vh - 100px);">
            
            <!-- Messages -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Modal pour nouvelle note de frais -->
            <div class="modal fade" id="nouvelleNoteFraisModal" tabindex="-1">
                <div class="modal-dialog modal-xl">
                    <div class="modal-content">
                        <div class="modal-header gradient-header">
                            <h5 class="modal-title">
                                <i class="bi bi-plus-circle me-2"></i>
                                {{ isset($noteFrais) ? 'Modifier' : 'Nouvelle' }} Note de Frais
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        
                        <form method="POST" action="{{ isset($noteFrais) ? route('notes-frais.update', $noteFrais) : route('notes-frais.store') }}" enctype="multipart/form-data">
                            @csrf
                            @if(isset($noteFrais))
                                @method('PUT')
                            @endif
                            
                            <!-- Champ hidden pour compter les dépenses -->
                            <input type="hidden" name="depense_count" value="{{ old('depense_count', request('depense_count', isset($noteFrais) ? $noteFrais->depenses->count() : 1)) }}">
                            
                            <div class="modal-body" style="max-height: 80vh; overflow-y: auto;">
                                <div class="row">
                                    <!-- Informations générales -->
                                    <div class="col-lg-4">
                                        <div class="card h-100">
                                            <div class="card-header bg-primary text-white">
                                                <h6 class="mb-0"><i class="bi bi-info-circle me-2"></i>Informations Générales</h6>
                                            </div>
                                            <div class="card-body">
                                                <div class="mb-3">
                                                    <label class="form-label">Employé *</label>
                                                    <select name="employe_id" class="form-select" required>
                                                        <option value="">Sélectionner un employé</option>
                                                        @foreach($employes as $employe)
                                                            <option value="{{ $employe->id }}" 
                                                                {{ (old('employe_id') ?? (isset($noteFrais) ? $noteFrais->employe_id : '')) == $employe->id ? 'selected' : '' }}>
                                                                {{ $employe->nom_complet }} - {{ $employe->poste }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    @error('employe_id')
                                                        <div class="text-danger small">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label class="form-label">Date *</label>
                                                    <input type="date" name="date" class="form-control" 
                                                           value="{{ old('date', isset($noteFrais) ? $noteFrais->date->format('Y-m-d') : date('Y-m-d')) }}" required>
                                                    @error('date')
                                                        <div class="text-danger small">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label class="form-label">Objet</label>
                                                    <textarea name="objet" class="form-control" rows="3" 
                                                              placeholder="Objet de la note de frais (optionnel)">{{ old('objet', isset($noteFrais) ? $noteFrais->objet : '') }}</textarea>
                                                    @error('objet')
                                                        <div class="text-danger small">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <!-- Actions pour ajouter/supprimer des dépenses -->
                                                <div class="mb-3">
                                                    <div class="d-grid gap-2">
                                                        <button type="submit" name="action" value="add_depense" class="btn btn-success btn-sm">
                                                            <i class="bi bi-plus-circle me-1"></i>Ajouter une dépense
                                                        </button>
                                                        
                                                        @if(old('depense_count', request('depense_count', 1)) > 1)
                                                        <button type="submit" name="action" value="remove_depense" class="btn btn-warning btn-sm">
                                                            <i class="bi bi-dash-circle me-1"></i>Supprimer dernière dépense
                                                        </button>
                                                        @endif
                                                    </div>
                                                </div>

                                                <!-- Résumé des totaux (calculé côté serveur) -->
                                                @if(old('depenses'))
                                                <div class="total-summary">
                                                    <h6 class="mb-3"><i class="bi bi-calculator me-2"></i>Totaux</h6>
                                                    @php
                                                        $totalHT = 0;
                                                        $totalTVA = 0;
                                                        $totalTTC = 0;
                                                        
                                                        foreach(old('depenses', []) as $depense) {
                                                            if(isset($depense['montant_ht']) && is_numeric($depense['montant_ht'])) {
                                                                $montantHT = (float) $depense['montant_ht'];
                                                                $tauxTva = isset($depense['taux_tva']) && is_numeric($depense['taux_tva']) ? (float) $depense['taux_tva'] : 0;
                                                                $avecTva = isset($depense['avec_tva']) && $depense['avec_tva'] == '1';
                                                                
                                                                $montantTVA = $avecTva ? ($montantHT * $tauxTva / 100) : 0;
                                                                
                                                                $totalHT += $montantHT;
                                                                $totalTVA += $montantTVA;
                                                                $totalTTC += ($montantHT + $montantTVA);
                                                            }
                                                        }
                                                    @endphp
                                                    
                                                    <div class="calculation-display">
                                                        <div class="row text-center">
                                                            <div class="col-4">
                                                                <strong>{{ number_format($totalHT, 2, ',', ' ') }}</strong><br>
                                                                <small>Total HT</small>
                                                            </div>
                                                            <div class="col-4">
                                                                <strong>{{ number_format($totalTVA, 2, ',', ' ') }}</strong><br>
                                                                <small>Total TVA</small>
                                                            </div>
                                                            <div class="col-4">
                                                                <strong>{{ number_format($totalTTC, 2, ',', ' ') }}</strong><br>
                                                                <small>Total TTC</small>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Dépenses -->
                                    <div class="col-lg-8">
                                        <div class="card">
                                            <div class="card-header bg-success text-white">
                                                <h6 class="mb-0">
                                                    <i class="bi bi-list-ul me-2"></i>
                                                    Dépenses ({{ old('depense_count', request('depense_count', isset($noteFrais) ? $noteFrais->depenses->count() : 1)) }})
                                                </h6>
                                            </div>
                                            <div class="card-body">
                                                @php
                                                    $depenseCount = old('depense_count', request('depense_count', isset($noteFrais) ? $noteFrais->depenses->count() : 1));
                                                    $oldDepenses = old('depenses', []);
                                                    $existingDepenses = isset($noteFrais) ? $noteFrais->depenses : collect();
                                                @endphp
                                                
                                                @for($i = 1; $i <= $depenseCount; $i++)
                                                    @php
                                                        // Récupérer les données existantes ou old
                                                        $depenseData = [];
                                                        if(isset($oldDepenses[$i])) {
                                                            $depenseData = $oldDepenses[$i];
                                                        } elseif(isset($noteFrais) && $existingDepenses->has($i-1)) {
                                                            $existingDepense = $existingDepenses->get($i-1);
                                                            $depenseData = [
                                                                'type_depense_id' => $existingDepense->type_depense_id,
                                                                'date_depense' => $existingDepense->date_depense->format('Y-m-d'),
                                                                'description' => $existingDepense->description,
                                                                'montant_ht' => $existingDepense->montant_ht,
                                                                'taux_tva' => $existingDepense->taux_tva,
                                                                'avec_tva' => $existingDepense->avec_tva ? '1' : '0',
                                                                'moyen_paiement' => $existingDepense->moyen_paiement,
                                                            ];
                                                        }
                                                        
                                                        // Calculer les montants pour cette dépense
                                                        $montantHT = isset($depenseData['montant_ht']) && is_numeric($depenseData['montant_ht']) ? (float) $depenseData['montant_ht'] : 0;
                                                        $tauxTva = isset($depenseData['taux_tva']) && is_numeric($depenseData['taux_tva']) ? (float) $depenseData['taux_tva'] : 20;
                                                        $avecTva = isset($depenseData['avec_tva']) && $depenseData['avec_tva'] == '1';
                                                        $montantTVA = $avecTva ? ($montantHT * $tauxTva / 100) : 0;
                                                        $montantTTC = $montantHT + $montantTVA;
                                                        
                                                        // Vérifier les contraintes du type de dépense
                                                        $typeDepense = null;
                                                        $plafondDepasse = false;
                                                        if(isset($depenseData['type_depense_id']) && is_numeric($depenseData['type_depense_id'])) {
                                                            $typeDepense = $typesDepenses->where('id', $depenseData['type_depense_id'])->first();
                                                            if($typeDepense && $typeDepense->plafond_montant && $montantTTC > $typeDepense->plafond_montant) {
                                                                $plafondDepasse = true;
                                                            }
                                                        }
                                                    @endphp
                                                    
                                                    <div class="depense-item">
                                                        <div class="depense-header">
                                                            <h6 class="mb-0">Dépense #{{ $i }}</h6>
                                                            @if($montantTTC > 0)
                                                                <span class="badge bg-light text-dark">{{ number_format($montantTTC, 2, ',', ' ') }} FCFA TTC</span>
                                                            @endif
                                                        </div>
                                                        
                                                        <div class="row">
                                                            <div class="col-md-6 mb-3">
                                                                <label class="form-label">Type de Dépense *</label>
                                                                <select name="depenses[{{ $i }}][type_depense_id]" class="form-select" required>
                                                                    <option value="">Sélectionner un type</option>
                                                                    @foreach($typesDepenses as $type)
                                                                        <option value="{{ $type->id }}" 
                                                                            {{ ($depenseData['type_depense_id'] ?? '') == $type->id ? 'selected' : '' }}
                                                                            data-tva-obligatoire="{{ $type->avec_tva_obligatoire ? 'true' : 'false' }}"
                                                                            data-taux-tva="{{ $type->taux_tva_defaut }}"
                                                                            data-plafond="{{ $type->plafond_montant }}"
                                                                            data-justificatif="{{ $type->justificatif_obligatoire ? 'true' : 'false' }}">
                                                                            {{ $type->nom }}
                                                                            @if($type->plafond_montant)
                                                                                (Plafond: {{ number_format($type->plafond_montant, 0, ',', ' ') }} FCFA)
                                                                            @endif
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                                @error("depenses.$i.type_depense_id")
                                                                    <div class="text-danger small">{{ $message }}</div>
                                                                @enderror
                                                            </div>
                                                            
                                                            <div class="col-md-6 mb-3">
                                                                <label class="form-label">Date de la dépense *</label>
                                                                <input type="date" name="depenses[{{ $i }}][date_depense]" 
                                                                       class="form-control" 
                                                                       value="{{ $depenseData['date_depense'] ?? date('Y-m-d') }}" 
                                                                       max="{{ date('Y-m-d') }}" required>
                                                                @error("depenses.$i.date_depense")
                                                                    <div class="text-danger small">{{ $message }}</div>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                        
                                                        <div class="mb-3">
                                                            <label class="form-label">Description *</label>
                                                            <textarea name="depenses[{{ $i }}][description]" 
                                                                    class="form-control" rows="2" 
                                                                    placeholder="Décrivez la dépense..." required>{{ $depenseData['description'] ?? '' }}</textarea>
                                                            @error("depenses.$i.description")
                                                                <div class="text-danger small">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                        
                                                        <div class="row">
                                                            <div class="col-md-4 mb-3">
                                                                <label class="form-label">Montant HT * (FCFA)</label>
                                                                <input type="number" name="depenses[{{ $i }}][montant_ht]" 
                                                                       class="form-control" step="0.01" min="0.01" max="999999.99"
                                                                       value="{{ $depenseData['montant_ht'] ?? '' }}" required>
                                                                @error("depenses.$i.montant_ht")
                                                                    <div class="text-danger small">{{ $message }}</div>
                                                                @enderror
                                                                
                                                                @if($plafondDepasse)
                                                                    <div class="warning-message">
                                                                        <i class="bi bi-exclamation-triangle me-1"></i>
                                                                        <strong>Attention :</strong> Le montant TTC ({{ number_format($montantTTC, 2, ',', ' ') }} FCFA) 
                                                                        dépasse le plafond autorisé de {{ number_format($typeDepense->plafond_montant, 0, ',', ' ') }} FCFA.
                                                                    </div>
                                                                @endif
                                                            </div>
                                                            
                                                            <div class="col-md-4 mb-3">
                                                                <label class="form-label">TVA</label>
                                                                <div class="input-group">
                                                                    <input type="number" name="depenses[{{ $i }}][taux_tva]" 
                                                                           class="form-control" step="0.01" min="0" max="100"
                                                                           value="{{ $depenseData['taux_tva'] ?? 20 }}">
                                                                    <span class="input-group-text">%</span>
                                                                </div>
                                                                <div class="form-check mt-2">
                                                                    <input type="checkbox" class="form-check-input" 
                                                                           name="depenses[{{ $i }}][avec_tva]" 
                                                                           id="avec_tva_{{ $i }}" value="1"
                                                                           {{ ($depenseData['avec_tva'] ?? '0') == '1' ? 'checked' : '' }}>
                                                                    <label class="form-check-label" for="avec_tva_{{ $i }}">
                                                                        Appliquer la TVA
                                                                    </label>
                                                                </div>
                                                                @if($montantTVA > 0)
                                                                    <small class="text-muted">TVA: {{ number_format($montantTVA, 2, ',', ' ') }} FCFA</small>
                                                                @endif
                                                            </div>
                                                            
                                                            <div class="col-md-4 mb-3">
                                                                <label class="form-label">Montant TTC (FCFA)</label>
                                                                <div class="form-control bg-light" style="font-weight: bold; color: #28a745;">
                                                                    {{ $montantTTC > 0 ? number_format($montantTTC, 2, ',', ' ') : 'Sera calculé automatiquement' }}
                                                                </div>
                                                                <small class="text-muted">Calculé automatiquement lors de la soumission</small>
                                                            </div>
                                                        </div>
                                                        
                                                        <div class="row">
                                                            <div class="col-md-6 mb-3">
                                                                <label class="form-label">Moyen de Paiement *</label>
                                                                <select name="depenses[{{ $i }}][moyen_paiement]" class="form-select" required>
                                                                    <option value="">Sélectionner</option>
                                                                    <option value="especes" {{ ($depenseData['moyen_paiement'] ?? '') == 'especes' ? 'selected' : '' }}>Espèces</option>
                                                                    <option value="carte_bancaire" {{ ($depenseData['moyen_paiement'] ?? '') == 'carte_bancaire' ? 'selected' : '' }}>Carte Bancaire</option>
                                                                    <option value="virement" {{ ($depenseData['moyen_paiement'] ?? '') == 'virement' ? 'selected' : '' }}>Virement</option>
                                                                    <option value="cheque" {{ ($depenseData['moyen_paiement'] ?? '') == 'cheque' ? 'selected' : '' }}>Chèque</option>
                                                                    <option value="autre" {{ ($depenseData['moyen_paiement'] ?? '') == 'autre' ? 'selected' : '' }}>Autre</option>
                                                                </select>
                                                                @error("depenses.$i.moyen_paiement")
                                                                    <div class="text-danger small">{{ $message }}</div>
                                                                @enderror
                                                            </div>
                                                            
                                                            <div class="col-md-6 mb-3">
                                                                <label class="form-label">
                                                                    Justificatif
                                                                    @if($typeDepense && $typeDepense->justificatif_obligatoire)
                                                                        <span class="text-danger">*</span>
                                                                    @endif
                                                                </label>
                                                                <input type="file" name="depenses[{{ $i }}][justificatif]" 
                                                                       class="form-control" accept=".pdf,.jpg,.jpeg,.png"
                                                                       {{ $typeDepense && $typeDepense->justificatif_obligatoire ? 'required' : '' }}>
                                                                <small class="text-muted">Formats acceptés: PDF, JPG, PNG (Max: 5MB)</small>
                                                                @error("depenses.$i.justificatif")
                                                                    <div class="text-danger small">{{ $message }}</div>
                                                                @enderror
                                                                
                                                                @if(isset($noteFrais) && $existingDepenses->has($i-1) && $existingDepenses->get($i-1)->justificatif_path)
                                                                    <div class="mt-2">
                                                                        <small class="text-success">
                                                                            <i class="bi bi-paperclip me-1"></i>
                                                                            Fichier existant: 
                                                                            <a href="{{ asset('storage/' . $existingDepenses->get($i-1)->justificatif_path) }}" target="_blank">
                                                                                Voir le justificatif
                                                                            </a>
                                                                        </small>
                                                                    </div>
                                                                @endif
                                                            </div>
                                                        </div>
                                                        
                                                        @if($i < $depenseCount)
                                                        <hr class="my-4">
                                                        @endif
                                                    </div>
                                                @endfor
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                    <i class="bi bi-x-circle me-2"></i>Annuler
                                </button>
                                <button type="submit" name="action" value="save" class="btn btn-outline-primary">
                                    <i class="bi bi-save me-2"></i>Enregistrer comme Brouillon
                                </button>
                                <button type="submit" name="action" value="submit" class="btn btn-gradient">
                                    <i class="bi bi-send me-2"></i>Enregistrer et Soumettre
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Le reste de votre contenu ici... -->
            <div class="container-fluid">
                <h1 class="h3 mb-4">Gestion des Notes de Frais</h1>
                
                <button class="btn btn-gradient mb-3" data-bs-toggle="modal" data-bs-target="#nouvelleNoteFraisModal">
                    <i class="bi bi-plus-circle me-2"></i>Nouvelle Note de Frais
                </button>
                
                <!-- Tableau des notes de frais existantes -->
                <div class="card">
                    <div class="card-body">
                        <p class="text-muted text-center">
                            Liste des notes de frais existantes...
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Script pour ouvrir automatiquement le modal si nécessaire -->
    @if(session('show_modal'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var modal = new bootstrap.Modal(document.getElementById('nouvelleNoteFraisModal'));
            modal.show();
        });
    </script>
    @endif

</body>
</html>