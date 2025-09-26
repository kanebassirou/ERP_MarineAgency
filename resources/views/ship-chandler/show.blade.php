<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Bon d’entrée {{ $entry->numero_bon }} - Ship Chandler</title>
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
            <h1 class="fw-bold">Bon d’entrée</h1>
            <p class="text-muted">Référence <code>{{ $entry->numero_bon }}</code></p>
          </div>
          <a href="{{ route('ship-chandler.index') }}" class="btn btn-secondary">Retour</a>
        </div>

        <div class="card mb-3">
          <div class="card-header"><h5 class="mb-0">Informations générales</h5></div>
          <div class="card-body">
            <div class="row">
              <div class="col-md-4"><strong>Numéro du bon</strong><div>{{ $entry->numero_bon }}</div></div>
              <div class="col-md-4"><strong>Date d’émission</strong><div>{{ $entry->date_emission?->format('d/m/Y') }}</div></div>
              <div class="col-md-4"><strong>Heure d’émission</strong><div>{{ $entry->heure_emission?->format('H:i') }}</div></div>
            </div>
            <div class="row mt-2">
              <div class="col-md-4"><strong>Type d’entrée</strong><div>{{ ucfirst($entry->type_entree) }}</div></div>
              <div class="col-md-4"><strong>Statut</strong><div><span class="badge bg-{{ $entry->statut=='brouillon'?'secondary':($entry->statut=='valide'?'success':'dark') }}">{{ ucfirst($entry->statut) }}</span></div></div>
            </div>
          </div>
        </div>

        <div class="card mb-3">
          <div class="card-header"><h5 class="mb-0">Navire</h5></div>
          <div class="card-body">
            <div class="row">
              <div class="col-md-4"><strong>Nom du navire</strong><div>{{ $entry->navire_nom ?? '-' }}</div></div>
              <div class="col-md-2"><strong>Pavillon</strong><div>{{ $entry->navire_pavillon ?? '-' }}</div></div>
              <div class="col-md-2"><strong>IMO/MMSI</strong><div>{{ $entry->navire_imo_mmsi ?? '-' }}</div></div>
              <div class="col-md-4"><strong>Port d’origine</strong><div>{{ $entry->port_origine ?? '-' }}</div></div>
            </div>
            <div class="row mt-2">
              <div class="col-md-4"><strong>Date arrivée</strong><div>{{ $entry->date_arrivee_navire?->format('d/m/Y') ?? '-' }}</div></div>
              <div class="col-md-4"><strong>Heure arrivée</strong><div>{{ $entry->heure_arrivee_navire?->format('H:i') ?? '-' }}</div></div>
            </div>
          </div>
        </div>

        <div class="card mb-3">
          <div class="card-header"><h5 class="mb-0">Documents & transport</h5></div>
          <div class="card-body">
            <div class="row">
              <div class="col-md-4"><strong>Manifeste maritime</strong><div>{{ $entry->numero_manifeste_maritime ?? '-' }}</div></div>
              <div class="col-md-4"><strong>Connaissement (BL)</strong><div>{{ $entry->numero_connaissement ?? '-' }}</div></div>
              <div class="col-md-4"><strong>Conteneur</strong><div>{{ $entry->numero_conteneur ?? '-' }}</div></div>
            </div>
            <div class="row mt-2">
              <div class="col-md-6"><strong>Transporteur</strong><div>{{ $entry->transporteur ?? '-' }}</div></div>
              <div class="col-md-6"><strong>Agent maritime</strong><div>{{ $entry->agent_maritime ?? '-' }}</div></div>
            </div>
          </div>
        </div>

        <div class="card mb-3">
          <div class="card-header"><h5 class="mb-0">Réception</h5></div>
          <div class="card-body">
            <div class="row">
              <div class="col-md-4"><strong>Magasin de destination</strong><div>{{ $entry->magasin_destination ?? '-' }}</div></div>
              <div class="col-md-4"><strong>Réceptionnaire</strong><div>{{ $entry->receptionnaire_nom ?? '-' }}</div></div>
            </div>
          </div>
        </div>

        <div class="card mb-3">
          <div class="card-header"><h5 class="mb-0">Informations logistiques</h5></div>
          <div class="card-body">
            <div class="row">
              <div class="col-md-4"><strong>Type d’emballage</strong><div>{{ $entry->type_emballage ?? '-' }}</div></div>
              <div class="col-md-4"><strong>Nombre de colis</strong><div>{{ $entry->nombre_colis ?? '-' }}</div></div>
              <div class="col-md-4"><strong>Numéro(s) colis / scellés</strong><div>{{ $entry->numeros_colis_scelles ?? '-' }}</div></div>
            </div>
            <div class="row mt-2">
              <div class="col-md-4"><strong>Quai de chargement</strong><div>{{ $entry->quai_chargement ?? '-' }}</div></div>
              <div class="col-md-4"><strong>Moyen de chargement</strong><div>{{ $entry->moyen_chargement ?? '-' }}</div></div>
              <div class="col-md-4"><strong>Heure de chargement</strong><div>{{ optional($entry->heure_chargement)->format('H:i') ?? '-' }}</div></div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>
</body>
</html>
