@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h1 class="fw-bold">Mes demandes d'avances sur salaire</h1>
                        {{--                        <p class="text-muted">Demandes de prix, commandes et facturation fournisseurs</p>--}}
                    </div>
                    <div>
                        <a href="{{ route('advance.create') }}" class="btn btn-primary">
                            <i class="bi bi-plus-circle"></i> Faire une demande
                        </a>
                    </div>
                </div>

                <!-- Onglets Bootstrap -->

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif
                <!-- Contenus des onglets -->
                <div class="tab-content">
                    <!-- Demandes de prix -->
                    <div class="tab-pane fade show active" id="demandes">
                        <div class="card shadow-sm">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5>Historique de mes demandes</h5>
                                </div>
                                <div class="table-responsive">
                                    <table id="employeesTable" class="table table-striped table-bordered dt-responsive nowrap" style="width:100%">
                                        <thead class="table-light">
                                        <tr>
                                            <th>Montant</th>
                                            <th>Date de l'avance</th>
                                            <th>Montant Remboursé</th>
                                            <th>% Remboursé</th>
                                            <th>Remboursé</th>
                                            <th>Reste à Remboursé</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @forelse($advances as $item)
                                            @php
                                                $pourcentage = $item->montant > 0
                                                    ? round(($item->montant_rembourse * 100) / $item->montant, 2)
                                                    : 0;
                                            @endphp
                                            <tr>
                                                <!-- Montant -->
                                                <td>{{ number_format($item->montant, 0, ',', ' ') }} FCFA</td>

                                                <!-- Date -->
                                                <td>
                                                    {{ $item->date_avance
                                                        ? \Carbon\Carbon::parse($item->date_avance)->format('d/m/Y')
                                                        : '-' }}
                                                </td>

                                                <!-- Montant remboursé -->
                                                <td>{{ number_format($item->montant_rembourse, 0, ',', ' ') }} FCFA</td>

                                                <!-- Pourcentage -->
                                                <td>
                                                    <div class="progress text-black">
                                                        <div class="progress-bar" role="progressbar" style="width: {{ $pourcentage }}%;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">{{ $pourcentage }} %</div>
                                                    </div>

                                                </td>

                                                <!-- Etat remboursement -->
                                                <td>
                                                    @if($item->montant_rembourse == $item->montant)
                                                        <span class="badge bg-success">Oui</span>
                                                    @else
                                                        <span class="badge bg-secondary">Non</span>
                                                    @endif
                                                </td>
                                                <td>{{ number_format($item->montant - $item->montant_rembourse, 0, ',', ' ') }} FCFA</td>

                                                <!-- Statut -->
                                                <td>
                                                    @if($item->statut == 0)
                                                        <span class="badge bg-warning">En Attente</span>
                                                    @elseif($item->statut == 1)
                                                        <span class="badge bg-success">Accepté</span>
                                                    @elseif($item->statut == 2)
                                                        <span class="badge bg-danger">Rejeté</span>
                                                    @endif
                                                </td>

                                                <!-- Actions -->

                                                <td>
                                                    @if($item->statut != 1)
                                                    <a href="{{ route('advance.edit', $item->id) }}" class="btn btn-sm btn-primary" title="Modifier">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <button type="button" class="btn btn-sm btn-danger" title="Supprimer"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#deleteEmployeeModal{{ $item->id }}">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                    @else
                                                    <span class="badge bg-info">Plus d'action possible</span>
                                                    @endif
                                                </td>

                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="8" class="text-center text-muted">
                                                    Vous n'avez fait aucune demande d'avance sur salaire.
                                                </td>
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
    </div>



    @foreach($advances as $item)
        <!-- Modal de confirmation -->
        <div class="modal fade" id="deleteEmployeeModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title">Confirmation</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fermer"></button>
                    </div>
                    <div class="modal-body">
                        <p>Voulez-vous vraiment supprimer cette demande ?</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                        <form action="{{ route('advance.destroy', $item->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Oui, supprimer</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endforeach


@endsection
