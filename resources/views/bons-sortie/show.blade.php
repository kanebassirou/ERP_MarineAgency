<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Bon de sortie {{ $bon->numero_bon }}</title>
    @vite(['resources/css/app.scss', 'resources/js/app.js'])
</head>
<body class="bg-light">
<x-sidebar />

<div class="main-content" style="margin-left: 250px;">
    <x-header />
    <div class="content-area p-4" style="margin-top: 80px; min-height: calc(100vh - 80px);">
        <div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3">Bon de sortie {{ $bon->numero_bon }}</h1>
        <a href="{{ route('ship-chandler.index') }}#sc-sorties" class="btn btn-outline-secondary">Retour</a>
    </div>

    <div class="row g-3">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Informations générales</div>
                <div class="card-body">
                    <p><strong>Date émission:</strong> {{ optional($bon->date_emission)->format('d/m/Y') }}</p>
                    <p><strong>Heure émission:</strong> {{ optional($bon->heure_emission)->format('H:i') }}</p>
                    <p><strong>Type de sortie:</strong> {{ $bon->type_sortie ?? '-' }}</p>
                    @php
                        $badgeClass = match($bon->statut){
                            'en_preparation' => 'secondary',
                            'valide' => 'success',
                            'en_cours' => 'info',
                            'cloture' => 'dark',
                            default => 'secondary'
                        };
                    @endphp
                    <p><strong>Statut:</strong> <span class="badge bg-{{ $badgeClass }}">{{ ucfirst(str_replace('_',' ', $bon->statut)) }}</span></p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Destination</div>
                <div class="card-body">
                    <p><strong>Destination finale:</strong> {{ $bon->destination_finale ?? '-' }}</p>
                    <p><strong>Adresse:</strong> {{ $bon->adresse_destination ?? '-' }}</p>
                    <p><strong>Destinataire:</strong> {{ $bon->destinataire_nom ?? '-' }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Références</div>
                <div class="card-body">
                    <p><strong>Commande client:</strong> {{ $bon->reference_commande_client ?? '-' }}</p>
                    <p><strong>Facture associée:</strong> {{ $bon->numero_facture_associee ?? '-' }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Transport</div>
                <div class="card-body">
                    <p><strong>Transporteur:</strong> {{ $bon->transporteur_externe ?? '-' }}</p>
                    <p><strong>Chauffeur:</strong> {{ $bon->chauffeur_nom ?? '-' }}</p>
                    <p><strong>Plaque:</strong> {{ $bon->plaque_immatriculation ?? '-' }}</p>
                    <p><strong>Heure de départ:</strong> {{ optional($bon->heure_depart)->format('H:i') }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Informations logistiques</div>
                <div class="card-body">
                    <p><strong>Type d’emballage:</strong> {{ $bon->type_emballage ?? '-' }}</p>
                    <p><strong>Nombre de colis:</strong> {{ $bon->nombre_colis ?? '-' }}</p>
                    <p><strong>Numéro(s) colis / scellés:</strong> {{ $bon->numeros_colis_scelles ?? '-' }}</p>
                    <p><strong>Quai de chargement:</strong> {{ $bon->quai_chargement ?? '-' }}</p>
                    <p><strong>Moyen de chargement:</strong> {{ $bon->moyen_chargement ?? '-' }}</p>
                    <p><strong>Heure de chargement:</strong> {{ optional($bon->heure_chargement)->format('H:i') }}</p>
                </div>
            </div>
        </div>
        <div class="col-12" id="sc-items-sortie">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Marchandises de ce bon de sortie</h5>
                    <div class="d-flex gap-2">
                        <a href="{{ route('shipchandler.items.export', ['type'=>'sortie','bonId'=>$bon->id]) }}" class="btn btn-sm btn-outline-secondary">Export CSV</a>
                        @if(in_array($bon->statut, ['valide','en_cours','en_preparation']))
                            <button class="btn btn-sm btn-primary" data-bs-toggle="collapse" data-bs-target="#formAddItemSortie">+ Ajouter</button>
                        @endif
                    </div>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success py-2">{{ session('success') }}</div>
                    @endif
                    @if(session('error'))
                        <div class="alert alert-danger py-2">{{ session('error') }}</div>
                    @endif

                    @if(in_array($bon->statut, ['valide','en_cours','en_preparation']))
                        <div id="formAddItemSortie" class="collapse mb-3">
                            <form method="POST" action="{{ route('ship-chandler.items.store') }}" class="row g-2 align-items-end">
                                @csrf
                                <input type="hidden" name="type" value="sortie">
                                <input type="hidden" name="bon_ref" value="{{ $bon->numero_bon }}">
                                <div class="col-md-4">
                                    <label class="form-label mb-0 small">Désignation</label>
                                    <input type="text" name="designation" class="form-control form-control-sm" required>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label mb-0 small">Unité</label>
                                    <input type="text" name="unite" class="form-control form-control-sm" placeholder="(opt)">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label mb-0 small">Quantité</label>
                                    <input type="number" name="quantite" class="form-control form-control-sm" min="1" required>
                                </div>
                                <div class="col-md-2">
                                    <button class="btn btn-sm btn-success w-100">Enregistrer</button>
                                </div>
                            </form>
                        </div>
                    @endif

                    <div class="table-responsive mb-2">
                        <table class="table table-sm table-striped mb-0 align-middle">
                            <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Désignation</th>
                                <th>Unité</th>
                                <th class="text-end">Quantité</th>
                                <th>Date ajout</th>
                                <th class="text-end">Actions</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($items as $i => $item)
                                <tr>
                                    <td>{{ ($items->currentPage()-1)*$items->perPage() + $i + 1 }}</td>
                                    <td>{{ $item->designation }}</td>
                                    <td>{{ $item->unite ?? '-' }}</td>
                                    <td class="text-end fw-semibold">{{ $item->quantite }}</td>
                                    <td>{{ $item->created_at?->format('d/m/Y H:i') }}</td>
                                    <td class="text-end">
                                        @if(in_array($bon->statut, ['valide','en_cours','en_preparation']))
                                        <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#editItemSortieModal{{ $item->id }}">✎</button>
                                        <form action="{{ route('shipchandler.items.destroy',['type'=>'sortie','id'=>$item->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer cette marchandise ?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger">🗑</button>
                                        </form>
                                        @endif
                                    </td>
                                </tr>
                                @if(in_array($bon->statut, ['valide','en_cours','en_preparation']))
                                <div class="modal fade" id="editItemSortieModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-sm">
                                        <div class="modal-content">
                                            <form method="POST" action="{{ route('shipchandler.items.update',['type'=>'sortie','id'=>$item->id]) }}">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-header py-2"><h6 class="modal-title">Modifier marchandise</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                                <div class="modal-body py-2">
                                                    <div class="mb-2">
                                                        <label class="form-label small mb-0">Désignation</label>
                                                        <input type="text" name="designation" value="{{ $item->designation }}" class="form-control form-control-sm" required>
                                                    </div>
                                                    <div class="mb-2">
                                                        <label class="form-label small mb-0">Unité</label>
                                                        <input type="text" name="unite" value="{{ $item->unite }}" class="form-control form-control-sm">
                                                    </div>
                                                    <div class="mb-2">
                                                        <label class="form-label small mb-0">Quantité</label>
                                                        <input type="number" name="quantite" value="{{ $item->quantite }}" min="1" class="form-control form-control-sm" required>
                                                    </div>
                                                </div>
                                                <div class="modal-footer py-2">
                                                    <button type="submit" class="btn btn-sm btn-primary">Enregistrer</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                @endif
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-3">Aucune marchandise enregistrée.</td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-2">
                        <div class="small text-muted">Total Quantité: <strong>{{ $totalQuantite }}</strong></div>
                        <div>{{ $items->withQueryString()->fragment('sc-items-sortie')->links('custom.pagination') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
        </div>
    </div>
</div>
</body>
</html>
