@extends('layouts.app')

@section('content')
<div class="container-fluid py-3">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3><i class="bi bi-cash-stack me-2"></i>Pourboires</h3>
    <a href="{{ route('pourboires.create') }}" class="btn btn-primary">Nouveau</a>
  </div>

  <form method="GET" class="row g-2 align-items-end mb-3">
    <div class="col-auto">
      <label class="form-label mb-0">Catégorie</label>
      <select name="categorie" class="form-select">
        <option value="">Toutes</option>
        @foreach($categories as $cat)
          <option value="{{ $cat }}" @selected(request('categorie')===$cat)>{{ $cat }}</option>
        @endforeach
      </select>
    </div>
    <div class="col-auto">
      <label class="form-label mb-0">Bénéficiaire</label>
      <input name="beneficiaire" class="form-control" value="{{ request('beneficiaire') }}" placeholder="Nom">
    </div>
    <div class="col-auto">
      <label class="form-label mb-0">Facture #</label>
      <input name="facture_id" class="form-control" value="{{ request('facture_id') }}" placeholder="ID">
    </div>
    <div class="col-auto">
      <label class="form-label mb-0">Du</label>
      <input type="date" name="from" class="form-control" value="{{ request('from') }}">
    </div>
    <div class="col-auto">
      <label class="form-label mb-0">Au</label>
      <input type="date" name="to" class="form-control" value="{{ request('to') }}">
    </div>
    <div class="col-auto">
      <button class="btn btn-secondary">Filtrer</button>
    </div>
  </form>

  <div class="card">
    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead>
          <tr>
            <th>#</th>
            <th>Intitulé</th>
            <th>Bénéficiaire</th>
            <th>Facture liée</th>
            <th>Type</th>
            <th>Valeur</th>
            <th>Montant</th>
            <th>Catégorie</th>
            <th>Date</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          @forelse($pourboires as $p)
          <tr>
            <td>{{ $p->id }}</td>
            <td>{{ $p->intitule }}</td>
            <td>{{ $p->personne }}</td>
            <td>
              @if($p->facture)
                <a href="{{ route('factures.show', $p->facture) }}">
                  {{ $p->facture->numero_facture ?? ('#'.$p->facture_id) }}
                </a>
                <div class="text-muted small">
                  {{ number_format($p->facture->montant_ttc ?? 0, 2, ',', ' ') }} FCFA
                </div>
              @elseif($p->facture_id)
                <a href="{{ route('factures.show', $p->facture_id) }}">#{{ $p->facture_id }}</a>
              @else
                <span class="text-muted">—</span>
              @endif
            </td>
            <td>{{ $p->type }}</td>
            <td>{{ $p->valeur }}</td>
            <td>{{ number_format($p->montant,2,',',' ') }} {{ $p->devise }}</td>
            <td>{{ $p->categorie }}</td>
            <td>{{ $p->created_at?->format('d/m/Y') }}</td>
            <td class="text-end">
              <a href="{{ route('pourboires.show', $p) }}" class="btn btn-sm btn-outline-info">Voir</a>
              <form action="{{ route('pourboires.destroy', $p) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer ?')">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-outline-danger">Supprimer</button>
              </form>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="10" class="text-center text-muted">Aucun pourboire</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <div class="mt-3">
    {{ $pourboires->withQueryString()->links() }}
  </div>
</div>
@endsection
