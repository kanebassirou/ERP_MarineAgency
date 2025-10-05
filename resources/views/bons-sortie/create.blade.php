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

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Veuillez corriger les erreurs suivantes :</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('bons-de-sortie.store', request()->only('from')) }}" class="card p-3">
        @csrf
        @if(request('from'))
            <input type="hidden" name="from" value="{{ request('from') }}">
        @endif
        <div class="row g-3">
            <div class="col-md-4 d-flex align-items-end">
                <div class="text-muted small">Le numéro du bon sera généré automatiquement</div>
            </div>
            <div class="col-md-4">
                <label class="form-label">Date d’émission</label>
                <input type="date" name="date_emission" class="form-control" value="{{ old('date_emission', date('Y-m-d')) }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Heure d’émission</label>
                <input type="time" name="heure_emission" class="form-control" value="{{ old('heure_emission', date('H:i')) }}">
            </div>

            <div class="col-md-4">
                <label class="form-label">Type de sortie</label>
                <input type="text" name="type_sortie" class="form-control" placeholder="vente, transfert, export, ..." value="{{ old('type_sortie') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Destination finale</label>
                <input type="text" name="destination_finale" class="form-control" placeholder="magasin, client, chantier, ..." value="{{ old('destination_finale') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Adresse de destination</label>
                <input type="text" name="adresse_destination" class="form-control" value="{{ old('adresse_destination') }}">
            </div>

            <div class="col-md-4">
                <label class="form-label">Nom du destinataire</label>
                <input type="text" name="destinataire_nom" class="form-control" value="{{ old('destinataire_nom') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Référence commande client</label>
                <input type="text" name="reference_commande_client" class="form-control" placeholder="PO / contrat" value="{{ old('reference_commande_client') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Numéro de facture associée</label>
                <input type="text" name="numero_facture_associee" class="form-control" value="{{ old('numero_facture_associee') }}">
            </div>

            <div class="col-md-4">
                <label class="form-label">Transporteur externe</label>
                <input type="text" name="transporteur_externe" class="form-control" value="{{ old('transporteur_externe') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Chauffeur / transporteur</label>
                <input type="text" name="chauffeur_nom" class="form-control" value="{{ old('chauffeur_nom') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Plaque d’immatriculation</label>
                <input type="text" name="plaque_immatriculation" class="form-control" value="{{ old('plaque_immatriculation') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Heure de départ</label>
                <input type="time" name="heure_depart" class="form-control" value="{{ old('heure_depart') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Statut</label>
                <select name="statut" class="form-select" required>
                    <option value="en_preparation" {{ old('statut')==='en_preparation' ? 'selected' : '' }}>En préparation</option>
                    <option value="valide" {{ old('statut')==='valide' ? 'selected' : '' }}>Validé</option>
                    <option value="en_cours" {{ old('statut')==='en_cours' ? 'selected' : '' }}>En cours</option>
                    <option value="cloture" {{ old('statut')==='cloture' ? 'selected' : '' }}>Clôturé</option>
                </select>
            </div>
        </div>

        <hr class="my-4">
        <h5 class="mb-3">Informations logistiques</h5>
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Type d’emballage utilisé</label>
                <input type="text" name="type_emballage" class="form-control" placeholder="carton, palette, caisse, fût..." value="{{ old('type_emballage') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Nombre de colis préparés</label>
                <input type="number" min="0" name="nombre_colis" class="form-control" value="{{ old('nombre_colis') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Numéro(s) de colis / scellés</label>
                <input type="text" name="numeros_colis_scelles" class="form-control" placeholder="séparés par virgule ou espace" value="{{ old('numeros_colis_scelles') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Quai de chargement</label>
                <input type="text" name="quai_chargement" class="form-control" value="{{ old('quai_chargement') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Moyen de chargement</label>
                <input type="text" name="moyen_chargement" class="form-control" placeholder="chariot, grue, manuel, camion..." value="{{ old('moyen_chargement') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Heure de chargement</label>
                <input type="time" name="heure_chargement" class="form-control" value="{{ old('heure_chargement') }}">
            </div>
        </div>

        <!-- Marchandises -->
        <hr class="my-4">
        <h5 class="mb-3">Marchandises</h5>
        <div id="bs-items">
            <div class="row g-2 bs-item mb-2">
                <div class="col-md-5">
                    <input type="text" name="items[0][designation]" class="form-control" placeholder="Désignation *" required>
                </div>
                <div class="col-md-2">
                    <input type="text" name="items[0][unite]" class="form-control" placeholder="Unité">
                </div>
                <div class="col-md-2">
                    <input type="number" min="1" name="items[0][quantite]" class="form-control" placeholder="Quantité *" required>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <input type="text" name="items[0][code_article]" class="form-control" placeholder="Code article">
                    <button type="button" class="btn btn-outline-danger rm-item" disabled>&times;</button>
                </div>
            </div>
        </div>
        <button type="button" id="add-bs-item" class="btn btn-outline-primary btn-sm mb-3">Ajouter une ligne</button>

        <div class="mt-3 d-flex gap-2">
            <a href="{{ route('ship-chandler.index', ['tab' => 'sorties']) }}" class="btn btn-outline-secondary">Annuler</a>
            <button class="btn btn-primary">Enregistrer</button>
        </div>
    </form>
        </div>
    </div>
</div>
</body>
<script>
    (function(){
        const cont = document.getElementById('bs-items');
        const add = document.getElementById('add-bs-item');
        let i = 1;
        add.addEventListener('click', function(){
            const row = document.createElement('div');
            row.className = 'row g-2 bs-item mb-2';
            row.innerHTML = `
                <div class="col-md-5">
                    <input type="text" name="items[${i}][designation]" class="form-control" placeholder="Désignation *" required>
                </div>
                <div class="col-md-2">
                    <input type="text" name="items[${i}][unite]" class="form-control" placeholder="Unité">
                </div>
                <div class="col-md-2">
                    <input type="number" min="1" name="items[${i}][quantite]" class="form-control" placeholder="Quantité *" required>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <input type="text" name="items[${i}][code_article]" class="form-control" placeholder="Code article">
                    <button type="button" class="btn btn-outline-danger rm-item">&times;</button>
                </div>`;
            cont.appendChild(row);
            i++;
        });
        cont.addEventListener('click', function(e){
            if(e.target.classList.contains('rm-item')){
                const row = e.target.closest('.bs-item');
                row.parentNode.removeChild(row);
            }
        });
    })();
</script>
</html>
