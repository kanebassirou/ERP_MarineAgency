@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card">
                    <div class="card-header">
                        <h4>Modifier un chèque</h4>
                    </div>

                    <div class="card-body">
                        @if(session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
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

                        <form action="{{ route('check.update', $check->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="numero" class="form-label">Numéro du chèque *</label>
                                    <input type="text" name="numero" id="numero"
                                           class="form-control @error('numero') is-invalid @enderror"
                                           value="{{ old('numero', $check->numero) }}" required>
                                    @error('numero')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="type" class="form-label">Type *</label>
                                    <select name="type" id="type"
                                            class="form-select @error('type') is-invalid @enderror" required>
                                        <option value="">-- Sélectionner --</option>
                                        <option value="entrant" {{ old('type', $check->type) == 'entrant' ? 'selected' : '' }}>Entrant</option>
                                        <option value="sortant" {{ old('type', $check->type) == 'sortant' ? 'selected' : '' }}>Sortant</option>
                                    </select>
                                    @error('type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="montant" class="form-label">Montant (FCFA) *</label>
                                    <input type="number" step="0.01" name="montant" id="montant"
                                           class="form-control @error('montant') is-invalid @enderror"
                                           value="{{ old('montant', $check->montant) }}" required>
                                    @error('montant')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="banque" class="form-label">Banque *</label>
                                    <input type="text" name="banque" id="banque"
                                           class="form-control @error('banque') is-invalid @enderror"
                                           value="{{ old('banque', $check->banque) }}" required>
                                    @error('banque')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="titulaire" class="form-label">Titulaire *</label>
                                    <input type="text" name="titulaire" id="titulaire"
                                           class="form-control @error('titulaire') is-invalid @enderror"
                                           value="{{ old('titulaire', $check->titulaire) }}" required>
                                    @error('titulaire')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="date_emission" class="form-label">Date d’émission *</label>
                                    <input type="date" name="date_emission" id="date_emission"
                                           class="form-control @error('date_emission') is-invalid @enderror"
                                           value="{{ old('date_emission', \Carbon\Carbon::parse($check->date_emission)->format('Y-m-d')) }}" required>
                                    @error('date_emission')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="date_echeance" class="form-label">Date d’échéance</label>
                                <input type="date" name="date_echeance" id="date_echeance"
                                       class="form-control @error('date_echeance') is-invalid @enderror"
                                       value="{{ old('date_echeance', \Carbon\Carbon::parse($check->date_echeance)->format('Y-m-d')) }}">
                                @error('date_echeance')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-between mt-4">
                                <a href="{{ route('check.index') }}" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left"></i> Retour
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-check-circle"></i> Enregistrer
                                </button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
