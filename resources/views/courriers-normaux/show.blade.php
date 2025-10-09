@extends('layouts.app')

@section('content')
<div class="container py-5">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('courriers-normaux.index') }}">Courriers Normaux</a></li>
            <li class="breadcrumb-item active">{{ $courrier->reference }}</li>
        </ol>
    </nav>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4">
        <!-- Colonne principale -->
        <div class="col-lg-8">
            <!-- En-tête du courrier -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div>
                            <h2 class="fw-bold mb-2">{{ $courrier->objet }}</h2>
                            <div class="d-flex flex-wrap gap-2 align-items-center">
                                <span class="badge bg-secondary bg-opacity-10 text-dark">
                                    <i class="bi bi-hash me-1"></i>
                                    {{ $courrier->reference }}
                                </span>
                                {!! $courrier->statut_badge !!}
                                @if($courrier->template)
                                <span class="badge bg-info bg-opacity-10 text-info">
                                    <i class="bi bi-bookmark me-1"></i>
                                    {{ $courrier->template->nom }}
                                </span>
                                @endif
                            </div>
                        </div>
                        <div class="dropdown">
                            <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                <i class="bi bi-three-dots-vertical"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item" href="{{ route('courriers-normaux.edit', $courrier) }}">
                                        <i class="bi bi-pencil me-2"></i>Modifier
                                    </a>
                                </li>
                                @if($courrier->piece_jointe && \Storage::disk('public')->exists($courrier->piece_jointe))
                                <li>
                                    <a class="dropdown-item" href="{{ route('courriers-normaux.download', $courrier) }}">
                                        <i class="bi bi-download me-2"></i>Télécharger la pièce jointe
                                    </a>
                                </li>
                                @endif
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('courriers-normaux.destroy', $courrier) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce courrier?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="bi bi-trash me-2"></i>Supprimer
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Informations temporelles -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle bg-primary bg-opacity-10 p-2 me-3">
                                    <i class="bi bi-calendar-plus text-primary"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block">Créé le</small>
                                    <strong>{{ $courrier->created_at->format('d/m/Y à H:i') }}</strong>
                                </div>
                            </div>
                        </div>
                        @if($courrier->date_envoi)
                        <div class="col-md-6">
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle bg-success bg-opacity-10 p-2 me-3">
                                    <i class="bi bi-send-check text-success"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block">Envoyé le</small>
                                    <strong>{{ $courrier->date_envoi->format('d/m/Y à H:i') }}</strong>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>

                    <!-- Destinataire -->
                    <div class="p-4 bg-light rounded">
                        <h6 class="fw-bold mb-3">
                            <i class="bi bi-person-circle me-2"></i>
                            Destinataire
                        </h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <small class="text-muted d-block">Nom</small>
                                <strong>{{ $courrier->destinataire_nom }}</strong>
                            </div>
                            <div class="col-md-6">
                                <small class="text-muted d-block">Email</small>
                                <strong>
                                    <a href="mailto:{{ $courrier->destinataire_email }}" class="text-decoration-none">
                                        {{ $courrier->destinataire_email }}
                                    </a>
                                </strong>
                            </div>
                            @if($courrier->destinataire_telephone)
                            <div class="col-md-6">
                                <small class="text-muted d-block">Téléphone</small>
                                <strong>
                                    <a href="tel:{{ $courrier->destinataire_telephone }}" class="text-decoration-none">
                                        {{ $courrier->destinataire_telephone }}
                                    </a>
                                </strong>
                            </div>
                            @endif
                            @if($courrier->destinataire_adresse)
                            <div class="col-md-12">
                                <small class="text-muted d-block">Adresse</small>
                                <strong>{{ $courrier->destinataire_adresse }}</strong>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contenu du courrier -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 fw-bold">
                        <i class="bi bi-file-text me-2"></i>
                        Contenu du Courrier
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="courrier-content" style="white-space: pre-wrap; line-height: 1.8; font-family: 'Georgia', serif;">
                        {{ $courrier->contenu }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Colonne latérale -->
        <div class="col-lg-4">
            <!-- Actions rapides -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 fw-bold">
                        <i class="bi bi-lightning me-2"></i>
                        Actions Rapides
                    </h5>
                </div>
                <div class="card-body p-3">
                    <div class="d-grid gap-2">
                        <a href="{{ route('courriers-normaux.edit', $courrier) }}" class="btn btn-primary">
                            <i class="bi bi-pencil me-2"></i>
                            Modifier
                        </a>
                        @if($courrier->piece_jointe && \Storage::disk('public')->exists($courrier->piece_jointe))
                        <a href="{{ route('courriers-normaux.download', $courrier) }}" class="btn btn-outline-primary">
                            <i class="bi bi-download me-2"></i>
                            Télécharger PJ
                        </a>
                        @endif
                        <button onclick="window.print()" class="btn btn-outline-secondary">
                            <i class="bi bi-printer me-2"></i>
                            Imprimer
                        </button>
                    </div>
                </div>
            </div>

            <!-- Informations complémentaires -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 fw-bold">
                        <i class="bi bi-info-circle me-2"></i>
                        Informations
                    </h5>
                </div>
                <div class="card-body p-3">
                    <ul class="list-unstyled mb-0">
                        <li class="mb-3 pb-3 border-bottom">
                            <small class="text-muted d-block mb-1">Créé par</small>
                            <strong>{{ $courrier->user->name }}</strong>
                        </li>
                        @if($courrier->template)
                        <li class="mb-3 pb-3 border-bottom">
                            <small class="text-muted d-block mb-1">Template utilisé</small>
                            <strong>{{ $courrier->template->nom }}</strong>
                            <small class="d-block text-muted">{{ $courrier->template->category->nom }}</small>
                        </li>
                        @endif
                        @if($courrier->piece_jointe && \Storage::disk('public')->exists($courrier->piece_jointe))
                        <li class="mb-3 pb-3 border-bottom">
                            <small class="text-muted d-block mb-1">Pièce jointe</small>
                            <div class="d-flex align-items-center">
                                <i class="bi bi-paperclip text-primary me-2"></i>
                                <span class="text-truncate">{{ basename($courrier->piece_jointe) }}</span>
                            </div>
                        </li>
                        @endif
                        <li class="mb-3 pb-3 border-bottom">
                            <small class="text-muted d-block mb-1">Dernière modification</small>
                            <strong>{{ $courrier->updated_at->format('d/m/Y à H:i') }}</strong>
                        </li>
                        <li>
                            <small class="text-muted d-block mb-1">Statut actuel</small>
                            {!! $courrier->statut_badge !!}
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Historique -->
            <div class="card border-0 shadow-sm bg-light">
                <div class="card-body p-3">
                    <h6 class="fw-bold mb-3">
                        <i class="bi bi-clock-history me-2"></i>
                        Historique
                    </h6>
                    <div class="timeline">
                        <div class="timeline-item mb-3">
                            <div class="d-flex">
                                <div class="flex-shrink-0">
                                    <div class="rounded-circle bg-primary p-2" style="width: 30px; height: 30px;">
                                        <i class="bi bi-plus text-white" style="font-size: 14px;"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <small class="text-muted">Création</small>
                                    <div><small>{{ $courrier->created_at->format('d/m/Y H:i') }}</small></div>
                                </div>
                            </div>
                        </div>
                        @if($courrier->date_envoi)
                        <div class="timeline-item">
                            <div class="d-flex">
                                <div class="flex-shrink-0">
                                    <div class="rounded-circle bg-success p-2" style="width: 30px; height: 30px;">
                                        <i class="bi bi-send text-white" style="font-size: 14px;"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <small class="text-muted">Envoi</small>
                                    <div><small>{{ $courrier->date_envoi->format('d/m/Y H:i') }}</small></div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    .breadcrumb, .btn, .card-header, nav, .dropdown, .sticky-top { 
        display: none !important; 
    }
    .card { 
        border: none !important; 
        box-shadow: none !important; 
    }
}
.sticky-top {
    position: sticky;
    top: 20px;
}
</style>
@endsection