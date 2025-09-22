@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4>Liste des demandes de congé</h4>
{{--                        <a href="{{ route('leave.create') }}" class="btn btn-primary btn-sm">--}}
{{--                            <i class="bi bi-plus-circle"></i> Nouvelle demande--}}
{{--                        </a>--}}
                    </div>

                    <div class="card-body">
                        @if(session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif

                        @if(session('error'))
                            <div class="alert alert-danger">{{ session('error') }}</div>
                        @endif

                        <table class="table table-striped table-bordered table-hover">
                            <thead>
                            <tr>
                                <th>#</th>
                                <th>Employé</th>
                                <th>Date début</th>
                                <th>Date fin</th>
                                <th>Motif</th>
                                <th>Statut</th>
                                <th>Créé le</th>
                                <th>Actions</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($leaves as $leave)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $leave->employee->name }} {{ $leave->employee->prenom }}</td>
                                    <td>{{ \Carbon\Carbon::parse($leave->date_debut)->format('d/m/Y') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($leave->date_fin)->format('d/m/Y') }}</td>
                                    <td>{{ $leave->motif }}</td>
                                    <td>
                                        @if($leave->statut === 'approuve')
                                            <span class="badge bg-success">Approuvé</span>
                                        @elseif($leave->statut === 'refuse')
                                            <span class="badge bg-danger">Refusé</span>
                                        @else
                                            <span class="badge bg-warning text-dark">En attente</span>
                                        @endif
                                    </td>
                                    <td>{{ $leave->created_at->format('d/m/Y H:i') }}</td>
                                    <td>
                                        <form action="{{ route('leave.admin.confirm', $leave->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="btn btn-sm btn-primary">
                                                Confirmé
                                            </button>
                                        </form>
                                        <form action="{{ route('leave.admin.reject', $leave->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                Refusé
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center">Aucune demande de congé trouvée</td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
