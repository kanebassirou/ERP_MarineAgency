@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h1 class="fw-bold">Gestion des Employés</h1>
{{--                        <p class="text-muted">Demandes de prix, commandes et facturation fournisseurs</p>--}}
                    </div>
                    <div>
                        <a href="{{ route('employees.create') }}" class="btn btn-primary">
                            <i class="bi bi-plus-circle"></i> Créer un Employé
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
                                    <h5>Listes des Employés</h5>
                                </div>
                                <div class="table-responsive">
                                    <table id="employeesTable" class="table table-striped table-bordered dt-responsive nowrap" style="width:100%">                                        <thead>
                                        <thead class="table-light">
                                        <tr>
                                            <th>Nom</th>
                                            <th>Prénom</th>
                                            <th>Email</th>
                                            <th>Téléphone</th>
                                            <th>Date d'arrivée</th>
                                            <th>Date de départ</th>
                                            <th>Statut</th>
                                            <th>Actions</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @forelse($employees as $employee)
                                            <tr>
                                                <td>{{ $employee->name }}</td>
                                                <td>{{ $employee->prenom }}</td>
                                                <td>{{ $employee->email }}</td>
                                                <td>{{ $employee->phone }}</td>
                                                <td>{{ $employee->date_arrivee ? \Carbon\Carbon::parse($employee->date_arrivee)->format('d/m/Y') : '' }}</td>
                                                <td>{{ $employee->date_depart ? \Carbon\Carbon::parse($employee->date_depart)->format('d/m/Y') : '' }}</td>
                                                <td>
                                                    @if($employee->statut)
                                                        <span class="badge bg-success">Actif</span>
                                                    @else
                                                        <span class="badge bg-danger">Inactif</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <a href="{{ route('employees.edit', $employee->id) }}" class="btn btn-sm btn-primary">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <button class="btn btn-sm btn-info"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#employeeModal{{ $employee->id }}">
                                                        <i class="fas fa-eye"></i>
                                                    </button>

                                                    <!-- Bouton supprimer -->
                                                    <button type="button" class="btn btn-sm btn-danger"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#deleteEmployeeModal{{ $employee->id }}">
                                                        <i class="fas fa-trash"></i>
                                                    </button>

                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="9" class="text-center">Aucun employé trouvé.</td>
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


    @foreach($employees as $employee)
        <!-- Modal -->
        <div class="modal fade" id="employeeModal{{ $employee->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title">Détails de l'Employé</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fermer"></button>
                    </div>
                    <div class="modal-body">
                        <p><strong>Matricule :</strong> {{ $employee->matricule }}</p>
                        <p><strong>Nom :</strong> {{ $employee->name }}</p>
                        <p><strong>Prénom :</strong> {{ $employee->prenom }}</p>
                        <p><strong>Email :</strong> {{ $employee->email ?? 'N/A' }}</p>
                        <p><strong>Téléphone :</strong> {{ $employee->phone ?? 'N/A' }}</p>
                        <p><strong>Date de naissance :</strong>
                            {{ $employee->date_naissance ? \Carbon\Carbon::parse($employee->date_naissance)->format('d/m/Y') : 'N/A' }}
                        </p>
                        <p><strong>Date d'arrivée :</strong>
                            {{ $employee->date_arrivee ? \Carbon\Carbon::parse($employee->date_arrivee)->format('d/m/Y') : 'N/A' }}
                        </p>
                        <p><strong>Date de départ :</strong>
                            {{ $employee->date_depart ? \Carbon\Carbon::parse($employee->date_depart)->format('d/m/Y') : 'N/A' }}
                        </p>
                        <p><strong>Statut :</strong>
                            @if($employee->statut)
                                <span class="badge bg-success">Actif</span>
                            @else
                                <span class="badge bg-danger">Inactif</span>
                            @endif
                        </p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Fermer</button>
                    </div>
                </div>
            </div>
        </div>
    @endforeach


    @foreach($employees as $employee)
        <!-- Modal de confirmation -->
        <div class="modal fade" id="deleteEmployeeModal{{ $employee->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title">Confirmation</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fermer"></button>
                    </div>
                    <div class="modal-body">
                        <p>Voulez-vous vraiment supprimer l’employé <strong>{{ $employee->nom }} {{ $employee->prenom }}</strong> ?</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                        <form action="{{ route('employees.destroy', $employee->id) }}" method="POST" class="d-inline">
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
