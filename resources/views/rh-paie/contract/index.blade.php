@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h1 class="fw-bold">Gestion des Contrats</h1>
                    </div>
                    <div>
                        <a href="{{ route('contrat.create') }}" class="btn btn-primary">
                            <i class="bi bi-plus-circle"></i> Nouveau Contrat
                        </a>
                    </div>
                </div>

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="mb-3">Liste des Contrats</h5>

                        <div class="table-responsive">
                            <table class="table table-striped table-bordered align-middle">
                                <thead class="table-light">
                                <tr>
                                    <th>Employé</th>
                                    <th>Type de contrat</th>
                                    <th>Date Début</th>
                                    <th>Date de fin</th>
                                    <th>Salaire</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                                </thead>
                                <tbody>
                                @forelse($contracts as $contract)
                                    <tr>
                                        <td>{{ $contract->employee->name }} {{ $contract->employee->prenom }}</td>
                                        <td>{{ $contract->contractType->nom }}</td>
                                        <td>{{ $contract->date_debut }}</td>
                                        <td>{{ $contract->date_fin }}</td>
                                        <td>{{ $contract->salaire }}</td>
                                        <td>
                                            @if($contract->actif)
                                                <span class="badge bg-success">Actif</span>
                                            @else
                                                <span class="badge bg-danger">Inactif</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('contrat.edit', $contract->id) }}"
                                               class="btn btn-sm btn-primary">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            <!-- Bouton suppression -->
                                            <button type="button"
                                                    class="btn btn-sm btn-danger"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#deleteModal{{ $contract->id }}">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            <!-- Modal Confirmation -->


                                            <div class="modal fade" id="deleteModal{{ $contract->id }}" tabindex="-1" aria-labelledby="deleteModalLabel{{ $contract->id }}" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content">
                                                        <div class="modal-header bg-danger text-white">
                                                            <h5 class="modal-title" id="deleteModalLabel{{ $contract->id }}">Confirmation de suppression</h5>
                                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fermer"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            Êtes-vous sûr de vouloir supprimer le contrat  ?
                                                            <br>
                                                            <span class="text-muted">Cette action est irréversible.</span>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                                            <form action="{{ route('contrat.destroy', $contract->id) }}" method="POST" class="d-inline">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-danger">Oui, supprimer</button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>




                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">Aucun contrat trouvé.</td>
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
@endsection
