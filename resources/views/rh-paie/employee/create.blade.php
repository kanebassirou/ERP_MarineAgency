@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header">
                    <h4>Nouvel Employé</h4>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('employees.store') }}" method="POST">
                        @csrf

                        <div class="row">
{{--                            <div class="col-md-6">--}}
{{--                                <div class="mb-3">--}}
{{--                                    <label for="matricule" class="form-label">Matricule *</label>--}}
{{--                                    <input type="text" name="matricule" id="matricule"--}}
{{--                                           class="form-control @error('matricule') is-invalid @enderror"--}}
{{--                                           value="{{ old('matricule') }}" required>--}}
{{--                                    @error('matricule')--}}
{{--                                    <div class="invalid-feedback">{{ $message }}</div>--}}
{{--                                    @enderror--}}
{{--                                </div>--}}
{{--                            </div>--}}

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nom" class="form-label">Nom *</label>
                                    <input type="text" name="name" id="nom"
                                           class="form-control @error('name') is-invalid @enderror"
                                           value="{{ old('name') }}" required>
                                    @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="prenom" class="form-label">Prénom *</label>
                                    <input type="text" name="prenom" id="prenom"
                                           class="form-control @error('prenom') is-invalid @enderror"
                                           value="{{ old('prenom') }}" required>
                                    @error('prenom')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" name="email" id="email"
                                           class="form-control @error('email') is-invalid @enderror"
                                           value="{{ old('email') }}">
                                    @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="telephone" class="form-label">Téléphone</label>
                                    <input type="text" name="phone" id="telephone"
                                           class="form-control @error('phone') is-invalid @enderror"
                                           value="{{ old('phone') }}">
                                    @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="date_naissance" class="form-label">Date de naissance</label>
                                    <input type="date" name="date_naissance" id="date_naissance"
                                           class="form-control @error('date_naissance') is-invalid @enderror"
                                           value="{{ old('date_naissance') }}">
                                    @error('date_naissance')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="date_arrivee" class="form-label">Date d'arrivée *</label>
                                    <input type="date" name="date_arrivee" id="date_arrivee"
                                           class="form-control @error('date_arrivee') is-invalid @enderror"
                                           value="{{ old('date_arrivee') }}" required>
                                    @error('date_arrivee')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="date_depart" class="form-label">Date de départ</label>
                                    <input type="date" name="date_depart" id="date_depart"
                                           class="form-control @error('date_depart') is-invalid @enderror"
                                           value="{{ old('date_depart') }}">
                                    @error('date_depart')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="salaire_base" class="form-label">Salaire de base (FCFA)</label>
                                    <input type="number" step="0.01" name="salaire_base" id="salaire_base"
                                           class="form-control @error('salaire_base') is-invalid @enderror"
                                           value="{{ old('salaire_base') }}">
                                    @error('salaire_base')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="prenom" class="form-label">Rôle</label>
                                    <select class="form-select @error('role') is-invalid @enderror" name="role" required>
                                        <option value="" disabled selected>-- Sélectionnez un rôle --</option>
                                        @foreach($roles as $role)
                                            <option value="{{ $role->name }}" {{ old('role') == $role->name ? 'selected' : '' }}>
                                                {{ $role->name }}
                                            </option>
                                        @endforeach
                                    </select>

                                    @error('role')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-check form-switch mb-3">
                            <div class="form-check form-switch mb-3">
                                <input type="hidden" name="statut" value="0"> <!-- Toujours envoyer 0 si décoché -->
                                <input type="checkbox" class="form-check-input" id="statut" name="statut" value="1"
                                    {{ old('statut', 1) ? 'checked' : '' }}>
                                <label class="form-check-label" for="statut">Employé actif</label>
                            </div>

                            <label class="form-check-label" for="statut">Employé actif</label>
                        </div>

                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="d-flex justify-content-between">
                                    <a href="{{ route('employees.index') }}" class="btn btn-secondary">
                                        <i class="bi bi-arrow-left"></i> Retour
                                    </a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-check-circle"></i> Enregistrer
                                    </button>
                                </div>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
