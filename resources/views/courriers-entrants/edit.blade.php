@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0">Modifier Courrier Entrant</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('courriers-entrants.index') }}">Courriers entrants</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('courriers-entrants.show', $courriersEntrant) }}">{{ $courriersEntrant->numero_reference }}</a></li>
                            <li class="breadcrumb-item active">Modifier</li>
                        </ol>
                    </nav>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('courriers-entrants.show', $courriersEntrant) }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Retour
                    </a>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-body">
                    <form method="POST" action="{{ route('courriers-entrants.update', $courriersEntrant) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <!-- Colonne gauche -->
                            <div class="col-md-6">
                                <!-- Numéro de référence (lecture seule) -->
                                <div class="mb-3">
                                    <label for="numero_reference" class="form-label">Numéro de référence</label>
                                    <input type="text" class="form-control" id="numero_reference" 
                                           value="{{ $courriersEntrant->numero_reference }}" readonly>
                                    <small class="text-muted">Non modifiable</small>
                                </div>

                                <!-- Date de réception -->
                                <div class="mb-3">
                                    <label for="date_reception" class="form-label">Date de réception <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('date_reception') is-invalid @enderror" 
                                           id="date_reception" name="date_reception" 
                                           value="{{ old('date_reception', $courriersEntrant->date_reception->format('Y-m-d')) }}" required>
                                    @error('date_reception')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Nom de l'expéditeur -->
                                <div class="mb-3">
                                    <label for="nom_expediteur" class="form-label">Nom de l'expéditeur <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('nom_expediteur') is-invalid @enderror" 
                                           id="nom_expediteur" name="nom_expediteur" 
                                           value="{{ old('nom_expediteur', $courriersEntrant->nom_expediteur) }}" required>
                                    @error('nom_expediteur')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Coordonnées de l'expéditeur -->
                                <div class="mb-3">
                                    <label for="coordonnees_expediteur" class="form-label">Coordonnées de l'expéditeur</label>
                                    <textarea class="form-control @error('coordonnees_expediteur') is-invalid @enderror" 
                                              id="coordonnees_expediteur" name="coordonnees_expediteur" rows="3" 
                                              placeholder="Adresse, téléphone, email...">{{ old('coordonnees_expediteur', $courriersEntrant->coordonnees_expediteur) }}</textarea>
                                    @error('coordonnees_expediteur')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Objet du courrier -->
                                <div class="mb-3">
                                    <label for="objet_courrier" class="form-label">Objet du courrier <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('objet_courrier') is-invalid @enderror" 
                                           id="objet_courrier" name="objet_courrier" 
                                           value="{{ old('objet_courrier', $courriersEntrant->objet_courrier) }}" required>
                                    @error('objet_courrier')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Référence de l'expéditeur -->
                                <div class="mb-3">
                                    <label for="reference_expediteur" class="form-label">Référence de l'expéditeur</label>
                                    <input type="text" class="form-control @error('reference_expediteur') is-invalid @enderror" 
                                           id="reference_expediteur" name="reference_expediteur" 
                                           value="{{ old('reference_expediteur', $courriersEntrant->reference_expediteur) }}">
                                    @error('reference_expediteur')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Colonne droite -->
                            <div class="col-md-6">
                                <!-- Type de courrier -->
                                <div class="mb-3">
                                    <label for="type_courrier" class="form-label">Type de courrier <span class="text-danger">*</span></label>
                                    <select class="form-select @error('type_courrier') is-invalid @enderror" 
                                            id="type_courrier" name="type_courrier" required>
                                        <option value="">Sélectionner un type</option>
                                        @foreach(\App\Models\CourrierEntrant::TYPE_COURRIER as $key => $label)
                                            <option value="{{ $key }}" 
                                                {{ old('type_courrier', $courriersEntrant->type_courrier) == $key ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('type_courrier')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Mode de réception -->
                                <div class="mb-3">
                                    <label for="mode_reception" class="form-label">Mode de réception <span class="text-danger">*</span></label>
                                    <select class="form-select @error('mode_reception') is-invalid @enderror" 
                                            id="mode_reception" name="mode_reception" required>
                                        <option value="">Sélectionner un mode</option>
                                        @foreach(\App\Models\CourrierEntrant::MODE_RECEPTION as $key => $label)
                                            <option value="{{ $key }}" 
                                                {{ old('mode_reception', $courriersEntrant->mode_reception) == $key ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('mode_reception')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Service destinataire -->
                                <div class="mb-3">
                                    <label for="service_destinataire" class="form-label">Service destinataire <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('service_destinataire') is-invalid @enderror" 
                                           id="service_destinataire" name="service_destinataire" 
                                           value="{{ old('service_destinataire', $courriersEntrant->service_destinataire) }}" required>
                                    @error('service_destinataire')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Statut -->
                                <div class="mb-3">
                                    <label for="statut" class="form-label">Statut <span class="text-danger">*</span></label>
                                    <select class="form-select @error('statut') is-invalid @enderror" 
                                            id="statut" name="statut" required>
                                        @foreach(\App\Models\CourrierEntrant::STATUT as $key => $label)
                                            <option value="{{ $key }}" 
                                                {{ old('statut', $courriersEntrant->statut) == $key ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('statut')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Pièces jointes existantes -->
                                @if($courriersEntrant->pieces_jointes && count($courriersEntrant->pieces_jointes) > 0)
                                <div class="mb-3">
                                    <label class="form-label">Pièces jointes actuelles</label>
                                    <div class="border rounded p-2">
                                        @foreach($courriersEntrant->pieces_jointes as $index => $piece)
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <div class="d-flex align-items-center">
                                                @php
                                                    $extension = pathinfo($piece['nom'], PATHINFO_EXTENSION);
                                                    $iconClass = match(strtolower($extension)) {
                                                        'pdf' => 'bi-file-earmark-pdf text-danger',
                                                        'doc', 'docx' => 'bi-file-earmark-word text-primary',
                                                        'jpg', 'jpeg', 'png' => 'bi-file-earmark-image text-success',
                                                        'txt' => 'bi-file-earmark-text text-secondary',
                                                        default => 'bi-file-earmark text-muted'
                                                    };
                                                @endphp
                                                <i class="bi {{ $iconClass }} me-2"></i>
                                                <span class="small">{{ $piece['nom'] }}</span>
                                            </div>
                                            <form method="POST" 
                                                  action="{{ route('courriers-entrants.piece-jointe.supprimer', [$courriersEntrant, $index]) }}" 
                                                  class="d-inline" 
                                                  onsubmit="return confirm('Supprimer cette pièce jointe ?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                                @endif

                                <!-- Ajouter de nouvelles pièces jointes -->
                                <div class="mb-3">
                                    <label for="pieces_jointes" class="form-label">Ajouter de nouvelles pièces jointes</label>
                                    <input type="file" class="form-control @error('pieces_jointes.*') is-invalid @enderror" 
                                           id="pieces_jointes" name="pieces_jointes[]" multiple 
                                           accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.txt">
                                    <small class="text-muted">
                                        Formats acceptés : PDF, DOC, DOCX, JPG, PNG, TXT (max 10 Mo par fichier)
                                    </small>
                                    @error('pieces_jointes.*')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Observations (pleine largeur) -->
                        <div class="row">
                            <div class="col-12">
                                <div class="mb-4">
                                    <label for="observations" class="form-label">Observations / Commentaires</label>
                                    <textarea class="form-control @error('observations') is-invalid @enderror" 
                                              id="observations" name="observations" rows="4" 
                                              placeholder="Notes complémentaires...">{{ old('observations', $courriersEntrant->observations) }}</textarea>
                                    @error('observations')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Boutons d'action -->
                        <div class="row">
                            <div class="col-12">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('courriers-entrants.show', $courriersEntrant) }}" class="btn btn-secondary">
                                        <i class="bi bi-x-circle me-2"></i>Annuler
                                    </a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-check-circle me-2"></i>Mettre à jour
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

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Prévisualisation des fichiers sélectionnés
    document.getElementById('pieces_jointes').addEventListener('change', function(e) {
        const files = Array.from(e.target.files);
        const container = document.getElementById('files-preview');
        
        if (container) {
            container.remove();
        }
        
        if (files.length > 0) {
            const preview = document.createElement('div');
            preview.id = 'files-preview';
            preview.className = 'mt-2';
            
            files.forEach((file, index) => {
                const fileItem = document.createElement('div');
                fileItem.className = 'alert alert-info d-flex justify-content-between align-items-center py-2';
                fileItem.innerHTML = `
                    <span><i class="bi bi-paperclip me-2"></i>${file.name} (${(file.size / 1024).toFixed(1)} KB)</span>
                `;
                preview.appendChild(fileItem);
            });
            
            e.target.parentElement.appendChild(preview);
        }
    });
});
</script>
@endpush
@endsection