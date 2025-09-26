<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Bons de sortie</title>
    @vite(['resources/css/app.scss', 'resources/js/app.js'])
</head>
<body class="bg-light">
<x-sidebar />

<div class="main-content" style="margin-left: 250px;">
    <x-header />
    <div class="content-area p-4" style="margin-top: 80px; min-height: calc(100vh - 80px);">
        <div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3">Bons de sortie</h1>
        <a href="{{ route('bons-de-sortie.create') }}" class="btn btn-dark">Nouveau bon</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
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
                    <th></th>
                </tr>
                </thead>
                <tbody>
                @forelse($bons as $bon)
                    <tr>
                        <td><code>{{ $bon->numero_bon }}</code></td>
                        <td>{{ optional($bon->date_emission)->format('d/m/Y') }} {{ optional($bon->heure_emission)->format('H:i') }}</td>
                        <td>{{ ucfirst($bon->type_sortie ?? '-') }}</td>
                        <td>{{ $bon->destination_finale ?? '-' }}</td>
                        <td>{{ $bon->destinataire_nom ?? '-' }}</td>
                        <td>{{ $bon->transporteur_externe ?? '-' }}</td>
                        <td><span class="badge bg-secondary">{{ ucfirst(str_replace('_',' ', $bon->statut)) }}</span></td>
                        <td>
                            <a href="{{ route('bons-de-sortie.show', $bon) }}" class="btn btn-sm btn-outline-primary" title="Voir">Voir</a>
                            <a href="{{ route('bons-de-sortie.edit', $bon) }}" class="btn btn-sm btn-outline-secondary" title="Modifier">Modifier</a>
                            <form method="POST" action="{{ route('bons-de-sortie.destroy', $bon) }}" class="d-inline" onsubmit="return confirm('Supprimer ce bon de sortie ?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" title="Supprimer">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">Aucun bon de sortie</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer">
            {{ $bons->links() }}
        </div>
    </div>
        </div>
    </div>
</div>
</body>
</html>
