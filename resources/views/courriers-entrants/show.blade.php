@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0">Courrier {{ $courriersEntrant->numero_reference }}</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('courriers-entrants.index') }}">Courriers entrants</a></li>
                            <li class="breadcrumb-item active">{{ $courriersEntrant->numero_reference }}</li>
                        </ol>
                    </nav>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('courriers-entrants.edit', $courriersEntrant) }}" class="btn btn-warning">
                        <i class="bi bi-pencil me-2"></i>Modifier
                    </a>
                    <a href="{{ route('courriers-entrants.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Retour
                    </a>
                </div>
            </div>

            <div class="row">
                <!-- Informations principales -->
                <div class="col-md-8">
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-light">
                            <h5 class="card-title mb-0">
                                <i class="bi bi-info-circle me-2"></i>Informations du courrier
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <table class="table table-borderless">
                                        <tr>
                                            <th width="40%">Numéro de référence :</th>
                                            <td><strong>{{ $courriersEntrant->numero_reference }}</strong></td>
                                        </tr>
                                        <tr>
                                            <th>Date de réception :</th>
                                            <td>{{ $courriersEntrant->date_reception->format('d/m/Y') }}</td>
                                        </tr>
                                        <tr>
                                            <th>Expéditeur :</th>
                                            <td><strong>{{ $courriersEntrant->nom_expediteur }}</strong></td>
                                        </tr>
                                        <tr>
                                            <th>Service destinataire :</th>
                                            <td>{{ $courriersEntrant->service_destinataire }}</td>
                                        </tr>
                                        @if($courriersEntrant->reference_expediteur)
                                        <tr>
                                            <th>Référence expéditeur :</th>
                                            <td>{{ $courriersEntrant->reference_expediteur }}</td>
                                        </tr>
                                        @endif
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <table class="table table-borderless">
                                        <tr>
                                            <th width="40%">Type de courrier :</th>
                                            <td>{{ $courriersEntrant->type_courrier_label }}</td>
                                        </tr>
                                        <tr>
                                            <th>Mode de réception :</th>
                                            <td>{{ $courriersEntrant->mode_reception_label }}</td>
                                        </tr>
                                        <tr>
                                            <th>Statut :</th>
                                            <td>
                                                <form method="POST" action="{{ route('courriers-entrants.changer-statut', $courriersEntrant) }}" class="d-inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <select name="statut" class="form-select form-select-sm" 
                                                            onchange="this.form.submit()" style="width: auto;">
                                                        @foreach(\App\Models\CourrierEntrant::STATUT as $key => $label)
                                                            <option value="{{ $key }}" {{ $courriersEntrant->statut == $key ? 'selected' : '' }}>
                                                                {{ $label }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </form>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Créé le :</th>
                                            <td>{{ $courriersEntrant->created_at->format('d/m/Y à H:i') }}</td>
                                        </tr>
                                        @if($courriersEntrant->updated_at != $courriersEntrant->created_at)
                                        <tr>
                                            <th>Modifié le :</th>
                                            <td>{{ $courriersEntrant->updated_at->format('d/m/Y à H:i') }}</td>
                                        </tr>
                                        @endif
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Objet du courrier -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-light">
                            <h5 class="card-title mb-0">
                                <i class="bi bi-envelope me-2"></i>Objet du courrier
                            </h5>
                        </div>
                        <div class="card-body">
                            <p class="mb-0">{{ $courriersEntrant->objet_courrier }}</p>
                        </div>
                    </div>

                    <!-- Coordonnées de l'expéditeur -->
                    @if($courriersEntrant->coordonnees_expediteur)
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-light">
                            <h5 class="card-title mb-0">
                                <i class="bi bi-person-lines-fill me-2"></i>Coordonnées de l'expéditeur
                            </h5>
                        </div>
                        <div class="card-body">
                            <p class="mb-0" style="white-space: pre-line;">{{ $courriersEntrant->coordonnees_expediteur }}</p>
                        </div>
                    </div>
                    @endif

                    <!-- Observations -->
                    @if($courriersEntrant->observations)
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-light">
                            <h5 class="card-title mb-0">
                                <i class="bi bi-chat-square-text me-2"></i>Observations / Commentaires
                            </h5>
                        </div>
                        <div class="card-body">
                            <p class="mb-0" style="white-space: pre-line;">{{ $courriersEntrant->observations }}</p>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Pièces jointes -->
                <div class="col-md-4">
                    <div class="card shadow-sm">
                        <div class="card-header bg-light">
                            <h5 class="card-title mb-0">
                                <i class="bi bi-paperclip me-2"></i>Pièces jointes
                                @if($courriersEntrant->pieces_jointes && count($courriersEntrant->pieces_jointes) > 0)
                                    <span class="badge bg-primary ms-2">{{ count($courriersEntrant->pieces_jointes) }}</span>
                                @endif
                            </h5>
                        </div>
                        <div class="card-body">
                            @if($courriersEntrant->pieces_jointes && count($courriersEntrant->pieces_jointes) > 0)
                                <div class="list-group list-group-flush">
                                    @foreach($courriersEntrant->pieces_jointes as $index => $piece)
                                    <div class="list-group-item d-flex justify-content-between align-items-center px-0">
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
                                            <div>
                                                <div class="fw-semibold">{{ $piece['nom'] }}</div>
                                                <small class="text-muted">{{ number_format($piece['taille'] / 1024, 1) }} KB</small>
                                            </div>
                                        </div>
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('courriers-entrants.piece-jointe.telecharger', [$courriersEntrant, $index]) }}" 
                                               class="btn btn-outline-primary" title="Télécharger">
                                                <i class="bi bi-download"></i>
                                            </a>
                                            <form method="POST" 
                                                  action="{{ route('courriers-entrants.piece-jointe.supprimer', [$courriersEntrant, $index]) }}" 
                                                  class="d-inline" 
                                                  onsubmit="return confirm('Supprimer cette pièce jointe ?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger" title="Supprimer">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center text-muted py-4">
                                    <i class="bi bi-paperclip display-4"></i>
                                    <p class="mt-2">Aucune pièce jointe</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Actions rapides -->
                    <div class="card shadow-sm mt-4">
                        <div class="card-header bg-light">
                            <h5 class="card-title mb-0">
                                <i class="bi bi-lightning me-2"></i>Actions rapides
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                @if($courriersEntrant->statut == 'nouveau')
                                    <form method="POST" action="{{ route('courriers-entrants.changer-statut', $courriersEntrant) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="statut" value="en_cours">
                                        <button type="submit" class="btn btn-warning w-100">
                                            <i class="bi bi-play-circle me-2"></i>Marquer en cours
                                        </button>
                                    </form>
                                @endif
                                
                                @if(in_array($courriersEntrant->statut, ['nouveau', 'en_cours']))
                                    <form method="POST" action="{{ route('courriers-entrants.changer-statut', $courriersEntrant) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="statut" value="traite">
                                        <button type="submit" class="btn btn-success w-100">
                                            <i class="bi bi-check-circle me-2"></i>Marquer traité
                                        </button>
                                    </form>
                                @endif

                                @if($courriersEntrant->statut == 'traite')
                                    <form method="POST" action="{{ route('courriers-entrants.changer-statut', $courriersEntrant) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="statut" value="archive">
                                        <button type="submit" class="btn btn-secondary w-100">
                                            <i class="bi bi-archive me-2"></i>Archiver
                                        </button>
                                    </form>
                                @endif

                                <hr>
                                
                                <a href="{{ route('courriers-entrants.edit', $courriersEntrant) }}" class="btn btn-outline-primary w-100">
                                    <i class="bi bi-pencil me-2"></i>Modifier
                                </a>
                                
                                <form method="POST" action="{{ route('courriers-entrants.destroy', $courriersEntrant) }}" 
                                      onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce courrier ? Cette action est irréversible.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger w-100">
                                        <i class="bi bi-trash me-2"></i>Supprimer
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection