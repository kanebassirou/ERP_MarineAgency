<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Nouveau bon d’entrée - Ship Chandler</title>
  @vite(['resources/css/app.scss','resources/js/app.js'])
</head>
<body class="bg-light">
  <x-sidebar />
  <div class="main-content" style="margin-left:250px;">
    <x-header />
    <div class="content-area p-4" style="margin-top:80px; min-height:calc(100vh - 80px);">
      <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
          <div>
            <h1 class="fw-bold">Nouveau bon d’entrée</h1>
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('ship-chandler.index') }}">Ship Chandler</a></li>
                <li class="breadcrumb-item active">Créer</li>
              </ol>
            </nav>
          </div>
          <a href="{{ route('ship-chandler.index') }}" class="btn btn-secondary">Retour</a>
        </div>

        <div class="card">
          <div class="card-header"><h5 class="mb-0">Informations générales</h5></div>
          <div class="card-body">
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
            <form method="POST" action="{{ route('ship-chandler.store') }}">
              @csrf
              <div class="row">
                <div class="col-md-4 mb-3">
                  <label class="form-label">Date d’émission *</label>
                  <input type="date" name="date_emission" class="form-control" value="{{ old('date_emission', date('Y-m-d')) }}" required>
                </div>
                <div class="col-md-4 mb-3">
                  <label class="form-label">Heure d’émission *</label>
                  <input type="time" name="heure_emission" class="form-control" value="{{ old('heure_emission', date('H:i')) }}" required>
                </div>
                <div class="col-md-4 mb-3 d-flex align-items-end">
                  <div class="text-muted small">Le numéro du bon sera généré automatiquement</div>
                </div>
              </div>

              <div class="row">
                <div class="col-md-4 mb-3">
                  <label class="form-label">Type d’entrée *</label>
                  <select name="type_entree" class="form-select" required>
                    <option value="">Sélectionner...</option>
                    <option value="importation">Importation</option>
                    <option value="retour">Retour</option>
                    <option value="transfert interne">Transfert interne</option>
                    <option value="autre">Autre</option>
                  </select>
                </div>
                <div class="col-md-4 mb-3">
                  <label class="form-label">Référence du navire (nom)</label>
                  <input type="text" name="navire_nom" class="form-control" value="{{ old('navire_nom') }}">
                </div>
                <div class="col-md-2 mb-3">
                  <label class="form-label">Pavillon</label>
                  <input type="text" name="navire_pavillon" class="form-control" value="{{ old('navire_pavillon') }}">
                </div>
                <div class="col-md-2 mb-3">
                  <label class="form-label">IMO/MMSI</label>
                  <input type="text" name="navire_imo_mmsi" class="form-control" value="{{ old('navire_imo_mmsi') }}">
                </div>
              </div>

              <div class="row">
                <div class="col-md-4 mb-3">
                  <label class="form-label">Port d’origine</label>
                  <input type="text" name="port_origine" class="form-control" value="{{ old('port_origine') }}">
                </div>
                <div class="col-md-4 mb-3">
                  <label class="form-label">Date d’arrivée navire</label>
                  <input type="date" name="date_arrivee_navire" class="form-control" value="{{ old('date_arrivee_navire') }}">
                </div>
                <div class="col-md-4 mb-3">
                  <label class="form-label">Heure d’arrivée navire</label>
                  <input type="time" name="heure_arrivee_navire" class="form-control" value="{{ old('heure_arrivee_navire') }}">
                </div>
              </div>

              <div class="row">
                <div class="col-md-4 mb-3">
                  <label class="form-label">Numéro du manifeste maritime</label>
                  <input type="text" name="numero_manifeste_maritime" class="form-control" value="{{ old('numero_manifeste_maritime') }}">
                </div>
                <div class="col-md-4 mb-3">
                  <label class="form-label">Numéro du connaissement (BL)</label>
                  <input type="text" name="numero_connaissement" class="form-control" value="{{ old('numero_connaissement') }}">
                </div>
                <div class="col-md-4 mb-3">
                  <label class="form-label">Numéro du conteneur</label>
                  <input type="text" name="numero_conteneur" class="form-control" value="{{ old('numero_conteneur') }}">
                </div>
              </div>

              <div class="row">
                <div class="col-md-4 mb-3">
                  <label class="form-label">Transporteur / Compagnie maritime</label>
                  <input type="text" name="transporteur" class="form-control" value="{{ old('transporteur') }}">
                </div>
                <div class="col-md-4 mb-3">
                  <label class="form-label">Agent maritime / consignataire</label>
                  <input type="text" name="agent_maritime" class="form-control" value="{{ old('agent_maritime') }}">
                </div>
                <div class="col-md-4 mb-3">
                  <label class="form-label">Entrepôt / magasin de destination</label>
                  <input type="text" name="magasin_destination" class="form-control" value="{{ old('magasin_destination') }}">
                </div>
              </div>

              <div class="row">
                <div class="col-md-12 mb-3">
                  <label class="form-label">Personne qui réceptionne (nom)</label>
                  <input type="text" name="receptionnaire_nom" class="form-control" value="{{ old('receptionnaire_nom') }}">
                </div>
              </div>

              <div class="mb-3">
                <label class="form-label">Statut *</label>
                <select name="statut" class="form-select" required>
                  <option value="brouillon" selected>Brouillon</option>
                  <option value="valide">Validé</option>
                  <option value="cloture">Clôturé</option>
                </select>
              </div>

              <hr class="my-4">
              <h5 class="mb-3">Informations logistiques</h5>
              <div class="row">
                <div class="col-md-4 mb-3">
                  <label class="form-label">Type d’emballage utilisé</label>
                  <input type="text" name="type_emballage" class="form-control" value="{{ old('type_emballage') }}" placeholder="carton, caisse, palette, fût...">
                </div>
                <div class="col-md-4 mb-3">
                  <label class="form-label">Nombre de colis préparés</label>
                  <input type="number" name="nombre_colis" min="0" class="form-control" value="{{ old('nombre_colis') }}">
                </div>
                <div class="col-md-4 mb-3">
                  <label class="form-label">Numéro(s) de colis / scellés</label>
                  <input type="text" name="numeros_colis_scelles" class="form-control" value="{{ old('numeros_colis_scelles') }}" placeholder="Séparés par virgule">
                </div>
              </div>
              <div class="row">
                <div class="col-md-4 mb-3">
                  <label class="form-label">Quai de chargement</label>
                  <input type="text" name="quai_chargement" class="form-control" value="{{ old('quai_chargement') }}">
                </div>
                <div class="col-md-4 mb-3">
                  <label class="form-label">Moyen de chargement</label>
                  <input type="text" name="moyen_chargement" class="form-control" value="{{ old('moyen_chargement') }}" placeholder="chariot, grue, manuel, camion...">
                </div>
                <div class="col-md-4 mb-3">
                  <label class="form-label">Heure de chargement</label>
                  <input type="time" name="heure_chargement" class="form-control" value="{{ old('heure_chargement') }}">
                </div>
              </div>

              <!-- Marchandises -->
              <hr class="my-4">
              <h5 class="mb-3">Marchandises</h5>
              <div id="items-container">
                <div class="row g-2 item-row mb-2">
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
                    <button type="button" class="btn btn-outline-danger remove-item" disabled>&times;</button>
                  </div>
                </div>
              </div>
              <button type="button" id="add-item" class="btn btn-outline-primary btn-sm mb-3">Ajouter une ligne</button>

              <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('ship-chandler.index') }}" class="btn btn-secondary">Annuler</a>
                <button type="submit" class="btn btn-primary">Enregistrer</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
<script>
  (function(){
    const container = document.getElementById('items-container');
    const addBtn = document.getElementById('add-item');
    let index = 1;
    addBtn.addEventListener('click', function(){
      const row = document.createElement('div');
      row.className = 'row g-2 item-row mb-2';
      row.innerHTML = `
        <div class="col-md-5">
          <input type="text" name="items[${index}][designation]" class="form-control" placeholder="Désignation *" required>
        </div>
        <div class="col-md-2">
          <input type="text" name="items[${index}][unite]" class="form-control" placeholder="Unité">
        </div>
        <div class="col-md-2">
          <input type="number" min="1" name="items[${index}][quantite]" class="form-control" placeholder="Quantité *" required>
        </div>
        <div class="col-md-3 d-flex gap-2">
          <input type="text" name="items[${index}][code_article]" class="form-control" placeholder="Code article">
          <button type="button" class="btn btn-outline-danger remove-item">&times;</button>
        </div>`;
      container.appendChild(row);
      index++;
    });
    container.addEventListener('click', function(e){
      if(e.target.classList.contains('remove-item')){
        const row = e.target.closest('.item-row');
        row.parentNode.removeChild(row);
      }
    });
  })();
</script>
</html>
