@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card">
                    <div class="card-header">
                        <h4>Modifier Employé</h4>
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

                        <form action="{{ route('employees.update', $employee->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="nom" class="form-label">Nom *</label>
                                        <input type="text" name="name" id="nom"
                                               class="form-control @error('name') is-invalid @enderror"
                                               value="{{ old('name', $employee->name) }}" required>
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
                                               value="{{ old('prenom', $employee->prenom) }}" required>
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
                                               value="{{ old('email', $employee->email) }}">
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
                                           value="{{ old('phone', $employee->phone) }}">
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
                                               value="{{ old('date_naissance', optional($employee->date_naissance)->format('Y-m-d')) }}">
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
                                           value="{{ old('date_arrivee', optional($employee->date_arrivee)->format('Y-m-d')) }}" required>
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
                                               value="{{ old('date_depart', optional($employee->date_depart)->format('Y-m-d')) }}">
                                        @error('date_depart')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                            </div>
                            </div>

                            <div class="row">
                                <div class="mb-3 col-md-6">
                                    <label for="salaire_base" class="form-label">Salaire de base (FCFA)</label>
                                    <input type="number" step="0.01" name="salaire_base" id="salaire_base"
                                           class="form-control @error('salaire_base') is-invalid @enderror"
                                           value="{{ old('salaire_base', $employee->salaire_base) }}">
                                    @error('salaire_base')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="role" class="form-label">Rôle *</label>
                                        <select class="form-select @error('role') is-invalid @enderror" name="role" required>
                                            <option value="" disabled>-- Sélectionnez un rôle --</option>
                                            @foreach($roles as $role)
                                                <option value="{{ $role->name }}"
                                                    {{ in_array($role->name, $employee->getRoleNames()->toArray()) ? 'selected' : '' }}>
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
                                <input type="hidden" name="statut" value="0"> <!-- toujours envoyer 0 si décoché -->
                                <input type="checkbox" class="form-check-input" id="statut" name="statut" value="1"
                                    {{ old('statut', $employee->statut) ? 'checked' : '' }}>
                                <label class="form-check-label" for="statut">Employé actif</label>
                            </div>

                            <div class="row mt-4">
                                <div class="col-12">
                                    <div class="d-flex justify-content-between">
                                        <a href="{{ route('employees.index') }}" class="btn btn-secondary">
                                            <i class="bi bi-arrow-left"></i> Retour
                                        </a>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="bi bi-check-circle"></i> Mettre à jour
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
