@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h1 class="fw-bold">Liste des demandes</h1>
                        {{--                        <p class="text-muted">Demandes de prix, commandes et facturation fournisseurs</p>--}}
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
                                    <h5>Les demandes</h5>
                                </div>
                                <div class="table-responsive">
                                    <table id="employeesTable" class="table table-striped table-bordered dt-responsive nowrap" style="width:100%">
                                        <thead class="table-light">
                                        <tr>
                                            <th>Employé</th>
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
                                                <td>{{ $item->employee->name }} {{ $item->employee->prenom }}</td>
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
                                                    <div class="d-flex align-items-center">
                                                        <!-- Bouton Rembourser -->
                                                        <button type="button" class="btn btn-sm btn-info text-white me-1" title="Rembourser"
                                                                data-bs-toggle="modal" data-bs-target="#refundModal{{ $item->id }}">
                                                            <i class="fa-solid fa-money-check"></i>
                                                        </button>

                                                        <!-- Bouton Confirmer -->
                                                        <form action="{{ route('advances.admin.confirm', $item->id) }}" method="POST" class="me-1">
                                                            @csrf
                                                            @method('PUT')
                                                            <button type="submit" class="btn btn-sm btn-primary text-white">
                                                                <i class="fa-solid fa-check"></i>
                                                            </button>
                                                        </form>

                                                        <!-- Bouton Rejeter -->
                                                        <form action="{{ route('advances.admin.reject', $item->id) }}" method="POST">
                                                            @csrf
                                                            @method('PUT')
                                                            <button type="submit" class="btn btn-sm btn-danger text-white">
                                                                <i class="fa-solid fa-xmark"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>

                                                <div class="modal fade" id="refundModal{{ $item->id }}" tabindex="-1" aria-labelledby="refundModalLabel{{ $item->id }}" aria-hidden="true">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <form action="{{ route('advances.refund', $item->id) }}" method="POST">
                                                                @csrf
                                                                @method('PUT')
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title" id="refundModalLabel{{ $item->id }}">Rembourser l'avance</h5>
                                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <div class="mb-3">
                                                                        <label for="montant_rembourse_{{ $item->id }}" class="form-label">Montant à rembourser (FCFA)</label>
                                                                        <input type="number" step="0.01" name="montant_rembourse" id="montant_rembourse_{{ $item->id }}"
                                                                               class="form-control" value="{{ $item->montant_rembourse ?? 0 }}" required>
                                                                    </div>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                                                    <button type="submit" class="btn btn-primary">Rembourser</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>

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





@endsection
