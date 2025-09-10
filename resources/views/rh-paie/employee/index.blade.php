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
                                                <td>{{ $employee->nom }}</td>
                                                <td>{{ $employee->prenom }}</td>
                                                <td>{{ $employee->email }}</td>
                                                <td>{{ $employee->telephone }}</td>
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
                                                    <a href="{{ route('employees.edit', $employee->id) }}" class="btn btn-sm btn-primary">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <form action="{{ route('employees.destroy', $employee->id) }}" method="POST" style="display:inline-block;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="btn btn-sm btn-danger" onclick="return confirm('Voulez-vous vraiment supprimer cet employé ?')">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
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
@endsection
