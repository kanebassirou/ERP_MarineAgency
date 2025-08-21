@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>Liste des Achats</h4>
                    <a href="{{ route('achats.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Nouvel Achat
                    </a>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>N° Demande</th>
                                    <th>Fournisseur</th>
                                    <th>Produit</th>
                                    <th>Montant</th>
                                    <th>Date</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($achats as $achat)
                                    <tr>
                                        <td>{{ $achat->numero_demande }}</td>
                                        <td>{{ $achat->fournisseur->nom ?? 'N/A' }}</td>
                                        <td>{{ $achat->produit }}</td>
                                        <td>{{ number_format($achat->montant, 0, ',', ' ') }} {{ $achat->devise }}</td>
                                        <td>{{ $achat->date_demande->format('d/m/Y') }}</td>
                                        <td>
                                            @if($achat->statut === 'En attente')
                                                <span class="badge bg-warning">En attente</span>
                                            @elseif($achat->statut === 'Validé')
                                                <span class="badge bg-success">Validé</span>
                                            @else
                                                <span class="badge bg-danger">Annulé</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('achats.show', $achat) }}" class="btn btn-sm btn-outline-primary" title="Voir">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <a href="{{ route('achats.edit', $achat) }}" class="btn btn-sm btn-outline-warning" title="Modifier">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                @if($achat->statut === 'Validé')
                                                    <a href="{{ route('achats.creer-facture', $achat) }}" class="btn btn-sm btn-outline-success" title="Créer Facture">
                                                        <i class="bi bi-receipt"></i>
                                                    </a>
                                                @endif
                                                <form action="{{ route('achats.destroy', $achat) }}" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet achat ?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted">Aucun achat trouvé</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-center">
                        {{ $achats->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
