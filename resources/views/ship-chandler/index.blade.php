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
          <div class="card-header">
            <h5 class="mb-0">Liste des bons</h5>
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
                    <a class="btn btn-sm btn-outline-primary" href="{{ route('ship-chandler.show', $entry) }}" title="Voir"><i class="bi bi-eye"></i></a>
                    <a class="btn btn-sm btn-outline-secondary" href="{{ route('ship-chandler.edit', $entry) }}" title="Modifier"><i class="bi bi-pencil"></i></a>
                    <form method="POST" action="{{ route('ship-chandler.destroy', $entry) }}" class="d-inline" onsubmit="return confirm('Supprimer ce bon d\'entrée ?');">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer"><i class="bi bi-trash"></i></button>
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
      </div>
    </div>
  </div>
</body>
</html>
