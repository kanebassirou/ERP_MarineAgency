@extends('layouts.app')

@section('title', 'Rapports de Vente')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0">Rapports de Vente</h1>
                    <p class="text-muted">Analyse des performances commerciales</p>
                </div>
                <div>
                    <button class="btn btn-outline-primary me-2" onclick="window.print()">
                        <i class="bi bi-printer me-1"></i>Imprimer
                    </button>
                    <a href="{{ route('vent-module') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-1"></i>Retour
                    </a>
                </div>
            </div>

            <!-- Filtres avancés -->
            <div class="card mb-4">
                <div class="card-body">
                    <form method="GET" class="row g-3">
                        <div class="col-md-2">
                            <label for="periode" class="form-label">Période</label>
                            <select name="periode" id="periode" class="form-select">
                                <option value="mois" {{ request('periode', 'mois') == 'mois' ? 'selected' : '' }}>Mensuel</option>
                                <option value="trimestre" {{ request('periode') == 'trimestre' ? 'selected' : '' }}>Trimestriel</option>
                                <option value="annee" {{ request('periode') == 'annee' ? 'selected' : '' }}>Annuel</option>
                                <option value="custom" {{ request('periode') == 'custom' ? 'selected' : '' }}>Personnalisé</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="annee" class="form-label">Année</label>
                            <select name="annee" id="annee" class="form-select">
                                @for($i = 2020; $i <= date('Y') + 1; $i++)
                                    <option value="{{ $i }}" {{ request('annee', date('Y')) == $i ? 'selected' : '' }}>{{ $i }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="col-md-2" id="moisFilter">
                            <label for="mois" class="form-label">Mois</label>
                            <select name="mois" id="mois" class="form-select">
                                @php
                                    $moisNoms = ['Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'];
                                @endphp
                                @foreach($moisNoms as $index => $moisNom)
                                    <option value="{{ $index + 1 }}" {{ request('mois', date('n')) == $index + 1 ? 'selected' : '' }}>{{ $moisNom }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2" id="dateDebutFilter" style="display: none;">
                            <label for="date_debut" class="form-label">Date début</label>
                            <input type="date" name="date_debut" id="date_debut" class="form-control" value="{{ request('date_debut') }}">
                        </div>
                        <div class="col-md-2" id="dateFinFilter" style="display: none;">
                            <label for="date_fin" class="form-label">Date fin</label>
                            <input type="date" name="date_fin" id="date_fin" class="form-control" value="{{ request('date_fin') }}">
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-funnel me-1"></i>Filtrer
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Contenu du rapport (même que dans vent-module) -->
            <div id="rapportContent">
                @include('rapports._content', ['rapportData' => $rapportData])
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const periodeSelect = document.getElementById('periode');
    const moisFilter = document.getElementById('moisFilter');
    const dateDebutFilter = document.getElementById('dateDebutFilter');
    const dateFinFilter = document.getElementById('dateFinFilter');
    
    periodeSelect.addEventListener('change', function() {
        if (this.value === 'mois') {
            moisFilter.style.display = 'block';
            dateDebutFilter.style.display = 'none';
            dateFinFilter.style.display = 'none';
        } else if (this.value === 'custom') {
            moisFilter.style.display = 'none';
            dateDebutFilter.style.display = 'block';
            dateFinFilter.style.display = 'block';
        } else {
            moisFilter.style.display = 'none';
            dateDebutFilter.style.display = 'none';
            dateFinFilter.style.display = 'none';
        }
    });
    
    // Initialiser l'affichage
    periodeSelect.dispatchEvent(new Event('change'));
});
</script>
@endsection
