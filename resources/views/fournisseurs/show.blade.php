@php($title = 'Fournisseur: ' . $fournisseur->nom)
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>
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
                    <h1 class="fw-bold mb-1"><i class="bi bi-truck me-2"></i>{{ $fournisseur->nom }}</h1>
                    <p class="text-muted mb-0">Fiche fournisseur & activités d'achats</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('fournisseurs.edit', $fournisseur) }}" class="btn btn-warning"><i class="bi bi-pencil"></i> Modifier</a>
                    <a href="{{ route('fournisseurs') }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Retour</a>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-12 col-lg-4">
                    <div class="card h-100">
                        <div class="card-header"><strong>Informations</strong></div>
                        <div class="card-body small">
                            <div class="mb-2"><span class="text-muted">Nom:</span> <strong>{{ $fournisseur->nom }}</strong></div>
                            <div class="mb-2"><span class="text-muted">Email:</span> <a href="mailto:{{ $fournisseur->email }}">{{ $fournisseur->email }}</a></div>
                            <div class="mb-2"><span class="text-muted">Téléphone:</span> <a href="tel:{{ $fournisseur->telephone }}">{{ $fournisseur->telephone }}</a></div>
                            @if($fournisseur->adresse)
                                <div class="mb-2"><span class="text-muted">Adresse:</span> {{ $fournisseur->adresse }}</div>
                            @endif
                            <div class="mb-2"><span class="text-muted">Ville:</span> {{ $fournisseur->ville ?? '—' }}</div>
                            <div class="mb-2"><span class="text-muted">Pays:</span> {{ $fournisseur->pays ?? '—' }}</div>
                            <div class="mb-2"><span class="text-muted">Code Postal:</span> {{ $fournisseur->code_postal ?? '—' }}</div>
                            <div class="mb-2"><span class="text-muted">Créé le:</span> {{ $fournisseur->created_at?->format('d/m/Y H:i') }}</div>
                            <div class="mb-2"><span class="text-muted">Mis à jour:</span> {{ $fournisseur->updated_at?->format('d/m/Y H:i') }}</div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-lg-8">
                    <div class="card h-100">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <strong>Achats / Commandes</strong>
                            <a href="{{ route('achats.create') }}?fournisseur_id={{ $fournisseur->id }}" class="btn btn-sm btn-primary"><i class="bi bi-plus"></i> Nouvel achat</a>
                        </div>
                        <div class="table-responsive" style="max-height:400px;">
                            <table class="table table-sm table-hover mb-0 align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>N°</th>
                                        <th>Date</th>
                                        <th>Statut</th>
                                        <th>Total (Estimé)</th>
                                        <th>Facture</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                @php($achats = $fournisseur->achats()->with('factureAchat','servicesAchat')->latest()->limit(50)->get())
                                @forelse($achats as $achat)
                                    <tr>
                                        <td><code>{{ $achat->numero }}</code></td>
                                        <td>{{ $achat->created_at?->format('d/m/Y') }}</td>
                                        <td>
                                            <span class="badge bg-{{ $achat->statut === 'Validé' ? 'success' : ($achat->statut === 'En attente' ? 'secondary' : 'dark') }}">{{ $achat->statut }}</span>
                                        </td>
                                        <td>
                                            {{ number_format($achat->getMontantTotal(), 0, ',', ' ') }} FCFA
                                        </td>
                                        <td>
                                            @if($achat->factureAchat)
                                                <a href="{{ route('factures-achats.show', $achat->factureAchat->id) }}" class="text-decoration-none">
                                                    <i class="bi bi-file-earmark-text"></i> {{ $achat->factureAchat->numero_facture ?? 'Facture' }}
                                                </a>
                                            @elseif($achat->canCreateFacture())
                                                <form action="{{ route('achats.creer-facture', $achat->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Générer la facture pour cet achat ?');">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-outline-success">Générer</button>
                                                </form>
                                            @else
                                                <span class="text-muted small">—</span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            <a href="{{ route('achats.show', $achat->id) }}" class="btn btn-sm btn-outline-primary" title="Voir"><i class="bi bi-eye"></i></a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">Aucun achat pour ce fournisseur</td>
                                    </tr>
                                @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
</body>
</html>
