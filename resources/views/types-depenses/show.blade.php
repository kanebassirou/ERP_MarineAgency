@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-6">
            <h1 class="h3 mb-0 text-gray-800">
                <i class="bi bi-eye me-2 text-primary"></i>
                Détails du Type de Dépense
            </h1>
            <p class="text-muted">Informations détaillées sur le type de dépense sélectionné</p>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('types-depenses.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-2"></i>
                Retour à la liste
            </a>
            {{-- Check if $typeDepense exists and has an ID before generating the route --}}
            @if(isset($typeDepense) && $typeDepense->id)
                <a href="{{ route('types-depenses.edit', $typeDepense->id) }}" class="btn btn-warning">
                    <i class="bi bi-pencil me-2"></i>
                    Modifier
                </a>
            @endif
        </div>
    </div>

    {{-- Check if $typeDepense exists before displaying its properties --}}
    @if(isset($typeDepense))
        <div class="card shadow mb-4">
            <div class="card-header bg-primary text-white">
                <h6 class="m-0 font-weight-bold">
                    Informations Générales
                </h6>
            </div>
            <div class="card-body">
                <dl class="row">
                    <dt class="col-sm-3">Nom</dt>
                    <dd class="col-sm-9">{{ $typeDepense->nom ?? 'N/A' }}</dd>

                    <dt class="col-sm-3">Description</dt>
                    <dd class="col-sm-9">{{ $typeDepense->description ?? '-' }}</dd>

                    <dt class="col-sm-3">TVA Obligatoire</dt>
                    <dd class="col-sm-9">
                        @if($typeDepense->avec_tva_obligatoire ?? false)
                            <span class="badge bg-warning">Oui</span>
                            @if($typeDepense->taux_tva_defaut)
                                <small class="text-muted">({{ $typeDepense->taux_tva_defaut }}% par défaut)</small>
                            @endif
                        @else
                            <span class="badge bg-light text-dark">Non</span>
                        @endif
                    </dd>

                    <dt class="col-sm-3">Plafond</dt>
                    <dd class="col-sm-9">
                        @if($typeDepense->plafond_montant)
                            <span class="text-danger fw-bold">{{ number_format($typeDepense->plafond_montant, 2) }} €</span>
                        @else
                            <span class="text-muted">Aucun</span>
                        @endif
                    </dd>

                    <dt class="col-sm-3">Justificatif</dt>
                    <dd class="col-sm-9">
                        @if($typeDepense->justificatif_obligatoire ?? false)
                            <span class="badge bg-danger">Obligatoire</span>
                        @else
                            <span class="badge bg-success">Optionnel</span>
                        @endif
                    </dd>

                    <dt class="col-sm-3">Statut</dt>
                    <dd class="col-sm-9">
                        @if($typeDepense->actif ?? false)
                            <span class="badge bg-success">Actif</span>
                        @else
                            <span class="badge bg-danger">Inactif</span>
                        @endif
                    </dd>

                    <dt class="col-sm-3">Dépenses associées</dt>
                    <dd class="col-sm-9">{{ $typeDepense->depenses ? $typeDepense->depenses->count() : 0 }}</dd>
                </dl>
            </div>
        </div>
    @else
        <div class="alert alert-danger">
            <h4>Erreur</h4>
            <p>Le type de dépense demandé n'a pas pu être trouvé.</p>
            <a href="{{ route('types-depenses.index') }}" class="btn btn-primary">
                Retour à la liste
            </a>
        </div>
    @endif
</div>
@endsection