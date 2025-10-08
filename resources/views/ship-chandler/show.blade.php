<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Bon d’entrée {{ $entry->numero_bon }} - Ship Chandler</title>
  @vite(['resources/css/app.scss','resources/js/app.js'])
</head>
<body class="bg-light">
  <x-sidebar />
  <div class="main-content" style="margin-left:250px;">
    <x-header />
    <div class="content-area p-4" style="margin-top:80px; min-height:calc(100vh - 80px);">
      <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
          <div>
            <h1 class="fw-bold">Bon d’entrée</h1>
            <p class="text-muted">Référence <code>{{ $entry->numero_bon }}</code></p>
          </div>
          <a href="{{ route('ship-chandler.index') }}" class="btn btn-secondary">Retour</a>
        </div>

        <div class="card mb-3">
          <div class="card-header"><h5 class="mb-0">Informations générales</h5></div>
          <div class="card-body">
            <div class="row">
              <div class="col-md-4"><strong>Numéro du bon</strong><div>{{ $entry->numero_bon }}</div></div>
              <div class="col-md-4"><strong>Date d’émission</strong><div>{{ $entry->date_emission?->format('d/m/Y') }}</div></div>
              <div class="col-md-4"><strong>Heure d’émission</strong><div>{{ $entry->heure_emission?->format('H:i') }}</div></div>
            </div>
            <div class="row mt-2">
              <div class="col-md-4"><strong>Type d’entrée</strong><div>{{ ucfirst($entry->type_entree) }}</div></div>
              <div class="col-md-4"><strong>Statut</strong><div><span class="badge bg-{{ $entry->statut=='brouillon'?'secondary':($entry->statut=='valide'?'success':'dark') }}">{{ ucfirst($entry->statut) }}</span></div></div>
            </div>
          </div>
        </div>

        <div class="card mb-3">
          <div class="card-header"><h5 class="mb-0">Navire</h5></div>
          <div class="card-body">
            <div class="row">
              <div class="col-md-4"><strong>Nom du navire</strong><div>{{ $entry->navire_nom ?? '-' }}</div></div>
              <div class="col-md-2"><strong>Pavillon</strong><div>{{ $entry->navire_pavillon ?? '-' }}</div></div>
              <div class="col-md-2"><strong>IMO/MMSI</strong><div>{{ $entry->navire_imo_mmsi ?? '-' }}</div></div>
              <div class="col-md-4"><strong>Port d’origine</strong><div>{{ $entry->port_origine ?? '-' }}</div></div>
            </div>
            <div class="row mt-2">
              <div class="col-md-4"><strong>Date arrivée</strong><div>{{ $entry->date_arrivee_navire?->format('d/m/Y') ?? '-' }}</div></div>
              <div class="col-md-4"><strong>Heure arrivée</strong><div>{{ $entry->heure_arrivee_navire?->format('H:i') ?? '-' }}</div></div>
            </div>
          </div>
        </div>

        <div class="card mb-3">
          <div class="card-header"><h5 class="mb-0">Documents & transport</h5></div>
          <div class="card-body">
            <div class="row">
              <div class="col-md-4"><strong>Manifeste maritime</strong><div>{{ $entry->numero_manifeste_maritime ?? '-' }}</div></div>
              <div class="col-md-4"><strong>Connaissement (BL)</strong><div>{{ $entry->numero_connaissement ?? '-' }}</div></div>
              <div class="col-md-4"><strong>Conteneur</strong><div>{{ $entry->numero_conteneur ?? '-' }}</div></div>
            </div>
            <div class="row mt-2">
              <div class="col-md-6"><strong>Transporteur</strong><div>{{ $entry->transporteur ?? '-' }}</div></div>
              <div class="col-md-6"><strong>Agent maritime</strong><div>{{ $entry->agent_maritime ?? '-' }}</div></div>
            </div>
          </div>
        </div>

        <div class="card mb-3">
          <div class="card-header"><h5 class="mb-0">Réception</h5></div>
          <div class="card-body">
            <div class="row">
              <div class="col-md-4"><strong>Magasin de destination</strong><div>{{ $entry->magasin_destination ?? '-' }}</div></div>
              <div class="col-md-4"><strong>Réceptionnaire</strong><div>{{ $entry->receptionnaire_nom ?? '-' }}</div></div>
            </div>
          </div>
        </div>

        <div class="card mb-3">
          <div class="card-header"><h5 class="mb-0">Informations logistiques</h5></div>
          <div class="card-body">
            <div class="row">
              <div class="col-md-4"><strong>Type d’emballage</strong><div>{{ $entry->type_emballage ?? '-' }}</div></div>
              <div class="col-md-4"><strong>Nombre de colis</strong><div>{{ $entry->nombre_colis ?? '-' }}</div></div>
              <div class="col-md-4"><strong>Numéro(s) colis / scellés</strong><div>{{ $entry->numeros_colis_scelles ?? '-' }}</div></div>
            </div>
            <div class="row mt-2">
              <div class="col-md-4"><strong>Quai de chargement</strong><div>{{ $entry->quai_chargement ?? '-' }}</div></div>
              <div class="col-md-4"><strong>Moyen de chargement</strong><div>{{ $entry->moyen_chargement ?? '-' }}</div></div>
              <div class="col-md-4"><strong>Heure de chargement</strong><div>{{ optional($entry->heure_chargement)->format('H:i') ?? '-' }}</div></div>
            </div>
          </div>
        </div>

        <div class="card mb-4" id="sc-items">
          <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Marchandises de ce bon</h5>
            <div class="d-flex gap-2">
              <a href="{{ route('shipchandler.items.export', ['type'=>'entree','bonId'=>$entry->id]) }}" class="btn btn-sm btn-outline-secondary">Export CSV</a>
              @if($entry->statut === 'valide')
                <button class="btn btn-sm btn-primary" data-bs-toggle="collapse" data-bs-target="#formAddItem">+ Ajouter</button>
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

            @if($entry->statut === 'valide')
              <div id="formAddItem" class="collapse mb-3">
                <form method="POST" action="{{ route('ship-chandler.items.store') }}" class="row g-2 align-items-end">
                  @csrf
                  <input type="hidden" name="type" value="entree">
                  <input type="hidden" name="bon_ref" value="{{ $entry->numero_bon }}">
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
              <table class="table table-sm table-striped align-middle mb-0">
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
                  @forelse($items as $idx => $item)
                    <tr>
                      <td>{{ ($items->currentPage()-1)*$items->perPage() + $idx + 1 }}</td>
                      <td>{{ $item->designation }}</td>
                      <td>{{ $item->unite ?? '-' }}</td>
                      <td class="text-end fw-semibold">{{ $item->quantite }}</td>
                      <td>{{ $item->created_at?->format('d/m/Y H:i') }}</td>
                      <td class="text-end">
                        @if($entry->statut === 'valide')
                        <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#editItemModal{{ $item->id }}">✎</button>
                        <form action="{{ route('shipchandler.items.destroy',['type'=>'entree','id'=>$item->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer cette marchandise ?')">
                          @csrf
                          @method('DELETE')
                          <button class="btn btn-sm btn-outline-danger">🗑</button>
                        </form>
                        @endif
                      </td>
                    </tr>
                    @if($entry->statut === 'valide')
                    <div class="modal fade" id="editItemModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
                      <div class="modal-dialog modal-sm">
                        <div class="modal-content">
                          <form method="POST" action="{{ route('shipchandler.items.update',['type'=>'entree','id'=>$item->id]) }}">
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
                      <td colspan="5" class="text-muted text-center py-3">Aucune marchandise enregistrée pour ce bon.</td>
                    </tr>
                  @endforelse
                </tbody>
              </table>
            </div>
            <div class="d-flex justify-content-between align-items-center mt-2">
              <div class="small text-muted">Total Quantité: <strong>{{ $totalQuantite }}</strong></div>
              <div>{{ $items->withQueryString()->fragment('sc-items')->links('custom.pagination') }}</div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>
</body>
</html>
