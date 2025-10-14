@extends('layouts.app')

@section('title', 'Mon Compte')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">Mon Compte</h4>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <div class="fw-semibold mb-1">Erreur:</div>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row">
        <!-- Informations utilisateur -->
        <div class="col-lg-6">
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="card-title mb-0">Informations Utilisateur</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label text-muted">Nom</label>
                        <div class="form-control-plaintext">{{ $user->name }}</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted">Email</label>
                        <div class="form-control-plaintext">{{ $user->email }}</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted">Date d'inscription</label>
                        <div class="form-control-plaintext">{{ $user->created_at->format('d/m/Y') }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Lien avec l'employé -->
        <div class="col-lg-6">
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="card-title mb-0">Association avec un Employé</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('user.link-employee') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Employé lié</label>
                            @if($linkedEmployee)
                                <div class="d-flex align-items-center gap-3 mb-3">
                                    <div class="form-control-plaintext">
                                        <strong>{{ $linkedEmployee->nom_complet }}</strong>
                                        <div class="text-muted small">{{ $linkedEmployee->email }}</div>
                                    </div>
                                    <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#unlinkModal">
                                        <i class="bi bi-link-break"></i> Dissocier
                                    </button>
                                </div>
                            @else
                                <div class="alert alert-warning">
                                    <i class="bi bi-exclamation-triangle me-2"></i>
                                    Vous n'êtes actuellement lié à aucun employé, ce qui est nécessaire pour utiliser le système de pointage.
                                </div>
                            @endif

                            <select name="employee_id" class="form-select">
                                <option value="">Sélectionnez un employé</option>
                                @foreach($employees as $employee)
                                    <option value="{{ $employee->id }}" {{ $linkedEmployeeId == $employee->id ? 'selected' : '' }}>
                                        {{ $employee->nom_complet }} ({{ $employee->email }})
                                    </option>
                                @endforeach
                            </select>
                            <div class="form-text">Sélectionnez l'employé associé à votre compte utilisateur pour le pointage.</div>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-link"></i> {{ $linkedEmployee ? 'Mettre à jour' : 'Associer' }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de confirmation pour dissocier -->
<div class="modal fade" id="unlinkModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirmation</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Êtes-vous sûr de vouloir dissocier votre compte de l'employé <strong>{{ $linkedEmployee->nom_complet ?? '' }}</strong> ?</p>
                <p class="text-danger"><i class="bi bi-exclamation-triangle"></i> Vous ne pourrez plus utiliser le système de pointage tant qu'une nouvelle association n'aura pas été faite.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <form method="POST" action="{{ route('user.unlink-employee') }}">
                    @csrf
                    <button type="submit" class="btn btn-danger">Dissocier</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
