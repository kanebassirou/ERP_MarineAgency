@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Nouvelle facture avoir</h1>
    <form method="POST" action="{{ route('facture_avoirs.store') }}">
        @csrf
        <div class="mb-3">
            <label for="facture_id" class="form-label">Facture liée</label>
            <select name="facture_id" id="facture_id" class="form-control" required>
                <option value="">Sélectionner une facture</option>
                @foreach($factures as $facture)
                    <option value="{{ $facture->id }}">{{ $facture->numero_facture }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="montant" class="form-label">Montant</label>
            <input type="number" step="0.01" name="montant" id="montant" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="motif" class="form-label">Motif</label>
            <textarea name="motif" id="motif" class="form-control"></textarea>
        </div>
        <div class="mb-3">
            <label for="date_avoir" class="form-label">Date de l'avoir</label>
            <input type="date" name="date_avoir" id="date_avoir" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">Créer</button>
        <a href="{{ route('facture_avoirs.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
@endsection
