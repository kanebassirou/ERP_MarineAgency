@extends('layouts.app')

@section('content')
<div class="container py-3">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3><i class="bi bi-cash-coin me-2"></i>Pourboire #{{ $pourboire->id }}</h3>
    <a href="{{ route('pourboires.index') }}" class="btn btn-secondary">Retour</a>
  </div>

  <div class="card">
    <div class="card-body">
      <div class="row g-3">
        <div class="col-md-6">
          <div><strong>Intitulé:</strong> {{ $pourboire->intitule }}</div>
          <div><strong>Bénéficiaire:</strong> {{ $pourboire->personne }}</div>
          <div><strong>Catégorie:</strong> {{ $pourboire->categorie }}</div>
          <div><strong>Créé le:</strong> {{ $pourboire->created_at?->format('d/m/Y H:i') }}</div>
        </div>
        <div class="col-md-6">
          <div><strong>Type:</strong> {{ $pourboire->type }}</div>
          <div><strong>Valeur:</strong> {{ $pourboire->valeur }}</div>
          <div><strong>Montant:</strong> {{ number_format($pourboire->montant,2,',',' ') }} {{ $pourboire->devise }}</div>
          <div><strong>Facture:</strong>
            @if($pourboire->facture_id)
              <a href="{{ route('factures.show', $pourboire->facture_id) }}">#{{ $pourboire->facture_id }}</a>
            @else
              -
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
