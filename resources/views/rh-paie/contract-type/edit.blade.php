@extends('layouts.app')

@section('content')
    <div class="container">
        <h2 class="mb-4">Modifier le type de contrat</h2>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('type.contrat.update', $contractType->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="nom" class="form-label">Nom</label>
                <input type="text"
                       class="form-control @error('nom') is-invalid @enderror"
                       id="nom" name="nom"
                       value="{{ old('nom', $contractType->nom) }}" required>
                @error('nom')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="jours_conges_annuels" class="form-label">Jours de congés annuels</label>
                <input type="number"
                       class="form-control @error('jours_conges_annuels') is-invalid @enderror"
                       id="jours_conges_annuels" name="jours_conges_annuels"
                       value="{{ old('jours_conges_annuels', $contractType->jours_conges_annuels) }}" required>
                @error('jours_conges_annuels')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Description (optionnelle)</label>
                <textarea class="form-control @error('description') is-invalid @enderror"
                          id="description" name="description">{{ old('description', $contractType->description) }}</textarea>
                @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-warning">Mettre à jour</button>
            <a href="{{ route('type.contrat.index') }}" class="btn btn-secondary">Annuler</a>
        </form>

    </div>
@endsection
