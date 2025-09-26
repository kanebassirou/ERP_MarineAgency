<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Bon de sortie {{ $bon->numero_bon }}</title>
    @vite(['resources/css/app.scss', 'resources/js/app.js'])
</head>
<body class="bg-light">
<x-sidebar />

<div class="main-content" style="margin-left: 250px;">
    <x-header />
    <div class="content-area p-4" style="margin-top: 80px; min-height: calc(100vh - 80px);">
        <div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3">Bon de sortie {{ $bon->numero_bon }}</h1>
        <a href="{{ route('bons-de-sortie.index') }}" class="btn btn-outline-secondary">Retour</a>
    </div>

    <div class="row g-3">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Informations générales</div>
                <div class="card-body">
                    <p><strong>Date émission:</strong> {{ optional($bon->date_emission)->format('d/m/Y') }}</p>
                    <p><strong>Heure émission:</strong> {{ optional($bon->heure_emission)->format('H:i') }}</p>
                    <p><strong>Type de sortie:</strong> {{ $bon->type_sortie ?? '-' }}</p>
                    <p><strong>Statut:</strong> <span class="badge bg-secondary">{{ ucfirst(str_replace('_',' ', $bon->statut)) }}</span></p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Destination</div>
                <div class="card-body">
                    <p><strong>Destination finale:</strong> {{ $bon->destination_finale ?? '-' }}</p>
                    <p><strong>Adresse:</strong> {{ $bon->adresse_destination ?? '-' }}</p>
                    <p><strong>Destinataire:</strong> {{ $bon->destinataire_nom ?? '-' }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Références</div>
                <div class="card-body">
                    <p><strong>Commande client:</strong> {{ $bon->reference_commande_client ?? '-' }}</p>
                    <p><strong>Facture associée:</strong> {{ $bon->numero_facture_associee ?? '-' }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Transport</div>
                <div class="card-body">
                    <p><strong>Transporteur:</strong> {{ $bon->transporteur_externe ?? '-' }}</p>
                    <p><strong>Chauffeur:</strong> {{ $bon->chauffeur_nom ?? '-' }}</p>
                    <p><strong>Plaque:</strong> {{ $bon->plaque_immatriculation ?? '-' }}</p>
                    <p><strong>Heure de départ:</strong> {{ optional($bon->heure_depart)->format('H:i') }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Informations logistiques</div>
                <div class="card-body">
                    <p><strong>Type d’emballage:</strong> {{ $bon->type_emballage ?? '-' }}</p>
                    <p><strong>Nombre de colis:</strong> {{ $bon->nombre_colis ?? '-' }}</p>
                    <p><strong>Numéro(s) colis / scellés:</strong> {{ $bon->numeros_colis_scelles ?? '-' }}</p>
                    <p><strong>Quai de chargement:</strong> {{ $bon->quai_chargement ?? '-' }}</p>
                    <p><strong>Moyen de chargement:</strong> {{ $bon->moyen_chargement ?? '-' }}</p>
                    <p><strong>Heure de chargement:</strong> {{ optional($bon->heure_chargement)->format('H:i') }}</p>
                </div>
            </div>
        </div>
    </div>
        </div>
    </div>
</div>
</body>
</html>
