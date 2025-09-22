@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card">
                    <div class="card-header">
                        <h4>Modifier une demande d'avance sur salaire</h4>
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

                        <!-- Formulaire d'édition -->
                        <form action="{{ route('advance.update', $advance->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <!-- Montant -->
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="montant" class="form-label">Montant demandé (FCFA) *</label>
                                        <input type="number" step="0.01" name="montant" id="montant"
                                               class="form-control @error('montant') is-invalid @enderror"
                                               value="{{ old('montant', $advance->montant) }}" required>
                                        @error('montant')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Date de l'avance -->
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="date_avance" class="form-label">Date de l'avance *</label>
                                        <input type="date" name="date_avance" id="date_avance"
                                               class="form-control @error('date_avance') is-invalid @enderror"
                                               value="{{ old('date_avance', $advance->date_avance) }}" required>
                                        @error('date_avance')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <!-- Motif -->
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label for="motif" class="form-label">Motif</label>
                                        <textarea name="motif" id="motif"
                                                  class="form-control @error('motif') is-invalid @enderror"
                                        >{{ old('motif', $advance->motif) }}</textarea>
                                        @error('motif')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Boutons -->
                            <div class="row mt-4">
                                <div class="col-12">
                                    <div class="d-flex justify-content-between">
                                        <a href="{{ route('advance.index') }}" class="btn btn-secondary">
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
