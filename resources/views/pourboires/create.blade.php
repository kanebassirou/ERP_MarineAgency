@extends('layouts.app')

@section('content')
<div class="container py-3">
  <h3 class="mb-3"><i class="bi bi-cash-coin me-2"></i>Nouveau pourboire</h3>
  <div class="card">
    <form method="POST" action="{{ route('pourboires.store') }}" class="card-body">
      @csrf
      @if ($errors->any())
        <div class="alert alert-danger">
          <ul class="mb-0">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Intitulé</label>
          <input name="intitule" class="form-control" value="{{ old('intitule') }}">
        </div>
        <div class="col-md-6">
          <label class="form-label">Facture associée</label>
          <select name="facture_id" id="facture_id" class="form-select">
            <option value="">-- Sélectionner une facture --</option>
            @foreach($factures as $f)
              <option value="{{ $f->id }}" data-montant="{{ (float)($f->montant_ttc ?? 0) }}" @selected(old('facture_id', $facture->id ?? '')==$f->id)>
                #{{ $f->numero_facture }} — {{ $f->client }} ({{ number_format($f->montant_ttc ?? 0,2,',',' ') }} FCFA)
              </option>
            @endforeach
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label">Bénéficiaire</label>
          <input name="personne" class="form-control" value="{{ old('personne') }}">
        </div>

        <div class="col-md-3">
          <label class="form-label">Type</label>
          <select name="type" id="type" class="form-select">
            <option value="fixed" @selected(old('type')==='fixed')>Montant fixe</option>
            <option value="percent" @selected(old('type')==='percent')>Pourcentage (%)</option>
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label">Valeur</label>
          <input type="number" step="0.01" min="0" name="valeur" id="valeur" class="form-control" value="{{ old('valeur') }}" placeholder="Ex: 5000 ou 10">
        </div>
        <div class="col-md-3">
          <label class="form-label">Catégorie</label>
          <input name="categorie" class="form-control" value="{{ old('categorie') }}" placeholder="Ex: Service, Livraison">
        </div>
        <div class="col-md-3">
          <label class="form-label">Devise</label>
          <input name="devise" class="form-control" value="{{ old('devise','FCFA') }}">
        </div>
        <div class="col-12">
          <small class="text-muted" id="apercu">Aperçu: facture 0 — pourboire 0 — total 0</small>
        </div>
      </div>

      <div class="mt-3 d-flex gap-2">
        <a href="{{ route('pourboires.index') }}" class="btn btn-secondary">Annuler</a>
        <button class="btn btn-primary">Enregistrer</button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function(){
  const select = document.getElementById('facture_id');
  const type = document.getElementById('type');
  const val = document.getElementById('valeur');
  const apercu = document.getElementById('apercu');
  function update(){
    const opt = select?.options[select.selectedIndex];
    const base = opt ? parseFloat(opt.dataset.montant||'0') : 0;
    const t = type?.value || 'fixed';
    const v = parseFloat(val?.value||'0')||0;
    const tip = t==='percent' ? base*(v/100) : v;
    const total = base + tip;
    if (apercu) apercu.textContent = `Aperçu: facture ${base.toFixed(2)} — pourboire ${tip.toFixed(2)} — total ${total.toFixed(2)}`;
  }
  select?.addEventListener('change', update);
  type?.addEventListener('change', update);
  val?.addEventListener('input', update);
  update();
});
</script>
@endpush
