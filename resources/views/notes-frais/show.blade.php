<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Note de Frais {{ $noteFrais->numero }} - MarineAgencie</title>

    <!-- Bootstrap CSS et JS -->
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
        .card-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        .status-badge {
            font-size: 0.9rem;
            padding: 0.5rem 1rem;
            border-radius: 25px;
            font-weight: 500;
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
            top: 5px;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #667eea;
        }
        .expense-card {
            border-left: 4px solid #667eea;
            margin-bottom: 15px;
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
    </style>
</head>
<body class="bg-light">

    <!-- Sidebar -->
    <x-sidebar />

    <!-- Main Content -->
    <div class="main-content" style="margin-left: 250px;">
        <!-- Header -->
        <x-header />

        <!-- Content -->
        <div class="content-area p-4" style="margin-top: 100px;">
            
            <!-- Messages d'alerte -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Accueil</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('notes-frais.index') }}">Notes de Frais</a></li>
                    <li class="breadcrumb-item active">{{ $noteFrais->numero }}</li>
                </ol>
            </nav>

         
            <div class="card card-hover mb-4">
                <div class="card-header gradient-header">
                    <div class="row align-items-center">
                        <div class="col">
                            <h4 class="mb-0">
                                <i class="bi bi-receipt-cutoff me-2"></i>
                                Note de Frais {{ $noteFrais->numero }}
                            </h4>
                            <p class="mb-0 mt-1 opacity-75">
                               Créée le {{ $noteFrais->date ? $noteFrais->date->format('d/m/Y') : $noteFrais->created_at->format('d/m/Y') }}
                            </p>
                        </div>
                        <div class="col-auto">
                            <span class="badge status-badge {{ $noteFrais->statut_badge }} fs-6">
                                {{ ucfirst($noteFrais->statut) }}
                            </span>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6><i class="bi bi-person me-2"></i>Employé</h6>
                            @if($noteFrais->employe)
                                <div class="d-flex align-items-center mb-3">
                                    <div class="avatar bg-primary text-white rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                        {{ substr($noteFrais->employe->prenom ?? 'N', 0, 1) }}{{ substr($noteFrais->employe->nom ?? 'A', 0, 1) }}
                                    </div>
                                    <div>
                                        <div class="fw-bold">{{ $noteFrais->employe->nom_complet ?? $noteFrais->employe->nom . ' ' . $noteFrais->employe->prenom }}</div>
                                        <small class="text-muted">{{ $noteFrais->employe->poste ?? 'N/A' }}</small><br>
                                        <small class="text-muted">{{ $noteFrais->employe->email ?? 'N/A' }}</small>
                                    </div>
                                </div>
                            @else
                                <div class="alert alert-warning">
                                    <i class="bi bi-exclamation-triangle"></i> Aucun employé associé
                                </div>
                            @endif

                            <h6><i class="bi bi-calendar me-2"></i>Date</h6>
                            <p class="mb-3">{{ $noteFrais->date ? $noteFrais->date->format('d/m/Y') : $noteFrais->created_at->format('d/m/Y') }}</p>

                            @if($noteFrais->objet)
                                <h6><i class="bi bi-file-text me-2"></i>Objet</h6>
                                <p class="mb-3">{{ $noteFrais->objet }}</p>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <h6><i class="bi bi-calculator me-2"></i>Montants</h6>
                            <div class="row text-center">
                                <div class="col-4">
                                    <div class="border rounded p-2 bg-light">
                                        <small class="text-muted d-block">HT</small>
                                        <strong>{{ number_format($noteFrais->total_ht, 2, ',', ' ') }} FCFA</strong>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="border rounded p-2 bg-light">
                                        <small class="text-muted d-block">TVA</small>
                                        <strong>{{ number_format($noteFrais->total_tva, 2, ',', ' ') }} FCFA</strong>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="border rounded p-2 bg-primary text-white">
                                        <small class="d-block opacity-75">TTC</small>
                                        <strong>{{ number_format($noteFrais->total_ttc, 2, ',', ' ') }} FCFA</strong>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-3">
                                <h6><i class="bi bi-clock me-2"></i>Informations</h6>
                                <p class="mb-1">
                                    <small class="text-muted">Créée le:</small> 
                                    {{ $noteFrais->created_at->format('d/m/Y à H:i') }}
                                </p>
                                @if($noteFrais->date_soumission)
                                    <p class="mb-1">
                                        <small class="text-muted">Soumise le:</small> 
                                        {{ $noteFrais->date_soumission->format('d/m/Y à H:i') }}
                                    </p>
                                @endif
                                @if($noteFrais->validateur)
                                    <h6 class="mt-3"><i class="bi bi-check-circle me-2"></i>Validé par</h6>
                                    <p class="mb-1">{{ $noteFrais->validateur->name }}</p>
                                    @if($noteFrais->date_validation)
                                        <small class="text-muted">Le {{ $noteFrais->date_validation->format('d/m/Y à H:i') }}</small>
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card card-hover mb-4">
                <div class="card-body">
                    <div class="d-flex gap-2 flex-wrap">
                        @if($noteFrais->statut === 'brouillon' && $noteFrais->createur_id === auth()->id())
                            <a href="{{ route('notes-frais.edit', $noteFrais->id) }}" class="btn btn-warning">
                                <i class="bi bi-pencil me-2"></i>Modifier
                            </a>
                            <form method="POST" action="{{ route('notes-frais.soumettre', $noteFrais->id) }}" class="d-inline">
                                @csrf
                                <button class="btn btn-gradient" onclick="return confirm('Soumettre cette note pour validation ?')">
                                    <i class="bi bi-send me-2"></i>Soumettre
                                </button>
                            </form>
                        @endif

                        @if($noteFrais->statut === 'soumise')
                            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#validerModal">
                                <i class="bi bi-check-lg me-2"></i>Valider
                            </button>
                            <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#refuserModal">
                                <i class="bi bi-x-lg me-2"></i>Refuser
                            </button>
                        @endif

                        @if($noteFrais->statut === 'validee')
                            <form method="POST" action="{{ route('notes-frais.rembourser', $noteFrais->id) }}" class="d-inline">
                                @csrf
                                <button class="btn btn-info" onclick="return confirm('Marquer comme remboursée ?')">
                                    <i class="bi bi-cash me-2"></i>Rembourser
                                </button>
                            </form>
                        @endif

                        <a href="{{ route('notes-frais.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-2"></i>Retour
                        </a>
                    </div>
                </div>
            </div>

         
            <div class="card card-hover mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="bi bi-list-ul me-2"></i>Détail des Dépenses</h5>
                </div>
                <div class="card-body">
                    @forelse($noteFrais->depenses as $depense)
                        <div class="card expense-card">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-md-8">
                                        <div class="d-flex align-items-center mb-2">
                                            @if($depense->typeDepense)
                                                <span class="badge bg-secondary me-2">{{ $depense->typeDepense->nom }}</span>
                                            @endif
                                            <small class="text-muted">{{ $depense->date_depense ? $depense->date_depense->format('d/m/Y') : 'N/A' }}</small>
                                        </div>
                                        <p class="mb-2">{{ $depense->description }}</p>
                                        <div class="d-flex gap-3">
                                            <small class="text-muted">
                                                <i class="bi bi-credit-card me-1"></i>
                                                {{ ucfirst(str_replace('_', ' ', $depense->moyen_paiement ?? 'N/A')) }}
                                            </small>
                                            @if($depense->justificatif_path)
                                                <small>
                                                    <a href="{{ asset('storage/' . $depense->justificatif_path) }}" target="_blank" class="text-primary">
                                                        <i class="bi bi-file-earmark-pdf me-1"></i>Voir justificatif
                                                    </a>
                                                </small>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-4 text-end">
                                        <div class="mb-1">
                                            <small class="text-muted">HT:</small>
                                            <strong>{{ number_format($depense->montant_ht, 2, ',', ' ') }} FCFA</strong>
                                        </div>
                                        @if($depense->avec_tva && $depense->montant_tva > 0)
                                            <div class="mb-1">
                                                <small class="text-muted">TVA ({{ $depense->taux_tva ?? 0 }}%):</small>
                                                <span>{{ number_format($depense->montant_tva, 2, ',', ' ') }} FCFA</span>
                                            </div>
                                        @endif
                                        <div>
                                            <small class="text-muted">TTC:</small>
                                            <strong class="fs-5 text-primary">{{ number_format($depense->montant_ttc, 2, ',', ' ') }} FCFA</strong>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4">
                            <i class="bi bi-inbox fs-1 text-muted"></i>
                            <p class="text-muted mt-2">Aucune dépense trouvée</p>
                        </div>
                    @endforelse
                </div>
            </div>

           
            @if($noteFrais->motif_refus)
                <div class="card card-hover border-danger mb-4">
                    <div class="card-header bg-danger text-white">
                        <h5 class="mb-0"><i class="bi bi-x-circle me-2"></i>Motif de Refus</h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-0">{{ $noteFrais->motif_refus }}</p>
                        @if($noteFrais->date_refus)
                            <small class="text-muted">Refusée le {{ $noteFrais->date_refus->format('d/m/Y à H:i') }}</small>
                        @endif
                    </div>
                </div>
            @endif

            @if($noteFrais->commentaire_validation)
                <div class="card card-hover border-success mt-3">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="bi bi-chat-dots me-2"></i>Commentaire de Validation</h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-0">{{ $noteFrais->commentaire_validation }}</p>
                    </div>
                </div>
            @endif
        </div>
    </div>

    
    <div class="modal fade" id="validerModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title"><i class="bi bi-check-circle me-2"></i>Valider la Note de Frais</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="{{ route('notes-frais.valider', $noteFrais->id) }}">
                    @csrf
                    <div class="modal-body">
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-2"></i>
                            Vous êtes sur le point de valider cette note de frais d'un montant de 
                            <strong>{{ number_format($noteFrais->total_ttc, 2, ',', ' ') }} FCFA</strong>.
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Commentaire (optionnel)</label>
                            <textarea name="commentaire" class="form-control" rows="3" placeholder="Ajoutez un commentaire..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-check-circle me-2"></i>Valider
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

 
    <div class="modal fade" id="refuserModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title"><i class="bi bi-x-circle me-2"></i>Refuser la Note de Frais</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="{{ route('notes-frais.refuser', $noteFrais->id) }}">
                    @csrf
                    <div class="modal-body">
                        <div class="alert alert-warning">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            Vous êtes sur le point de refuser cette note de frais. Cette action nécessite un motif.
                        </div>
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

</body>
</html>