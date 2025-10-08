<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ship Chandler - Bons d’entrée</title>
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
            <h1 class="fw-bold">Ship Chandler</h1>
            <p class="text-muted">Bons d’entrée de marchandises (magasin – provenance navire)</p>
          </div>
          <a href="{{ route('ship-chandler.create') }}" class="btn btn-dark"><i class="fas fa-plus"></i> Nouveau bon</a>
        </div>

        <div class="card">
          <div class="card-body">
            <ul class="nav nav-pills mb-3">
              <li class="nav-item">
                <a class="nav-link active" data-bs-toggle="tab" href="#sc-entrees">
                  <i class="fas fa-download"></i> Bons d’entrée
                </a>
              </li>
              <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#sc-sorties">
                  <i class="fas fa-upload"></i> Bons de sortie
                </a>
              </li>
              <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#sc-marchandises">
                  <i class="bi bi-box-seam"></i> Marchandises
                </a>
              </li>
            </ul>

            <div class="tab-content">
              <div class="tab-pane fade show active" id="sc-entrees">
                <div class="d-flex justify-content-between align-items-center mb-3">
                  <h5 class="mb-0">Bons d’entrée (provenance navire)</h5>
                  <a href="{{ route('ship-chandler.create') }}" class="btn btn-sm btn-dark">
                    <i class="fas fa-plus"></i> Nouveau bon
                  </a>
                </div>
                <div class="table-responsive">
                  <table class="table table-hover mb-0">
                    <thead class="table-light">
                      <tr>
                        <th>Numéro</th>
                        <th>Date/Heure</th>
                        <th>Type</th>
                        <th>Navire</th>
                        <th>Manifeste</th>
                        <th>BL</th>
                        <th>Statut</th>
                        <th>Actions</th>
                      </tr>
                    </thead>
                    <tbody>
                      @forelse($entries as $entry)
                        <tr>
                          <td><code>{{ $entry->numero_bon }}</code></td>
                          <td>{{ optional($entry->date_emission)->format('d/m/Y') }} {{ optional($entry->heure_emission)->format('H:i') }}</td>
                          <td>{{ ucfirst($entry->type_entree) }}</td>
                          <td>{{ $entry->navire_nom ?? '-' }}</td>
                          <td>{{ $entry->numero_manifeste_maritime ?? '-' }}</td>
                          <td>{{ $entry->numero_connaissement ?? '-' }}</td>
                          <td>
                            <span class="badge bg-{{ $entry->statut=='brouillon'?'secondary':($entry->statut=='valide'?'success':'dark') }}">{{ ucfirst($entry->statut) }}</span>
                          </td>
                          <td>
                            <a class="btn btn-sm btn-outline-primary" href="{{ route('ship-chandler.show', $entry) }}" title="Voir">
                              <i class="bi bi-eye"></i>
                            </a>
                            <a class="btn btn-sm btn-outline-secondary" href="{{ route('ship-chandler.edit', $entry) }}" title="Modifier">
                              <i class="bi bi-pencil"></i>
                            </a>
                            <form method="POST" action="{{ route('ship-chandler.destroy', $entry) }}" class="d-inline" onsubmit="return confirm('Supprimer ce bon d\'entrée ?');">
                              @csrf
                              @method('DELETE')
                              <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer">
                                <i class="bi bi-trash"></i>
                              </button>
                            </form>
                          </td>
                        </tr>
                      @empty
                        <tr>
                          <td colspan="8" class="text-center py-4 text-muted">Aucun bon d’entrée</td>
                        </tr>
                      @endforelse
                    </tbody>
                  </table>
                </div>
                <div class="card-footer">
                  {{ $entries->links() }}
                </div>
              </div>

              <div class="tab-pane fade" id="sc-sorties">
                <div class="d-flex justify-content-between align-items-center mb-3">
                  <h5 class="mb-0">Bons de sortie</h5>
                  <a href="{{ route('bons-de-sortie.create', ['from' => 'ship-chandler']) }}" class="btn btn-sm btn-dark">
                    <i class="fas fa-plus"></i> Nouveau bon
                  </a>
                </div>
                <div class="table-responsive">
                  <table class="table table-hover mb-0">
                    <thead class="table-light">
                      <tr>
                        <th>Numéro</th>
                        <th>Date/Heure</th>
                        <th>Type</th>
                        <th>Destination</th>
                        <th>Destinataire</th>
                        <th>Transporteur</th>
                        <th>Statut</th>
                        <th>Actions</th>
                      </tr>
                    </thead>
                    <tbody>
                      @forelse($bonsSortie ?? [] as $bon)
                        <tr>
                          <td><code>{{ $bon->numero_bon }}</code></td>
                          <td>{{ optional($bon->date_emission)->format('d/m/Y') }} {{ optional($bon->heure_emission)->format('H:i') }}</td>
                          <td>{{ ucfirst($bon->type_sortie) }}</td>
                          <td>{{ $bon->destination_finale ?? '-' }}</td>
                          <td>{{ $bon->destinataire_nom ?? '-' }}</td>
                          <td>{{ $bon->transporteur_externe ?? '-' }}</td>
                          <td>
                            <span class="badge bg-{{ $bon->statut=='brouillon'?'secondary':($bon->statut=='valide'?'success':'dark') }}">{{ ucfirst($bon->statut) }}</span>
                          </td>
                          <td>
                            <a class="btn btn-sm btn-outline-primary" href="{{ route('bons-de-sortie.show', $bon) }}" title="Voir">
                              <i class="bi bi-eye"></i>
                            </a>
                            <a class="btn btn-sm btn-outline-secondary" href="{{ route('bons-de-sortie.edit', $bon) }}?from=ship-chandler" title="Modifier">
                              <i class="bi bi-pencil"></i>
                            </a>
                            <form method="POST" action="{{ route('bons-de-sortie.destroy', $bon) }}?from=ship-chandler" class="d-inline" onsubmit="return confirm('Supprimer ce bon de sortie ?');">
                              @csrf
                              @method('DELETE')
                              <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer">
                                <i class="bi bi-trash"></i>
                              </button>
                            </form>
                          </td>
                        </tr>
                      @empty
                        <tr>
                          <td colspan="8" class="text-center py-4 text-muted">Aucun bon de sortie</td>
                        </tr>
                      @endforelse
                    </tbody>
                  </table>
                </div>
                <div class="card-footer">
                  {{ isset($bonsSortie) ? $bonsSortie->links() : '' }}
                </div>
              </div>

              <div class="tab-pane fade" id="sc-marchandises">
                @if(session('success'))
                  <div class="alert alert-success py-2 mb-3">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                  <div class="alert alert-danger py-2 mb-3">{{ session('error') }}</div>
                @endif
                <div class="row g-3">
                  <div class="col-12 col-xl-6">
                    <div class="card h-100">
                      <div class="card-header d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">Marchandises livrées (entrées)</h6>
                        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addMarchandiseModal" data-type="entree">
                          <i class="bi bi-plus"></i>
                        </button>
                      </div>
                      <div class="table-responsive">
                        <table class="table table-sm table-hover mb-0">
                          <thead class="table-light">
                            <tr>
                              <th>Bon</th>
                              <th>Désignation</th>
                              <th>Unité</th>
                              <th>Qté</th>
                              <th>Date</th>
                            </tr>
                          </thead>
                          <tbody>
                          @forelse($entryItems ?? [] as $it)
                            <tr>
                              <td><a href="{{ route('ship-chandler.show', $it->ship_chandler_entry_id) }}">{{ $it->entry->numero_bon ?? '-' }}</a></td>
                              <td>{{ $it->designation }}</td>
                              <td>{{ $it->unite ?? '-' }}</td>
                              <td>{{ $it->quantite }}</td>
                              <td>{{ optional($it->created_at)->format('d/m/Y') }}</td>
                            </tr>
                          @empty
                            <tr><td colspan="5" class="text-center text-muted">Aucune marchandise livrée</td></tr>
                          @endforelse
                          </tbody>
                        </table>
                      </div>
                      <div class="card-footer">{{ isset($entryItems) ? $entryItems->links() : '' }}</div>
                    </div>
                  </div>
                  <div class="col-12 col-xl-6">
                    <div class="card h-100">
                      <div class="card-header d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">Marchandises expédiées (sorties)</h6>
                        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addMarchandiseModal" data-type="sortie">
                          <i class="bi bi-plus"></i>
                        </button>
                      </div>
                      <div class="table-responsive">
                        <table class="table table-sm table-hover mb-0">
                          <thead class="table-light">
                            <tr>
                              <th>Bon</th>
                              <th>Désignation</th>
                              <th>Unité</th>
                              <th>Qté</h>
                              <th>Date</th>
                            </tr>
                          </thead>
                          <tbody>
                          @forelse($sortieItems ?? [] as $it)
                            <tr>
                              <td><a href="{{ route('bons-de-sortie.show', $it->bon_sortie_id) }}">{{ optional($it->bonSortie)->numero_bon ?? '-' }}</a></td>
                              <td>{{ $it->designation }}</td>
                              <td>{{ $it->unite ?? '-' }}</td>
                              <td>{{ $it->quantite }}</td>
                              <td>{{ optional($it->created_at)->format('d/m/Y') }}</td>
                            </tr>
                          @empty
                            <tr><td colspan="5" class="text-center text-muted">Aucune marchandise expédiée</td></tr>
                          @endforelse
                          </tbody>
                        </table>
                      </div>
                      <div class="card-footer">{{ isset($sortieItems) ? $sortieItems->links() : '' }}</div>
                    </div>
                  </div>
                </div>
              </div>
              <!-- Modal ajout marchandise -->
              <div class="modal fade" id="addMarchandiseModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                  <form method="POST" action="{{ route('ship-chandler.items.store') }}" class="modal-content">
                    @csrf
                    <div class="modal-header">
                      <h5 class="modal-title">Ajouter une marchandise</h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                      <div class="mb-3">
                        <label class="form-label">Type</label>
                        <select name="type" id="mcType" class="form-select" required>
                          <option value="entree">Entrée</option>
                          <option value="sortie">Sortie</option>
                        </select>
                      </div>
                      <div class="mb-3">
                        <label class="form-label">Bon cible (ID ou Numéro)</label>
                        <input list="bonsSuggestions" type="text" class="form-control" name="bon_ref" id="mcBonRef" required placeholder="Ex: 12 ou SCE202510001">
                        <datalist id="bonsSuggestions">
                          @foreach(($bonsEntreesValides ?? collect()) as $b)
                            <option value="{{ $b->numero_bon }}">Entrée #{{ $b->id }}</option>
                          @endforeach
                          @foreach(($bonsSortiesValides ?? collect()) as $b)
                            <option value="{{ $b->numero_bon }}">Sortie #{{ $b->id }}</option>
                          @endforeach
                        </datalist>
                        <small class="text-muted">Saisir ID ou numéro (respect casse inutile). Les derniers bons valides/clôturés sont proposés.</small>
                      </div>
                      <div class="mb-3">
                        <label class="form-label">Désignation</label>
                        <input type="text" class="form-control" name="designation" required>
                      </div>
                      <div class="row g-2">
                        <div class="col">
                          <label class="form-label">Unité</label>
                          <input type="text" class="form-control" name="unite" placeholder="ex: kg">
                        </div>
                        <div class="col">
                          <label class="form-label">Quantité</label>
                          <input type="number" class="form-control" name="quantite" min="1" value="1" required>
                        </div>
                      </div>
                    </div>
                    <div class="modal-footer">
                      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                      <button type="submit" class="btn btn-primary">Enregistrer</button>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
<script>
  // Activer l'onglet en fonction du paramètre ?tab=sorties
  (function() {
    const params = new URLSearchParams(window.location.search);
    if (params.get('tab') === 'sorties') {
      const trigger = document.querySelector('a.nav-link[href="#sc-sorties"]');
      if (trigger) {
        // Bootstrap 5 Tab
        const tab = new bootstrap.Tab(trigger);
        tab.show();
      }
    }
  })();
  // Si on vient de la création/édition de bon de sortie, on peut forcer l'onglet via hash aussi
  if (window.location.hash === '#sc-sorties') {
    const trigger = document.querySelector('a.nav-link[href="#sc-sorties"]');
    if (trigger) {
      const tab = new bootstrap.Tab(trigger);
      tab.show();
    }
  }
</script>
<script>
  const addModal = document.getElementById('addMarchandiseModal');
  if (addModal) {
    addModal.addEventListener('show.bs.modal', function (event) {
      const button = event.relatedTarget;
      if (button && button.getAttribute('data-type')) {
        const type = button.getAttribute('data-type');
        const select = addModal.querySelector('#mcType');
        if (select) select.value = type;
      }
    });
  }
</script>
</html>
