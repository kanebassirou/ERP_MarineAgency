@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- En-tête -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-1">
                        <i class="bi bi-pie-chart text-primary me-2"></i>
                        Bilan Simplifié
    </h1>
                    <p class="text-muted mb-0">Vue synthétique de la situation financière</p>
                </div>
                <a href="{{ route('comptabilite.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Retour
                </a>
            </div>

            <!-- Filtres et Actions -->
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <form method="get" class="row g-3 align-items-end">
                        <!-- Période prédéfinie -->
                        <div class="col-md-3">
                            <label for="periode" class="form-label fw-semibold">
                                <i class="bi bi-calendar-range me-1"></i>
                                Période Prédéfinie
                            </label>
                            <select id="periode" name="periode" class="form-select" onchange="setPeriode(this.value)">
                                <option value="">Personnalisée</option>
                                <option value="mois_actuel" {{ request('periode') == 'mois_actuel' ? 'selected' : '' }}>
                                    Mois actuel
                                </option>
                                <option value="trimestre_actuel" {{ request('periode') == 'trimestre_actuel' ? 'selected' : '' }}>
                                    Trimestre actuel
                                </option>
                                <option value="annee_actuelle" {{ request('periode') == 'annee_actuelle' ? 'selected' : '' }}>
                                    Année actuelle
                                </option>
                                <option value="annee_precedente" {{ request('periode') == 'annee_precedente' ? 'selected' : '' }}>
                                    Année précédente
                                </option>
                            </select>
                        </div>

                        <!-- Date de début -->
                        <div class="col-md-3">
                            <label for="du" class="form-label fw-semibold">
                                <i class="bi bi-calendar-check me-1"></i>
                                Du (Début exercice)
                            </label>
                            <input type="date"
                                   id="du"
                                   name="du"
                                   value="{{ request('du', now()->startOfYear()->format('Y-m-d')) }}"
                                   class="form-control">
                </div>

                        <!-- Date de fin -->
                        <div class="col-md-3">
                            <label for="au" class="form-label fw-semibold">
                                <i class="bi bi-calendar-event me-1"></i>
                                Au (Fin période)
                            </label>
                            <input type="date"
                                   id="au"
                                   name="au"
                                   value="{{ request('au', now()->format('Y-m-d')) }}"
                                   class="form-control">
                </div>

                        <!-- Boutons d'action -->
                        <div class="col-md-3">
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="bi bi-calculator me-2"></i>
                                    Générer Bilan
                                </button>
                            </div>
                        </div>

                        <!-- Bouton Export Excel (pleine largeur sur mobile) -->
                        <div class="col-12">
                            <a href="{{ route('comptabilite.export.bilan-excel', request()->query()) }}"
                               class="btn btn-success btn-lg w-100">
                                <i class="bi bi-file-earmark-excel me-2"></i>
                                Exporter en Excel
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <script>
            function setPeriode(periode) {
                const duInput = document.getElementById('du');
                const auInput = document.getElementById('au');
                const today = new Date();

                switch(periode) {
                    case 'mois_actuel':
                        const startOfMonth = new Date(today.getFullYear(), today.getMonth(), 1);
                        duInput.value = startOfMonth.toISOString().split('T')[0];
                        auInput.value = today.toISOString().split('T')[0];
                        break;
                    case 'trimestre_actuel':
                        const quarter = Math.floor(today.getMonth() / 3);
                        const startOfQuarter = new Date(today.getFullYear(), quarter * 3, 1);
                        duInput.value = startOfQuarter.toISOString().split('T')[0];
                        auInput.value = today.toISOString().split('T')[0];
                        break;
                    case 'annee_actuelle':
                        const startOfYear = new Date(today.getFullYear(), 0, 1);
                        duInput.value = startOfYear.toISOString().split('T')[0];
                        auInput.value = today.toISOString().split('T')[0];
                        break;
                    case 'annee_precedente':
                        const lastYearStart = new Date(today.getFullYear() - 1, 0, 1);
                        const lastYearEnd = new Date(today.getFullYear() - 1, 11, 31);
                        duInput.value = lastYearStart.toISOString().split('T')[0];
                        auInput.value = lastYearEnd.toISOString().split('T')[0];
                        break;
                }
            }
            </script>

            <!-- Bilan -->
            <div class="row g-4">
                <!-- ACTIF -->
                <div class="col-lg-6">
                    <div class="card shadow-sm h-100">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0 fw-bold">
                                <i class="bi bi-briefcase me-2"></i>ACTIF
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3 pb-3 border-bottom">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="d-flex align-items-center gap-2">
                                        <i class="bi bi-people text-primary"></i>
                                        <strong>Créances clients (411000)</strong>
                                    </span>
                                    <span class="badge bg-primary fs-6">
                                        {{ number_format($bilan['actif']['clients'] ?? 0, 0, ',', ' ') }} FCFA
                                    </span>
                                </div>
                            </div>

                            <div class="mb-3 pb-3 border-bottom">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="d-flex align-items-center gap-2">
                                        <i class="bi bi-bank text-success"></i>
                                        <strong>Banque (512000)</strong>
                                    </span>
                                    <span class="badge bg-success fs-6">
                                        {{ number_format($bilan['actif']['banque'] ?? 0, 0, ',', ' ') }} FCFA
                                    </span>
                                </div>
                            </div>

                            <div class="mb-3 pb-3 border-bottom">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="d-flex align-items-center gap-2">
                                        <i class="bi bi-cash-coin text-warning"></i>
                                        <strong>Caisse (530000)</strong>
                                    </span>
                                    <span class="badge bg-warning fs-6">
                                        {{ number_format($bilan['actif']['caisse'] ?? 0, 0, ',', ' ') }} FCFA
                                    </span>
            </div>
        </div>

                            <div class="mb-3 pb-3 border-bottom">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="d-flex align-items-center gap-2">
                                        <i class="bi bi-box-seam text-info"></i>
                                        <strong>Stocks (3%)</strong>
                                    </span>
                                    <span class="badge bg-info fs-6">
                                        {{ number_format($bilan['actif']['stocks'] ?? 0, 0, ',', ' ') }} FCFA
                                    </span>
                                </div>
                            </div>

                            <div class="mt-4 pt-3 border-top border-primary border-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0 text-primary">TOTAL ACTIF</h5>
                                    <h4 class="mb-0 fw-bold text-primary">
                                        {{ number_format($bilan['actif']['total_actif'], 0, ',', ' ') }} FCFA
                                    </h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- PASSIF -->
                <div class="col-lg-6">
                    <div class="card shadow-sm h-100">
                        <div class="card-header bg-danger text-white">
                            <h5 class="mb-0 fw-bold">
                                <i class="bi bi-journal-minus me-2"></i>PASSIF
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3 pb-3 border-bottom">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="d-flex align-items-center gap-2">
                                        <i class="bi bi-shop text-danger"></i>
                                        <strong>Dettes fournisseurs (401000)</strong>
                                    </span>
                                    <span class="badge bg-danger fs-6">
                                        {{ number_format($bilan['passif']['fournisseurs'] ?? 0, 0, ',', ' ') }} FCFA
                                    </span>
                                </div>
                            </div>

                            <div class="mb-3 pb-3 border-bottom">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="d-flex align-items-center gap-2">
                                        <i class="bi bi-person-badge text-warning"></i>
                                        <strong>Personnel - Rémunérations dues (421000)</strong>
                                    </span>
                                    <span class="badge bg-warning fs-6">
                                        {{ number_format($bilan['passif']['personnel_du'] ?? 0, 0, ',', ' ') }} FCFA
                                    </span>
                                </div>
                            </div>

                            <div class="mb-3 pb-3 border-bottom">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="d-flex align-items-center gap-2 {{ $bilan['passif']['resultat'] >= 0 ? 'text-success' : 'text-danger' }}">
                                        <i class="bi bi-graph-{{ $bilan['passif']['resultat'] >= 0 ? 'up' : 'down' }}"></i>
                                        <strong>Résultat de l'exercice</strong>
                        @if($bilan['passif']['resultat'] >= 0)
                            <small>(Bénéfice)</small>
                        @else
                            <small>(Perte)</small>
                        @endif
                    </span>
                                    <span class="badge {{ $bilan['passif']['resultat'] >= 0 ? 'bg-success' : 'bg-danger' }} fs-6">
                                        {{ number_format($bilan['passif']['resultat'], 0, ',', ' ') }} FCFA
                    </span>
                                </div>
                </div>

                            <div class="mt-4 pt-3 border-top border-danger border-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0 text-danger">TOTAL PASSIF</h5>
                                    <h4 class="mb-0 fw-bold text-danger">
                                        {{ number_format($bilan['passif']['total_passif'], 0, ',', ' ') }} FCFA
                                    </h4>
                                </div>
                            </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Équilibre du bilan -->
            <div class="alert {{ $bilan['actif']['total_actif'] == $bilan['passif']['total_passif'] ? 'alert-success' : 'alert-danger' }} mt-4 shadow-sm">
        <div class="text-center">
                    <h4 class="alert-heading fw-bold">
                        <i class="bi bi-{{ $bilan['actif']['total_actif'] == $bilan['passif']['total_passif'] ? 'check-circle' : 'exclamation-triangle' }} me-2"></i>
                        Vérification de l'Équilibre
                    </h4>
                    <hr>
            @if($bilan['actif']['total_actif'] == $bilan['passif']['total_passif'])
                        <p class="fs-5 mb-2">✅ <strong>Bilan équilibré</strong></p>
                        <p class="mb-0">
                            Total Actif = Total Passif =
                            <strong>{{ number_format($bilan['actif']['total_actif'], 0, ',', ' ') }} FCFA</strong>
                        </p>
            @else
                        <p class="fs-5 mb-2">❌ <strong>Bilan déséquilibré</strong></p>
                        <p class="mb-0">
                            Écart: <strong>{{ number_format(abs($bilan['actif']['total_actif'] - $bilan['passif']['total_passif']), 0, ',', ' ') }} FCFA</strong>
                        </p>
            @endif
        </div>
    </div>

            <!-- Détail du Résultat -->
            @if(isset($bilan['detail_resultat']))
            <div class="card mt-4 border-info shadow-sm">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0 fw-bold">
                        <i class="bi bi-calculator me-2"></i>
                        Détail du Calcul du Résultat
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <!-- Produits -->
                        <div class="col-md-6">
                            <div class="card border-success h-100">
                                <div class="card-header bg-success bg-opacity-10">
                                    <h6 class="mb-0 text-success fw-bold">
                                        <i class="bi bi-plus-circle me-2"></i>
                                        Produits (Classe 7)
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="fs-5">Total Produits</span>
                                        <span class="fs-4 fw-bold text-success">
                                            {{ number_format($bilan['detail_resultat']['produits'], 0, ',', ' ') }} FCFA
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Charges -->
                        <div class="col-md-6">
                            <div class="card border-danger h-100">
                                <div class="card-header bg-danger bg-opacity-10">
                                    <h6 class="mb-0 text-danger fw-bold">
                                        <i class="bi bi-dash-circle me-2"></i>
                                        Charges (Classe 6)
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="mb-2 d-flex justify-content-between">
                                        <span>• Achats</span>
                                        <span class="fw-semibold">{{ number_format($bilan['detail_resultat']['achats'], 0, ',', ' ') }} FCFA</span>
                                    </div>
                                    <div class="mb-2 d-flex justify-content-between">
                                        <span>• Frais divers</span>
                                        <span class="fw-semibold">{{ number_format($bilan['detail_resultat']['frais_divers'], 0, ',', ' ') }} FCFA</span>
                                    </div>
                                    <div class="mb-2 d-flex justify-between">
                                        <span>• Salaires</span>
                                        <span class="fw-semibold">{{ number_format($bilan['detail_resultat']['salaires'], 0, ',', ' ') }} FCFA</span>
                                    </div>
                                    <div class="mb-3 d-flex justify-content-between">
                                        <span>• Charges sociales</span>
                                        <span class="fw-semibold">{{ number_format($bilan['detail_resultat']['charges_sociales'], 0, ',', ' ') }} FCFA</span>
                                    </div>
                                    <hr>
                                    <div class="d-flex justify-content-between">
                                        <span class="fs-5 fw-bold">Total Charges</span>
                                        <span class="fs-4 fw-bold text-danger">
                                            {{ number_format($bilan['detail_resultat']['total_charges'], 0, ',', ' ') }} FCFA
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Calcul du résultat -->
                        <div class="col-12">
                            <div class="card {{ $bilan['passif']['resultat'] >= 0 ? 'border-success bg-success' : 'border-danger bg-danger' }} bg-opacity-10">
                                <div class="card-body text-center">
                                    <h5 class="mb-3">Formule de Calcul</h5>
                                    <p class="fs-5 mb-0 {{ $bilan['passif']['resultat'] >= 0 ? 'text-success' : 'text-danger' }}">
                                        <strong>{{ number_format($bilan['detail_resultat']['produits'], 0, ',', ' ') }} FCFA</strong>
                                        <span class="mx-3">-</span>
                                        <strong>{{ number_format($bilan['detail_resultat']['total_charges'], 0, ',', ' ') }} FCFA</strong>
                                        <span class="mx-3">=</span>
                                        <strong class="fs-3">{{ number_format($bilan['passif']['resultat'], 0, ',', ' ') }} FCFA</strong>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif

    <!-- Aide à la lecture -->
            <div class="card mt-4 bg-light border-0 shadow-sm">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-info-circle me-2"></i>
                        Guide de Lecture du Bilan
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="fw-bold text-primary mb-3">
                                <i class="bi bi-briefcase me-2"></i>ACTIF
                            </h6>
                            <p class="small"><em>Ce que l'entreprise possède</em></p>
                            <ul class="list-unstyled">
                                <li class="mb-2">
                                    <i class="bi bi-check-circle text-success me-2"></i>
                                    <strong>Créances clients :</strong> Argent dû par les clients
                                </li>
                                <li class="mb-2">
                                    <i class="bi bi-check-circle text-success me-2"></i>
                                    <strong>Banque :</strong> Liquidités disponibles en banque
                                </li>
                                <li class="mb-2">
                                    <i class="bi bi-check-circle text-success me-2"></i>
                                    <strong>Caisse :</strong> Espèces en caisse
                                </li>
                                <li class="mb-2">
                                    <i class="bi bi-check-circle text-success me-2"></i>
                                    <strong>Stocks :</strong> Valeur des marchandises en stock
                                </li>
                </ul>
            </div>
                        <div class="col-md-6">
                            <h6 class="fw-bold text-danger mb-3">
                                <i class="bi bi-journal-minus me-2"></i>PASSIF
                            </h6>
                            <p class="small"><em>Ce que l'entreprise doit</em></p>
                            <ul class="list-unstyled">
                                <li class="mb-2">
                                    <i class="bi bi-check-circle text-danger me-2"></i>
                                    <strong>Dettes fournisseurs :</strong> Argent dû aux fournisseurs
                                </li>
                                <li class="mb-2">
                                    <i class="bi bi-check-circle text-danger me-2"></i>
                                    <strong>Personnel :</strong> Salaires et remboursements à verser
                                </li>
                                <li class="mb-2">
                                    <i class="bi bi-check-circle text-danger me-2"></i>
                                    <strong>Résultat :</strong> Bénéfice ou perte de l'exercice
                                </li>
                </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
