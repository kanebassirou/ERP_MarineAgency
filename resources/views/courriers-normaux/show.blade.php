@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- En-tête -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-1">
                        <i class="bi bi-file-text text-primary me-2"></i>
                        {{ $courriersNormaux->reference_number }}
                    </h1>
                    <p class="text-muted mb-0">{{ $courriersNormaux->subject }}</p>
                </div>
                <div class="btn-group">
                    <a href="{{ route('courriers-normaux.edit', $courriersNormaux) }}" class="btn btn-warning">
                        <i class="bi bi-pencil me-2"></i>Modifier
                    </a>
                    <a href="{{ route('courriers-normaux.preview', $courriersNormaux) }}" class="btn btn-info" target="_blank">
                        <i class="bi bi-eye me-2"></i>Prévisualiser
                    </a>
                    <a href="{{ route('courriers-normaux.pdf', $courriersNormaux) }}" class="btn btn-success">
                        <i class="bi bi-file-earmark-pdf me-2"></i>Télécharger PDF
                    </a>
                    @if($courriersNormaux->status == 'draft')
                        <form method="POST" action="{{ route('courriers-normaux.send', $courriersNormaux) }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-primary" onclick="return confirm('Êtes-vous sûr de vouloir envoyer ce courrier ?')">
                                <i class="bi bi-send me-2"></i>Envoyer
                            </button>
                        </form>
                    @endif
                    <a href="{{ route('courriers-normaux.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Retour
                    </a>
                </div>
            </div>

            <!-- Informations générales -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center">
                            <h6 class="text-muted mb-2">Statut</h6>
                            @if($courriersNormaux->status == 'draft')
                                <span class="badge bg-warning fs-6">Brouillon</span>
                            @elseif($courriersNormaux->status == 'sent')
                                <span class="badge bg-success fs-6">Envoyé</span>
                            @else
                                <span class="badge bg-secondary fs-6">{{ ucfirst($courriersNormaux->status) }}</span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center">
                            <h6 class="text-muted mb-2">Type</h6>
                            @switch($courriersNormaux->template_type)
                                @case('letter_of_protest')
                                    <span class="badge bg-danger fs-6">Lettre de Protestation</span>
                                    @break
                                @case('official_letter')
                                    <span class="badge bg-primary fs-6">Lettre Officielle</span>
                                    @break
                                @default
                                    <span class="badge bg-info fs-6">Personnalisé</span>
                            @endswitch
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center">
                            <h6 class="text-muted mb-2">Date</h6>
                            <strong>{{ $courriersNormaux->letter_date->format('d/m/Y') }}</strong>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center">
                            <h6 class="text-muted mb-2">Pièces jointes</h6>
                            @if($courriersNormaux->attachments && count($courriersNormaux->attachments) > 0)
                                <span class="badge bg-primary fs-6">{{ count($courriersNormaux->attachments) }} fichier(s)</span>
                            @else
                                <span class="text-muted">Aucun</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Informations du courrier -->
                <div class="col-lg-8">
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">
                                <i class="bi bi-info-circle me-2"></i>
                                Informations du Courrier
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">De :</label>
                                    <p class="mb-2">{{ $courriersNormaux->from }}</p>

                                    <label class="form-label fw-bold">Au nom de :</label>
                                    <p class="mb-2">{{ $courriersNormaux->on_behalf_of_receivers }}</p>

                                    <label class="form-label fw-bold">Lieu et date :</label>
                                    <p class="mb-2">{{ $courriersNormaux->place }}, {{ $courriersNormaux->letter_date->format('d F Y') }}</p>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">À :</label>
                                    <p class="mb-2">{{ $courriersNormaux->to_title }}, {{ $courriersNormaux->to_name }}</p>

                                    @if($courriersNormaux->to_vessel)
                                        <label class="form-label fw-bold">Navire :</label>
                                        <p class="mb-2">{{ $courriersNormaux->to_vessel }}</p>
                                    @endif

                                    @if($courriersNormaux->recipient_email)
                                        <label class="form-label fw-bold"><i class="bi bi-envelope me-1"></i>Email du destinataire :</label>
                                        <p class="mb-2">
                                            <a href="mailto:{{ $courriersNormaux->recipient_email }}" class="text-decoration-none">
                                                {{ $courriersNormaux->recipient_email }}
                                            </a>
                                            @if($courriersNormaux->status === 'sent')
                                                <span class="badge bg-success ms-2">
                                                    <i class="bi bi-check-circle me-1"></i>Email envoyé
                                                </span>
                                            @endif
                                        </p>
                                    @endif

                                    <label class="form-label fw-bold">Objet :</label>
                                    <p class="mb-2">{{ $courriersNormaux->subject }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Contenu du courrier -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0">
                                <i class="bi bi-file-text me-2"></i>
                                Contenu du Courrier
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <strong>Salutation :</strong>
                                <p>{{ $courriersNormaux->salutation }}</p>
                            </div>

                            <div class="mb-3">
                                <strong>Corps de la lettre :</strong>
                                <div class="border rounded p-3 bg-light">
                                    {!! nl2br(e($courriersNormaux->body)) !!}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Signature -->
                    <div class="card shadow-sm">
                        <div class="card-header bg-warning text-dark">
                            <h5 class="mb-0">
                                <i class="bi bi-pen me-2"></i>
                                Signature
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Signé par :</label>
                                    <p>{{ $courriersNormaux->signed_by }}</p>

                                    <label class="form-label fw-bold">Titre/Entreprise :</label>
                                    <p>{{ $courriersNormaux->signed_title }}</p>

                                    @if($courriersNormaux->signed_on_behalf_of)
                                        <label class="form-label fw-bold">Au nom de :</label>
                                        <p>{{ $courriersNormaux->signed_on_behalf_of }}</p>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <div class="text-center">
                                        <div class="border rounded p-4 bg-light" style="min-height: 150px;">
                                            <i class="bi bi-stamp display-4 text-muted"></i>
                                            <p class="text-muted mt-2">Signature / Tampon</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Panneau latéral -->
                <div class="col-lg-4">
                    <!-- Pièces jointes -->
                    @if($courriersNormaux->attachments && count($courriersNormaux->attachments) > 0)
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0">
                                <i class="bi bi-paperclip me-2"></i>
                                Pièces Jointes
                            </h5>
                        </div>
                        <div class="card-body">
                            @foreach($courriersNormaux->attachments as $attachment)
                                <div class="d-flex align-items-center justify-content-between p-2 bg-light rounded mb-2">
                                    <div class="d-flex align-items-center">
                                        @if(str_contains($attachment['type'], 'pdf'))
                                            <i class="bi bi-file-earmark-pdf text-danger me-2"></i>
                                        @elseif(str_contains($attachment['type'], 'image'))
                                            <i class="bi bi-file-earmark-image text-primary me-2"></i>
                                        @elseif(str_contains($attachment['type'], 'word'))
                                            <i class="bi bi-file-earmark-word text-primary me-2"></i>
                                        @else
                                            <i class="bi bi-file-earmark me-2"></i>
                                        @endif
                                        <div>
                                            <small class="fw-bold">{{ $attachment['name'] }}</small>
                                            <br><small class="text-muted">{{ number_format($attachment['size'] / 1024 / 1024, 2) }} MB</small>
                                        </div>
                                    </div>
                                    <a href="{{ Storage::url($attachment['path']) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-download"></i>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- Métadonnées -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-secondary text-white">
                            <h5 class="mb-0">
                                <i class="bi bi-clock me-2"></i>
                                Métadonnées
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Créé le :</label>
                                <p class="mb-2">{{ $courriersNormaux->created_at->format('d/m/Y H:i') }}</p>

                                <label class="form-label fw-bold">Modifié le :</label>
                                <p class="mb-2">{{ $courriersNormaux->updated_at->format('d/m/Y H:i') }}</p>

                                @if($courriersNormaux->status == 'sent')
                                    <label class="form-label fw-bold">Envoyé le :</label>
                                    <p class="mb-2">{{ $courriersNormaux->updated_at->format('d/m/Y H:i') }}</p>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Actions rapides -->
                    <div class="card shadow-sm">
                        <div class="card-header bg-dark text-white">
                            <h5 class="mb-0">
                                <i class="bi bi-lightning me-2"></i>
                                Actions Rapides
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <button onclick="window.print()" class="btn btn-outline-primary">
                                    <i class="bi bi-printer me-2"></i>Imprimer
                                </button>
                                <a href="{{ route('courriers-normaux.preview', $courriersNormaux) }}" target="_blank" class="btn btn-outline-info">
                                    <i class="bi bi-eye me-2"></i>Prévisualiser
                                </a>
                                <a href="{{ route('courriers-normaux.pdf', $courriersNormaux) }}" class="btn btn-outline-success">
                                    <i class="bi bi-file-earmark-pdf me-2"></i>Télécharger PDF
                                </a>
                                <a href="{{ route('courriers-normaux.edit', $courriersNormaux) }}" class="btn btn-outline-warning">
                                    <i class="bi bi-pencil me-2"></i>Modifier
                                </a>
                                @if($courriersNormaux->status == 'draft')
                                    <form method="POST" action="{{ route('courriers-normaux.send', $courriersNormaux) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-primary w-100" onclick="return confirm('Êtes-vous sûr de vouloir envoyer ce courrier ?')">
                                            <i class="bi bi-send me-2"></i>Envoyer
                                        </button>
                                    </form>
                                @endif
                                <form method="POST" action="{{ route('courriers-normaux.destroy', $courriersNormaux) }}" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce courrier ?')">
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
