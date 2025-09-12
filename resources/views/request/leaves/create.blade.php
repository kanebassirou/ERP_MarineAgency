@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card">
                    <div class="card-header">
                        <h4>Nouvel Demande</h4>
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

                        <form action="{{ route('achats.store') }}" method="POST">
                            @csrf

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="statut" class="form-label">Statut *</label>
                                        <select class="form-select @error('statut') is-invalid @enderror"
                                                id="statut" name="statut" required>
                                            <option value="En attente" {{ old('statut', 'En attente') == 'En attente' ? 'selected' : '' }}>En attente</option>
                                            <option value="Validé" {{ old('statut') == 'Validé' ? 'selected' : '' }}>Validé</option>
                                            <option value="Annulé" {{ old('statut') == 'Annulé' ? 'selected' : '' }}>Annulé</option>
                                        </select>
                                        @error('statut')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="date_validite" class="form-label">Date de validité *</label>
                                        <input type="date" class="form-control @error('date_validite') is-invalid @enderror"
                                               id="date_validite" name="date_validite"
                                               value="{{ old('date_validite', date('Y-m-d', strtotime('+30 days'))) }}" required>
                                        @error('date_validite')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="numero" class="form-label">N° Achat</label>
                                        <input type="text" class="form-control" id="numero" value="Généré automatiquement" readonly>
                                        <small class="text-muted">Le numéro sera généré automatiquement lors de l'enregistrement</small>
                                    </div>
                                </div>
                            </div>

                            <!-- Section Services/Produits -->
                            <div class="row">
                                <div class="col-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <h5 class="mb-0">Services/Produits *</h5>
                                            <small class="text-muted">Tous les services sont maintenant disponibles pour tous les fournisseurs</small>
                                        </div>
                                        <div class="card-body">
                                            <div class="mb-3">
                                                <button type="button" class="btn btn-outline-primary btn-sm" id="add_service">
                                                    <i class="bi bi-plus"></i> Ajouter un service
                                                </button>
                                            </div>

                                            <div id="services_container">
                                                <!-- Les services seront ajoutés ici dynamiquement -->
                                            </div>

                                            @error('services_achat_ids')
                                            <div class="text-danger small">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-4">
                                <div class="col-12">
                                    <div class="d-flex justify-content-between">
                                        <a href="{{ route('achats.module') }}" class="btn btn-secondary">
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
