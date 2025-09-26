<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nouveau bon de sortie</title>
    @vite(['resources/css/app.scss', 'resources/js/app.js'])
</head>
<body class="bg-light">
<x-sidebar />

<div class="main-content" style="margin-left: 250px;">
    <x-header />
    <div class="content-area p-4" style="margin-top: 80px; min-height: calc(100vh - 80px);">
        <div class="container-fluid">
    <h1 class="h3 mb-4">Nouveau bon de sortie</h1>

    <form method="POST" action="{{ route('bons-de-sortie.store') }}" class="card p-3">
        @csrf
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Numéro du bon</label>
                <input type="text" name="numero_bon" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Date d’émission</label>
                <input type="date" name="date_emission" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label">Heure d’émission</label>
                <input type="time" name="heure_emission" class="form-control">
            </div>

            <div class="col-md-4">
                <label class="form-label">Type de sortie</label>
                <input type="text" name="type_sortie" class="form-control" placeholder="vente, transfert, export, ...">
            </div>
            <div class="col-md-4">
                <label class="form-label">Destination finale</label>
                <input type="text" name="destination_finale" class="form-control" placeholder="magasin, client, chantier, ...">
            </div>
            <div class="col-md-4">
                <label class="form-label">Adresse de destination</label>
                <input type="text" name="adresse_destination" class="form-control">
            </div>

            <div class="col-md-4">
                <label class="form-label">Nom du destinataire</label>
                <input type="text" name="destinataire_nom" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label">Référence commande client</label>
                <input type="text" name="reference_commande_client" class="form-control" placeholder="PO / contrat">
            </div>
            <div class="col-md-4">
                <label class="form-label">Numéro de facture associée</label>
                <input type="text" name="numero_facture_associee" class="form-control">
            </div>

            <div class="col-md-4">
                <label class="form-label">Transporteur externe</label>
                <input type="text" name="transporteur_externe" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label">Chauffeur / transporteur</label>
                <input type="text" name="chauffeur_nom" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label">Plaque d’immatriculation</label>
                <input type="text" name="plaque_immatriculation" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label">Heure de départ</label>
                <input type="time" name="heure_depart" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label">Statut</label>
                <select name="statut" class="form-select" required>
                    <option value="en_preparation">En préparation</option>
                    <option value="valide">Validé</option>
                    <option value="en_cours">En cours</option>
                    <option value="cloture">Clôturé</option>
                </select>
            </div>
        </div>

        <hr class="my-4">
        <h5 class="mb-3">Informations logistiques</h5>
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Type d’emballage utilisé</label>
                <input type="text" name="type_emballage" class="form-control" placeholder="carton, palette, caisse, fût...">
            </div>
            <div class="col-md-4">
                <label class="form-label">Nombre de colis préparés</label>
                <input type="number" min="0" name="nombre_colis" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label">Numéro(s) de colis / scellés</label>
                <input type="text" name="numeros_colis_scelles" class="form-control" placeholder="séparés par virgule ou espace">
            </div>
            <div class="col-md-4">
                <label class="form-label">Quai de chargement</label>
                <input type="text" name="quai_chargement" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label">Moyen de chargement</label>
                <input type="text" name="moyen_chargement" class="form-control" placeholder="chariot, grue, manuel, camion...">
            </div>
            <div class="col-md-4">
                <label class="form-label">Heure de chargement</label>
                <input type="time" name="heure_chargement" class="form-control">
            </div>
        </div>

        <div class="mt-3 d-flex gap-2">
            <a href="{{ route('bons-de-sortie.index') }}" class="btn btn-outline-secondary">Annuler</a>
            <button class="btn btn-primary">Enregistrer</button>
        </div>
    </form>
        </div>
    </div>
</div>
</body>
</html>
