<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Notes de Frais - MarineAgencie</title>

    <!-- Bootstrap CSS et JS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <style>
        .custom-border-color { border-color: #0d6efd !important; }
        .gradient-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .card-hover {
            transition: all 0.3s ease;
            border: none;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        .status-badge {
            font-size: 0.8rem;
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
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
        .stats-card {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            border-radius: 15px;
        }
        .stats-card-2 {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: white;
            border-radius: 15px;
        }
        .stats-card-3 {
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
            color: white;
            border-radius: 15px;
        }
        .stats-card-4 {
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
            color: white;
            border-radius: 15px;
        }
        .table-modern {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        .table-modern thead {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .modal-content {
            border-radius: 15px;
            border: none;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        .modal-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px 15px 0 0;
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
        .notification-badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background: #ff4757;
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 0.7rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .timeline-item {
            border-left: 3px solid #667eea;
            padding-left: 20px;
            margin-bottom: 20px;
            position: relative;
        }
        .timeline-item::before {
            content: '';
            position: absolute;
            left: -8px;
            top: 0;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #667eea;
        }
        .nav-link.active {
    background-color: #0d6efd !important;
    color: #fff !important;
}
    </style>
</head>
<body class="bg-light">

    <!-- Sidebar -->
    <!-- Sidebar -->
    <x-sidebar />

    <!-- Main Content -->
    <div class="main-content" style="margin-left: 250px;">
        <!-- Fixed Top Header -->
        <x-header />

        <!-- Scrollable Content Area -->
        <div class="content-area p-4" style="margin-top: 100px; min-height: calc(100vh - 100px);">

            <!-- Messages de succès/erreur -->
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

            <!-- Statistiques -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card card-hover stats-card">
                        <div class="card-body text-center">
                            <i class="bi bi-file-earmark-text fs-1 mb-2"></i>
                            <h3>{{ $notesFrais->total() }}</h3>
                            <p class="mb-0">Total Notes</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card card-hover stats-card-2">
                        <div class="card-body text-center">
                            <i class="bi bi-clock-history fs-1 mb-2"></i>
                            <h3>{{ $notesFrais->where('statut', 'soumise')->count() }}</h3>
                            <p class="mb-0">En Attente</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card card-hover stats-card-3">
                        <div class="card-body text-center">
                            <i class="bi bi-check-circle fs-1 mb-2"></i>
                            <h3>{{ $notesFrais->where('statut', 'validee')->count() }}</h3>
                            <p class="mb-0">Validées</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
    <div class="card card-hover stats-card-4">
        <div class="card-body text-center">
            <i class="bi bi-currency-exchange fs-1 mb-2"></i>
            <h3 id="montant-total-display">
                @php
                    $montantTotal = 0;
                    // Calculate total from depenses relationship instead of non-existent montant_total column
                    $toutesLesNotes = \App\Models\NoteFrais::with('depenses.typeDepense')->get();
                    foreach($toutesLesNotes as $note) {
                        foreach($note->depenses as $depense) {
                            if($depense->typeDepense && $depense->typeDepense->plafond_montant) {
                                $tauxTVA = $depense->typeDepense->taux_tva_defaut ?? 0;
                                $montantTTC = $depense->typeDepense->plafond_montant + ($depense->typeDepense->plafond_montant * $tauxTVA / 100);
                                $montantTotal += $montantTTC;
                            }
                        }
                    }
                    echo number_format($montantTotal, 2, ',', ' ') . ' FCFA';
                @endphp
            </h3>
            <p class="mb-0">Montant Total</p>
        </div>
    </div>
</div>
            </div>

            <!-- Onglets -->
            <ul class="nav nav-tabs nav-pills mb-4" style="border: none;">
                <li class="nav-item">
                    <a class="nav-link active btn-gradient me-2" data-bs-toggle="tab" href="#notes-frais-tab" style="border-radius: 25px;">
                        <i class="bi bi-receipt-cutoff me-2"></i>Notes de Frais
                    </a>
                </li>
               
                <li class="nav-item">
                    <a class="nav-link btn-outline-primary " data-bs-toggle="tab" href="#depenses-tab" style="border-radius: 25px; border: 2px solid #667eea;">
                        <i class="bi bi-tags me-2"></i>Types de Dépenses
                    </a>
                </li>
            </ul>

            <!-- Contenus des onglets -->
            <div class="tab-content">

                <!-- Notes de frais -->
                <div class="tab-pane fade show active" id="notes-frais-tab">
                    <div class="card card-hover table-modern">
                        <div class="card-header bg-transparent">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="mb-0"><i class="bi bi-receipt-cutoff me-2"></i>Liste des Notes de Frais</h5>
                                <button class="btn btn-gradient" data-bs-toggle="modal" data-bs-target="#nouvelleNoteFraisModal">
                                    <i class="bi bi-plus-circle me-2"></i>Nouvelle Note
                                </button>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>Numéro</th>
                                            <th>Date</th>
                                            <th>Employé</th>
                                            <th>Type</th>
                                            <th>Description</th>
                                            <th>Montant</th>
                                            <th>Justificatif</th>
                                            <th>Statut</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($notesFrais as $note)
                                            <tr>
                                                <td><strong>{{ $note->numero }}</strong></td>
                                                <td>{{ $note->date->format('d/m/Y') }}</td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="avatar bg-primary text-white rounded-circle me-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                            {{ substr($note->employe->prenom, 0, 1) }}{{ substr($note->employe->nom, 0, 1) }}
                                                        </div>
                                                        <div>
                                                            <div class="fw-semibold">{{ $note->employe->nom_complet }}</div>
                                                            <small class="text-muted">{{ $note->employe->poste }}</small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    @foreach($note->depenses as $depense)
                                              <span class="badge bg-secondary">{{ $depense->typeDepense->nom ?? 'N/A' }}</span>
                                              @endforeach

                                                </td>
                                                <td>
                                                    <span title="{{ $note->description }}">
                                                        {{ Str::limit($note->description, 50) }}
                                                    </span>
                                                </td>
                                                <td>
                                                  @foreach($note->depenses as $depense)
                                            @if($depense->typeDepense && $depense->typeDepense->plafond_montant)
                                          @php
                                            $tauxTVA = $depense->typeDepense->taux_tva_defaut ?? 0;
                                       $montantTTC = $depense->typeDepense->plafond_montant + ($depense->typeDepense->plafond_montant * $tauxTVA / 100);
                                       @endphp
                                      <strong class="text-muted">
                                      {{ number_format($montantTTC, 2, ',', ' ') }} FCFA
                                      </strong><br>
                                       @endif
                                   @endforeach
                                    </td>


                          <td>
                              @foreach($note->depenses as $depense)
                                  @if($depense->justificatif && \Storage::disk('public')->exists($depense->justificatif))
                                       <a href="{{ asset('storage/' . $depense->justificatif) }}" target="_blank" rel="noopener noreferrer" class="text-primary text-decoration-none">
                                       <i class="bi bi-eye"></i> Voir
                                       </a>
                                       @if(!$loop->last)<br>@endif
                                             @endif
                                               @endforeach
                                              </td>   
                                              <td>          
                                                <span class="badge status-badge {{ $note->statut_badge }}">
                                                        {{ ucfirst($note->statut) }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="btn-group btn-group-sm">
                                                        <button class="btn btn-outline-primary" onclick="voirNote({{ $note->id }})" title="Voir">
                                                            <i class="bi bi-eye"></i>
                                                        </button>
                                                        @if($note->statut === 'brouillon')
                                                            <button class="btn btn-outline-warning" onclick="modifierNote({{ $note->id }})" title="Modifier">
                                                                <i class="bi bi-pencil"></i>
                                                            </button>
                                                            <form method="POST" action="{{ route('notes-frais.soumettre', $note->id) }}" class="d-inline">
                                                                @csrf
                                                                <button class="btn btn-outline-info" title="Soumettre" onclick="return confirm('Soumettre cette note pour validation ?')">
                                                                    <i class="bi bi-send"></i>
                                                                </button>
                                                            </form>
                                                        @elseif($note->statut === 'soumise')
                                                            <form method="POST" action="{{ route('notes-frais.valider', $note->id) }}" class="d-inline">
                                                                @csrf
                                                                <button class="btn btn-outline-success" title="Valider" onclick="return confirm('Valider cette note de frais ?')">
                                                                    <i class="bi bi-check-lg"></i>
                                                                </button>
                                                            </form>
                                                            <button class="btn btn-outline-danger" onclick="refuserNote({{ $note->id }})" title="Refuser">
                                                                <i class="bi bi-x-lg"></i>
                                                            </button>
                                                        @elseif($note->statut === 'validee')
                                                            <form method="POST" action="{{ route('notes-frais.rembourser', $note->id) }}" class="d-inline">
                                                                @csrf
                                                                <button class="btn btn-outline-primary" title="Rembourser" onclick="return confirm('Marquer comme remboursée ?')">
                                                                    <i class="bi bi-cash"></i>
                                                                </button>
                                                            </form>
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="8" class="text-center py-4">
                                                    <i class="bi bi-inbox fs-1 text-muted"></i>
                                                    <p class="text-muted mt-2">Aucune note de frais trouvée</p>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        @if($notesFrais->hasPages())
                            <div class="card-footer bg-transparent">
                                {{ $notesFrais->links() }}
                            </div>
                        @endif
                    </div>
                </div>

               
            
      
    <!-- Modal Nouvelle Note de Frais pour ajouter -->
   <!-- Modal Nouvelle Note de Frais - Version sans JavaScript -->
<div class="modal fade" id="nouvelleNoteFraisModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-plus-circle me-2"></i>Nouvelle Note de Frais</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            
            <form method="POST" action="{{ route('notes-frais.store') }}" enctype="multipart/form-data">
                @csrf
                <!-- Champ hidden pour compter les dépenses -->
                <input type="hidden" name="depense_count" value="{{ request('depense_count', 1) }}">
                
                <div class="modal-body" style="max-height: 80vh; overflow-y: auto;">
                    <div class="row">
                        <!-- Informations générales (colonne gauche) -->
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
                                                <option value="{{ $employe->id }}" {{ old('employe_id') == $employe->id ? 'selected' : '' }}>
                                                    {{ $employe->nom_complet }} - {{ $employe->poste }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Date *</label>
                                        <input type="date" name="date" class="form-control" value="{{ old('date', date('Y-m-d')) }}" required>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Objet</label>
                                        <textarea name="objet" class="form-control" rows="3" placeholder="Objet de la note de frais (optionnel)">{{ old('objet') }}</textarea>
                                    </div>

                                    <!-- Actions pour ajouter/supprimer des dépenses -->
                                    <div class="mb-3">
                                        <div class="d-grid gap-2">
                                            <!-- Bouton pour ajouter une dépense -->
                                            <button type="submit" name="action" value="add_depense" class="btn btn-success btn-sm">
                                                <i class="bi bi-plus-circle me-1"></i>Ajouter une dépense
                                            </button>
                                            
                                            @if(request('depense_count', 1) > 1)
                                            <!-- Bouton pour supprimer la dernière dépense -->
                                            <button type="submit" name="action" value="remove_depense" class="btn btn-warning btn-sm">
                                                <i class="bi bi-dash-circle me-1"></i>Supprimer dernière dépense
                                            </button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Dépenses (colonne droite) -->
                        <div class="col-lg-8">
                            <div class="card">
                                <div class="card-header bg-success text-white">
                                    <h6 class="mb-0"><i class="bi bi-list-ul me-2"></i>Dépenses ({{ request('depense_count', 1) }})</h6>
                                </div>
                                <div class="card-body">
                                    @php
                                        $depenseCount = request('depense_count', 1);
                                    @endphp
                                    
                                    @for($i = 1; $i <= $depenseCount; $i++)
                                    <div class="depense-item">
                                        <div class="depense-header">
                                            <h6 class="mb-0">Dépense #{{ $i }}</h6>
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Type de dépense</label>
                                            <select name="depenses[{{ $i }}][type_depense_id]" 
                                        class="form-select type-depense" data-index="{{ $i }}" required>
              <option value="">Sélectionner un type</option>
    @foreach($typesDepenses as $type)
        <option value="{{ $type->id }}" 
                data-plafond="{{ $type->plafond_montant }}" 
                data-tva="{{ $type->taux_tva_defaut ?? 0 }}">
            {{ $type->nom }}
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
                                                       value="{{ old("depenses.$i.date_depense", date('Y-m-d')) }}" required>
                                                @error("depenses.$i.date_depense")
                                                    <div class="text-danger small">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        
                                        <div class="row"> 

                                        <div class="col-md-6  mb-3">
                                            <label class="form-label">Description *</label>
                                            <textarea name="depenses[{{ $i }}][description]" 
                                                    class="form-control" rows="2" 
                                                    placeholder="Décrivez la dépense..." required>{{ old("depenses.$i.description") }}</textarea>
                                            @error("depenses.$i.description")
                                                <div class="text-danger small">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-md-6  mb-3">
                                        <label class="form-label">Plafond Montant</label>
                                              <input type="text" class="form-control plafond-montant"  id="montant_ttc_{{ $i }}" readonly>
                                              <input type="hidden" name="depenses[{{ $i }}][montant_ht]" id="montant_ht_{{ $i }}">
                                            </div> 

                                            </div>
                                            
                                          
                                        
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Moyen de Paiement *</label>
                                                <select name="depenses[{{ $i }}][moyen_paiement]" class="form-select" required>
                                                    <option value="">Sélectionner</option>
                                                    <option value="especes" {{ old("depenses.$i.moyen_paiement") == 'especes' ? 'selected' : '' }}>Espèces</option>
                                                    <option value="carte_bancaire" {{ old("depenses.$i.moyen_paiement") == 'carte_bancaire' ? 'selected' : '' }}>Carte Bancaire</option>
                                                    <option value="virement" {{ old("depenses.$i.moyen_paiement") == 'virement' ? 'selected' : '' }}>Virement</option>
                                                    <option value="cheque" {{ old("depenses.$i.moyen_paiement") == 'cheque' ? 'selected' : '' }}>Chèque</option>
                                                    <option value="autre" {{ old("depenses.$i.moyen_paiement") == 'autre' ? 'selected' : '' }}>Autre</option>
                                                </select>
                                                @error("depenses.$i.moyen_paiement")
                                                    <div class="text-danger small">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Justificatif</label>
                                                <input type="file" name="depenses[{{ $i }}][justificatif]" 
                                                       class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                                                <small class="text-muted">Formats: PDF, JPG, PNG (Max: 5MB)</small>
                                                @error("depenses.$i.justificatif")
                                                    <div class="text-danger small">{{ $message }}</div>
                                                @enderror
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
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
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


   

<!-- Types de Dépenses -->
<div class="tab-pane fade" id="depenses-tab">
  <div class="container-fluid">
    <!-- En-tête -->
    <div class="row mb-4">
        <div class="col-md-6">
            <h1 class="h3 mb-0 text-gray-800">
                <i class="bi bi-tags me-2 text-primary"></i>
                Types de Dépenses
            </h1>
            <p class="text-muted">Gérez les catégories de dépenses pour les notes de frais</p>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('types-depenses.create') }}" class="btn btn-primary btn-lg shadow-sm">
                <i class="bi bi-tag-fill me-2"></i>
                Nouveau Type
            </a>
        </div>
    </div>

    <!-- Filtres -->
    <div class="row mb-4">
        <div class="col-md-3 mb-2">
            <form action="{{ route('types-depenses.index') }}" method="GET" class="d-flex align-items-center">
                <label class="me-2 fw-bold">Filtrer par statut:</label>
                <select name="actif" class="form-select me-3" onchange="this.form.submit()">
                    <option value="" {{ request('actif') === '' ? 'selected' : '' }}>Tous</option>
                    <option value="1" {{ request('actif') === '1' ? 'selected' : '' }}>Actif</option>
                    <option value="0" {{ request('actif') === '0' ? 'selected' : '' }}>Inactif</option>
                </select>
          </div>
          <div class="col-md-3 mb-2">
                <label class="me-2 fw-bold">TVA obligatoire:</label>
                <select name="tva" class="form-select" onchange="this.form.submit()">
                    <option value="" {{ request('tva') === '' ? 'selected' : '' }}>Tous</option>
                    <option value="1" {{ request('tva') === '1' ? 'selected' : '' }}>Oui</option>
                    <option value="0" {{ request('tva') === '0' ? 'selected' : '' }}>Non</option>
                </select>
            </form>
        </div>
    </div>

    <!-- Statistiques -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-primary border-3 h-100">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Types
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $total }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-tags fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-success border-3 h-100">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Actifs
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $typesDepenses->where('actif', true)->count() }}=> {{ $actifs }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-warning border-3 h-100">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Avec TVA Obligatoire
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $typesDepenses->where('avec_tva_obligatoire', true)->count() }} => {{ $avecTva }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-percent fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-info border-3 h-100">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Avec Plafond
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                               {{ $typesDepenses->whereNotNull('plafond_montant')->count() }} => {{ $avecPlafond }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-shield-exclamation fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tableau des types de dépenses -->
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h6 class="m-0 font-weight-bold">
                <i class="bi bi-table me-2"></i>
                Liste des Types de Dépenses
            </h6>
        </div>
        <div class="card-body p-0">
            @if($typesDepenses->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Nom</th>
                                <th>Description</th>
                                <th>TVA</th>
                                <th>Plafond</th>
                                <th>Justificatif</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($typesDepenses as $type)
                                <tr class="{{ !$type->actif ? 'table-warning' : '' }}">
                                    <td>
                                        <strong class="text-primary">{{ $type->nom }}</strong>
                                    </td>
                                    <td>
                                        <span class="text-truncate d-inline-block" style="max-width: 200px;" 
                                              title="{{ $type->description }}">
                                            {{ $type->description ?? '-' }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($type->avec_tva_obligatoire)
                                            <span class="badge bg-warning">Obligatoire</span>
                                            @if($type->taux_tva_defaut)
                                                <br><small class="text-muted">{{ $type->taux_tva_defaut }}% par défaut</small>
                                            @endif
                                        @else
                                            <span class="badge bg-light text-dark">Optionnelle</span>
                                        @endif
                                    </td>
                                                        <td>
                             @if($type->plafond_montant)
        @php
            $tauxTVA = $type->taux_tva_defaut ?? 0;
            $montantTTC = $type->plafond_montant + ($type->plafond_montant * $tauxTVA / 100);
        @endphp
        <span class="text-danger fw-bold">{{ number_format($montantTTC, 2, ',', ' ') }} FCFA</span>
    @else
        <span class="text-muted">Aucun</span>
    @endif
</td>
                                    <td>
                                        @if($type->justificatif_obligatoire)
                                            <span class="badge bg-danger">Obligatoire</span>
                                        @else
                                            <span class="badge bg-success">Optionnel</span>
                                        @endif
                                    </td>
                                    <td>
                                        <form action="{{ route('types-depenses.toggle-status', $type->id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm {{ $type->actif ? 'btn-success' : 'btn-danger' }}">
                                                {{ $type->actif ? 'Actif' : 'Inactif' }}
                                            </button>
                                        </form>
                                    </td>
                                
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('types-depenses.show', $type->id) }}" 
                                               class="btn btn-sm btn-outline-primary" title="Voir détails">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="{{ route('types-depenses.edit', $type->id) }}" 
                                               class="btn btn-sm btn-outline-warning" title="Modifier">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            @if($type->depenses()->count() == 0)
                                                <form action="{{ route('types-depenses.destroy', $type->id) }}" 
                                                      method="POST" class="d-inline"
                                                      onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce type de dépense ?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="card-footer bg-white">
                    {{ $typesDepenses->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <div class="mb-3">
                        <i class="bi bi-tags display-1 text-muted"></i>
                    </div>
                    <h5 class="text-muted">Aucun type de dépense trouvé</h5>
                    <p class="text-muted">Commencez par créer votre premier type de dépense.</p>
                    <a href="{{ route('types-depenses.create') }}" class="btn btn-primary">
                        <i class="bi bi-tag-fill me-2"></i>
                        Créer un type de dépense
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<style>
.table-warning { background-color: rgba(255, 193, 7, 0.1); }
.table-responsive { border-radius: 0.375rem; }
.card { box-shadow: 0 0.15rem 1.75rem 0 rgba(33, 40, 50, 0.15); border: 1px solid #e3e6f0; }
.badge { font-size: 0.75em; }
.btn-group .btn { border-radius: 0.25rem; margin-right: 2px; }
.text-truncate { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.depense-item {
    border: 2px solid #e9ecef;
    border-radius: 15px;
    margin-bottom: 15px;
    padding: 15px;
    background: #f8f9fa;
    transition: all 0.3s ease;
    position: relative;
}
.depense-item:hover {
    border-color: #667eea;
    background: white;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.1);
}
.depense-header {
    background: linear-gradient(45deg, #43e97b 0%, #38f9d7 100%);
    color: white;
    margin: -15px -15px 15px -15px;
    padding: 10px 15px;
    border-radius: 13px 13px 0 0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.total-card {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 15px;
    padding: 15px;
    margin-top: 15px;
}
.tva-section {
    transition: all 0.3s ease;
}
.plafond-warning {
    background: rgba(255, 193, 7, 0.1);
    border-radius: 5px;
    padding: 5px;
    margin-top: 5px;
}
</style>  

</div>


    <!-- Modal Refuser Note -->
    <div class="modal fade" id="refuserNoteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title"><i class="bi bi-x-circle me-2"></i>Refuser la Note de Frais</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form id="formRefus" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Motif du refus *</label>
                            <textarea name="motif_refus" class="form-control" rows="4" required placeholder="Expliquez pourquoi cette note est refusée..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-x-circle me-2"></i>Refuser
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

<!-- Ajouter ce script à la fin de votre vue Blade -->
@if(session('show_modal'))
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Ouvrir le modal automatiquement
        var modal = new bootstrap.Modal(document.getElementById('nouvelleNoteFraisModal'));
        modal.show();
        
        // Restaurer les valeurs des champs si elles existent
        @if(old())
            @php
                $oldData = old();
            @endphp
            
            // Restaurer les valeurs des champs principaux
            @if(isset($oldData['employe_id']))
                document.querySelector('[name="employe_id"]').value = '{{ $oldData['employe_id'] }}';
            @endif
            
            @if(isset($oldData['date']))
                document.querySelector('[name="date"]').value = '{{ $oldData['date'] }}';
            @endif
            
            @if(isset($oldData['objet']))
                document.querySelector('[name="objet"]').value = '{{ $oldData['objet'] }}';
            @endif
            
            // Restaurer les valeurs des dépenses
            @if(isset($oldData['depenses']))
                @foreach($oldData['depenses'] as $index => $depense)
                    @if(isset($depense['type_depense_id']))
                        const typeSelect{{ $index }} = document.querySelector('[name="depenses[{{ $index }}][type_depense_id]"]');
                        if(typeSelect{{ $index }}) typeSelect{{ $index }}.value = '{{ $depense['type_depense_id'] }}';
                    @endif
                    
                    @if(isset($depense['date_depense']))
                        const dateInput{{ $index }} = document.querySelector('[name="depenses[{{ $index }}][date_depense]"]');
                        if(dateInput{{ $index }}) dateInput{{ $index }}.value = '{{ $depense['date_depense'] }}';
                    @endif
                    
                    @if(isset($depense['description']))
                        const descInput{{ $index }} = document.querySelector('[name="depenses[{{ $index }}][description]"]');
                        if(descInput{{ $index }}) descInput{{ $index }}.value = '{{ $depense['description'] }}';
                    @endif
                    
                    @if(isset($depense['montant_ht']))
                        const montantInput{{ $index }} = document.querySelector('[name="depenses[{{ $index }}][montant_ht]"]');
                        if(montantInput{{ $index }}) montantInput{{ $index }}.value = '{{ $depense['montant_ht'] }}';
                    @endif
                    
                    @if(isset($depense['taux_tva']))
                        const tvaInput{{ $index }} = document.querySelector('[name="depenses[{{ $index }}][taux_tva]"]');
                        if(tvaInput{{ $index }}) tvaInput{{ $index }}.value = '{{ $depense['taux_tva'] }}';
                    @endif
                    
                    @if(isset($depense['avec_tva']))
                        const avecTvaCheck{{ $index }} = document.querySelector('[name="depenses[{{ $index }}][avec_tva]"]');
                        if(avecTvaCheck{{ $index }}) avecTvaCheck{{ $index }}.checked = {{ $depense['avec_tva'] ? 'true' : 'false' }};
                    @endif
                    
                    @if(isset($depense['moyen_paiement']))
                        const paiementSelect{{ $index }} = document.querySelector('[name="depenses[{{ $index }}][moyen_paiement]"]');
                        if(paiementSelect{{ $index }}) paiementSelect{{ $index }}.value = '{{ $depense['moyen_paiement'] }}';
                    @endif
                @endforeach
            @endif
        @endif
    });
</script>
@endif

<!-- Script pour gérer la fonction de refus -->
<script>
function refuserNote(noteId) {
    document.getElementById('formRefus').action = `/notes-frais/${noteId}/refuser`;
    var modal = new bootstrap.Modal(document.getElementById('refuserNoteModal'));
    modal.show();
}

function voirNote(noteId) {
    // Rediriger vers la page de détail ou ouvrir un modal de visualisation
    window.location.href = `/notes-frais/${noteId}`;
}

function modifierNote(noteId) {
    // Rediriger vers la page de modification
    window.location.href = `/notes-frais/${noteId}/edit`;
}
</script>
</script>

    <script>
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

        let depenseCount = 0;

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
                                <span class="input-group-text">FCFA</span>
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
                            <small class="text-muted">Montant TVA: <span class="montant-tva-${depenseCount}">0.00 FCFA</span></small>
                            <input type="hidden" name="depenses[${depenseCount}][avec_tva]" class="avec-tva" value="0">
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Montant TTC</label>
                            <div class="input-group">
                                <input type="number" class="form-control montant-ttc" readonly>
                                <span class="input-group-text">FCFA</span>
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
                plafondInfo.querySelector('small').textContent = `Plafond maximum: ${plafond} FCFA`;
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
            document.querySelector(`.montant-tva-${index}`).textContent = montantTVA.toFixed(2) + ' FCFA';
            
            // Vérifier le plafond
            const select = document.querySelector(`[name="depenses[${index}][type_depense_id]"]`);
            const selectedOption = select.options[select.selectedIndex];
            const plafond = parseFloat(selectedOption.dataset.plafond);
            
            if (plafond && montantTTC > plafond) {
                const plafondInfo = document.querySelector(`.plafond-info-${index} small`);
                plafondInfo.textContent = `⚠️ Montant supérieur au plafond (${plafond} FCFA)`;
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
                const montantTVA = montantTVAText ? parseFloat(montantTVAText.textContent.replace(' FCFA', '')) : 0;
                
                totalHT += montantHT;
                totalTVA += montantTVA;
                totalTTC += montantTTC;
            });
            
            document.getElementById('total-ht').textContent = totalHT.toFixed(2) + ' FCFA';
            document.getElementById('total-tva').textContent = totalTVA.toFixed(2) + ' FCFA';
            document.getElementById('total-ttc').textContent = totalTTC.toFixed(2) + ' FCFA';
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
        });
        
    </script>
    <script>
document.querySelectorAll('.type-depense').forEach(select => {
    select.addEventListener('change', function() {
        const index = this.dataset.index;
        const option = this.options[this.selectedIndex];

        const ht = parseFloat(option.dataset.plafond) || 0;
        const tva = parseFloat(option.dataset.tva) || 0;

        const ttc = ht + (ht * tva / 100);

        // Afficher le TTC pour l'utilisateur
        document.getElementById('montant_ttc_' + index).value = ttc.toLocaleString('fr-FR', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

        // Remplir le champ caché HT pour le backend
        document.getElementById('montant_ht_' + index).value = ht;
    });
});

</script>

<script>
document.querySelectorAll('.type-depense').forEach(select => {
    select.addEventListener('change', function() {
        const index = this.dataset.index;
        const option = this.options[this.selectedIndex];

        const ht = parseFloat(option.dataset.plafond) || 0;
        const tva = parseFloat(option.dataset.tva) || 0;

        const ttc = ht + (ht * tva / 100);

        // Afficher le TTC pour l'utilisateur
        document.getElementById('montant_ttc_' + index).value = ttc.toLocaleString('fr-FR', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

        // Remplir le champ caché HT pour le backend
        document.getElementById('montant_ht_' + index).value = ht;
    });
});

// Calculate total dynamically from depenses relationship
document.addEventListener('DOMContentLoaded', function() {
    calculerEtAfficherTotal();
});

function calculerEtAfficherTotal() {
    // Calculate total from existing notes by summing up their depenses
    @php
        $montantTotal = 0;
        $toutesLesNotes = \App\Models\NoteFrais::with('depenses.typeDepense')->get();
        foreach($toutesLesNotes as $note) {
            foreach($note->depenses as $depense) {
                if($depense->typeDepense && $depense->typeDepense->plafond_montant) {
                    $tauxTVA = $depense->typeDepense->taux_tva_defaut ?? 0;
                    $montantTTC = $depense->typeDepense->plafond_montant + ($depense->typeDepense->plafond_montant * $tauxTVA / 100);
                    $montantTotal += $montantTTC;
                }
            }
        }
    @endphp
    
    const total = {{ $montantTotal }};
    
    document.getElementById('montant-total-display').innerHTML = 
        new Intl.NumberFormat('fr-FR', { 
            minimumFractionDigits: 2, 
            maximumFractionDigits: 2 
        }).format(total) + ' FCFA';
}

// Fonction appelée après ajout/modification/suppression d'une note
function actualiserTotal() {
    // Recharger les données ou faire un appel AJAX
    location.reload(); // Simple mais pas optimal
}
</script>
</body>
</html>