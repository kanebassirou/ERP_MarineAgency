
    @extends('layouts.app')

    @section('content')
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-10">
                    <div class="card">
                        <div class="card-header">
                            <h4>Modifier un contrat</h4>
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

                            <form action="{{ route('contrat.update', $contract->id) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="nom" class="form-label">Employé</label>
                                            <select class="form-select @error('employee_id') is-invalid @enderror" name="employee_id"  aria-label="Default select example">
                                                <option value="{{ $contract->employee->id }}" selected>{{ $contract->employee->name }} {{ $contract->employee->prenom }}</option>
                                                @foreach($employees as $employee)
                                                    <option value="{{ $employee->id }}">{{ $employee->name }} {{ $employee->prenom }}</option>
                                                @endforeach
                                            </select>

                                            @error('employee_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="prenom" class="form-label">Type de contrat *</label>
                                            <select class="form-select @error('contract_type_id') is-invalid @enderror" name="contract_type_id"  aria-label="Default select example">
                                                <option value="{{ $contract->contractType->id }}">{{ $contract->contractType->nom }}</option>
                                                @foreach($contractTypes as $contractType)
                                                    <option value="{{ $contractType->id }}">{{ $contractType->nom }}</option>
                                                @endforeach
                                            </select>
                                            @error('type_contract_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>


                                <div class="row">

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="date_arrivee" class="form-label">Date d'arrivée *</label>
                                            <input type="date" name="date_debut" id="date_debut"
                                                   class="form-control @error('date_debut') is-invalid @enderror"
                                                   value="{{ $contract->date_debut }}" required>
                                            @error('date_debut')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="date_depart" class="form-label">Date de départ</label>
                                            <input type="date" name="date_fin" id="date_fin"
                                                   class="form-control @error('date_fin') is-invalid @enderror"
                                                   value="{{ $contract->date_fin }}">
                                            @error('date_fin')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="salaire_base" class="form-label">Salaire de base (FCFA)</label>
                                    <input type="number" step="0.01" name="salaire" id="salaire"
                                           class="form-control @error('salaire') is-invalid @enderror"
                                           value="{{ $contract->salaire }}">
                                    @error('salaire')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-check form-switch mb-3">
                                    <div class="form-check form-switch mb-3">
                                        <input type="hidden" name="actif" value="0"> <!-- Toujours envoyer 0 si décoché -->
                                        <input type="checkbox" class="form-check-input" id="statut" name="actif" value="1"
                                            {{ old('actif', 1) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="statut">Contrat actif</label>
                                    </div>

                                </div>

                                <div class="row mt-4">
                                    <div class="col-12">
                                        <div class="d-flex justify-content-between">
                                            <a href="{{ route('contrat.index') }}" class="btn btn-secondary">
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
