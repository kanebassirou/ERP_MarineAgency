@extends('layouts.app')

@section('content')
    <div class="container">
        <h4>Modifier Employé</h4>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form action="{{ route('employees.update', $employee) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Matricule</label>
                <input type="text" name="matricule" class="form-control @error('matricule') is-invalid @enderror"
                       value="{{ old('matricule', $employee->matricule) }}" required>
                @error('matricule')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nom</label>
                    <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror"
                           value="{{ old('nom', $employee->nom) }}" required>
                    @error('nom')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Prénom</label>
                    <input type="text" name="prenom" class="form-control @error('prenom') is-invalid @enderror"
                           value="{{ old('prenom', $employee->prenom) }}" required>
                    @error('prenom')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email', $employee->email) }}">
                @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Téléphone</label>
                <input type="text" name="telephone" class="form-control @error('telephone') is-invalid @enderror"
                       value="{{ old('telephone', $employee->telephone) }}">
                @error('telephone')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Date de naissance</label>
                    <input type="date" name="date_naissance" class="form-control @error('date_naissance') is-invalid @enderror"
                           value="{{ old('date_naissance', \Carbon\Carbon::parse($employee->date_naissance)->format('Y-m-d')) }}

                    ">
                    @error('date_naissance')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Date d'arrivée</label>
                    <input type="date" name="date_arrivee" class="form-control @error('date_arrivee') is-invalid @enderror"
                           value="{{ old('date_arrivee', \Carbon\Carbon::parse($employee->date_arrivee)->format('Y-m-d')) }}" required>
                    @error('date_arrivee')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Date de départ</label>
                <input type="date" name="date_depart" class="form-control @error('date_depart') is-invalid @enderror"
                       value="{{ old('date_depart', \Carbon\Carbon::parse($employee->date_depart)->format('Y-m-d')) }}">
                @error('date_depart')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Salaire de base (FCFA)</label>
                <input type="number" name="salaire_base" class="form-control @error('salaire_base') is-invalid @enderror"
                       value="{{ old('salaire_base', $employee->salaire_base) }}" step="0.01">
                @error('salaire_base')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-check form-switch mb-3">
                <input type="checkbox" class="form-check-input" id="statut" name="statut"
                    {{ old('statut', $employee->statut) ? 'checked' : '' }}>
                <label class="form-check-label">Employé actif</label>
            </div>

            <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
            <a href="{{ route('employees.index') }}" class="btn btn-secondary">Annuler</a>
        </form>
    </div>
@endsection
