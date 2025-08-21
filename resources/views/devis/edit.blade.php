<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier Devis - {{ $devis->numero }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">
                            <i class="bi bi-pencil-square me-2"></i>
                            Modifier le Devis {{ $devis->numero }}
                        </h4>
                    </div>
                    <div class="card-body">
                        @if($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('devis.update', $devis) }}" method="POST">
                            @csrf
                            @method('PUT')
                            
                            <div class="row">
                                <!-- Client -->
                                <div class="col-md-6">
                                    <h6 class="fw-bold mb-3">Informations Client</h6>
                                    <div class="mb-3">
                                        <label for="client" class="form-label">Nom complet *</label>
                                        <input type="text" class="form-control @error('client') is-invalid @enderror" 
                                               id="client" name="client" value="{{ old('client', $devis->client) }}" required>
                                        @error('client')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label for="email" class="form-label">Email</label>
                                        <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                               id="email" name="email" value="{{ old('email', $devis->email) }}">
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label for="telephone" class="form-label">Téléphone</label>
                                        <input type="tel" class="form-control @error('telephone') is-invalid @enderror" 
                                               id="telephone" name="telephone" value="{{ old('telephone', $devis->telephone) }}">
                                        @error('telephone')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Devis -->
                                <div class="col-md-6">
                                    <h6 class="fw-bold mb-3">Informations Devis</h6>
                                    <div class="mb-3">
                                        <label for="numero" class="form-label">N° Devis</label>
                                        <input type="text" class="form-control" id="numero" value="{{ $devis->numero }}" readonly>
                                        <small class="text-muted">Le numéro ne peut pas être modifié</small>
                                    </div>
                                    <div class="mb-3">
                                        <label for="date" class="form-label">Date de validité *</label>
                                        <input type="date" class="form-control @error('date') is-invalid @enderror" 
                                               id="date" name="date" value="{{ old('date', $devis->date) }}" required>
                                        @error('date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label for="montant" class="form-label">Montant *</label>
                                        <div class="input-group">
                                            <input type="number" class="form-control @error('montant') is-invalid @enderror" 
                                                   id="montant" name="montant" min="0" step="0.01" 
                                                   value="{{ old('montant', $devis->montant) }}" required>
                                            <select class="form-select @error('devise') is-invalid @enderror" name="devise" style="max-width: 100px;">
                                                <option value="FCFA" {{ old('devise', $devis->devise) == 'FCFA' ? 'selected' : '' }}>FCFA</option>
                                                <option value="EUR" {{ old('devise', $devis->devise) == 'EUR' ? 'selected' : '' }}>EUR</option>
                                                <option value="USD" {{ old('devise', $devis->devise) == 'USD' ? 'selected' : '' }}>USD</option>
                                            </select>
                                            @error('montant')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            @error('devise')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="statut" class="form-label">Statut</label>
                                        <select class="form-select @error('statut') is-invalid @enderror" name="statut">
                                            <option value="En attente" {{ old('statut', $devis->statut) == 'En attente' ? 'selected' : '' }}>En attente</option>
                                            <option value="Validé" {{ old('statut', $devis->statut) == 'Validé' ? 'selected' : '' }}>Validé</option>
                                            <option value="Refusé" {{ old('statut', $devis->statut) == 'Refusé' ? 'selected' : '' }}>Refusé</option>
                                            <option value="Expiré" {{ old('statut', $devis->statut) == 'Expiré' ? 'selected' : '' }}>Expiré</option>
                                        </select>
                                        @error('statut')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="text-end mt-4">
                                <a href="{{ route('vent-module') }}" class="btn btn-secondary me-2">
                                    <i class="bi bi-arrow-left"></i> Annuler
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-check-circle"></i> Mettre à jour
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
