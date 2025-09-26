<!DOCTYPE html>
<html lang="fr">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Modifier bon d’entrée - Ship Chandler</title>
	@vite(['resources/css/app.scss','resources/js/app.js'])
	</head>
<body class="bg-light">
	<x-sidebar />
	<div class="main-content" style="margin-left:250px;">
		<x-header />
		<div class="content-area p-4" style="margin-top:80px; min-height:calc(100vh - 80px);">
			<div class="container-fluid">
				<div class="d-flex justify-content-between align-items-center mb-4">
					<h1 class="fw-bold">Modifier le bon d’entrée {{ $entry->numero_bon }}</h1>
					<a href="{{ route('ship-chandler.index') }}" class="btn btn-secondary">Retour</a>
				</div>

				<div class="card">
					<div class="card-header"><h5 class="mb-0">Informations générales</h5></div>
					<div class="card-body">
						<form method="POST" action="{{ route('ship-chandler.update', $entry) }}">
							@csrf
							@method('PUT')
							<div class="row">
								<div class="col-md-4 mb-3">
									<label class="form-label">Numéro du bon d’entrée</label>
									<input type="text" class="form-control" value="{{ $entry->numero_bon }}" disabled>
								</div>
								<div class="col-md-4 mb-3">
									<label class="form-label">Date d’émission *</label>
									<input type="date" name="date_emission" class="form-control" value="{{ old('date_emission', optional($entry->date_emission)->format('Y-m-d')) }}" required>
								</div>
								<div class="col-md-4 mb-3">
									<label class="form-label">Heure d’émission *</label>
									<input type="time" name="heure_emission" class="form-control" value="{{ old('heure_emission', optional($entry->heure_emission)->format('H:i')) }}" required>
								</div>
							</div>

							<div class="row">
								<div class="col-md-4 mb-3">
									<label class="form-label">Type d’entrée *</label>
									<input type="text" name="type_entree" class="form-control" value="{{ old('type_entree', $entry->type_entree) }}" required>
								</div>
								<div class="col-md-4 mb-3">
									<label class="form-label">Référence du navire (nom)</label>
									<input type="text" name="navire_nom" class="form-control" value="{{ old('navire_nom', $entry->navire_nom) }}">
								</div>
								<div class="col-md-2 mb-3">
									<label class="form-label">Pavillon</label>
									<input type="text" name="navire_pavillon" class="form-control" value="{{ old('navire_pavillon', $entry->navire_pavillon) }}">
								</div>
								<div class="col-md-2 mb-3">
									<label class="form-label">IMO/MMSI</label>
									<input type="text" name="navire_imo_mmsi" class="form-control" value="{{ old('navire_imo_mmsi', $entry->navire_imo_mmsi) }}">
								</div>
							</div>

							<div class="row">
								<div class="col-md-4 mb-3">
									<label class="form-label">Port d’origine</label>
									<input type="text" name="port_origine" class="form-control" value="{{ old('port_origine', $entry->port_origine) }}">
								</div>
								<div class="col-md-4 mb-3">
									<label class="form-label">Date d’arrivée navire</label>
									<input type="date" name="date_arrivee_navire" class="form-control" value="{{ old('date_arrivee_navire', optional($entry->date_arrivee_navire)->format('Y-m-d')) }}">
								</div>
								<div class="col-md-4 mb-3">
									<label class="form-label">Heure d’arrivée navire</label>
									<input type="time" name="heure_arrivee_navire" class="form-control" value="{{ old('heure_arrivee_navire', optional($entry->heure_arrivee_navire)->format('H:i')) }}">
								</div>
							</div>

							<div class="row">
								<div class="col-md-4 mb-3">
									<label class="form-label">Numéro du manifeste maritime</label>
									<input type="text" name="numero_manifeste_maritime" class="form-control" value="{{ old('numero_manifeste_maritime', $entry->numero_manifeste_maritime) }}">
								</div>
								<div class="col-md-4 mb-3">
									<label class="form-label">Numéro du connaissement (BL)</label>
									<input type="text" name="numero_connaissement" class="form-control" value="{{ old('numero_connaissement', $entry->numero_connaissement) }}">
								</div>
								<div class="col-md-4 mb-3">
									<label class="form-label">Numéro du conteneur</label>
									<input type="text" name="numero_conteneur" class="form-control" value="{{ old('numero_conteneur', $entry->numero_conteneur) }}">
								</div>
							</div>

							<div class="row">
								<div class="col-md-4 mb-3">
									<label class="form-label">Transporteur / Compagnie maritime</label>
									<input type="text" name="transporteur" class="form-control" value="{{ old('transporteur', $entry->transporteur) }}">
								</div>
								<div class="col-md-4 mb-3">
									<label class="form-label">Agent maritime / consignataire</label>
									<input type="text" name="agent_maritime" class="form-control" value="{{ old('agent_maritime', $entry->agent_maritime) }}">
								</div>
								<div class="col-md-4 mb-3">
									<label class="form-label">Entrepôt / magasin de destination</label>
									<input type="text" name="magasin_destination" class="form-control" value="{{ old('magasin_destination', $entry->magasin_destination) }}">
								</div>
							</div>

							<div class="row">
								<div class="col-md-12 mb-3">
									<label class="form-label">Personne qui réceptionne (nom)</label>
									<input type="text" name="receptionnaire_nom" class="form-control" value="{{ old('receptionnaire_nom', $entry->receptionnaire_nom) }}">
								</div>
							</div>

							<div class="mb-3">
								<label class="form-label">Statut *</label>
								<select name="statut" class="form-select" required>
									<option value="brouillon" @selected(old('statut',$entry->statut)==='brouillon')>Brouillon</option>
									<option value="valide" @selected(old('statut',$entry->statut)==='valide')>Validé</option>
									<option value="cloture" @selected(old('statut',$entry->statut)==='cloture')>Clôturé</option>
								</select>
							</div>

											<hr class="my-4">
											<h5 class="mb-3">Informations logistiques</h5>
											<div class="row">
												<div class="col-md-4 mb-3">
													<label class="form-label">Type d’emballage utilisé</label>
													<input type="text" name="type_emballage" class="form-control" value="{{ old('type_emballage', $entry->type_emballage) }}" placeholder="carton, caisse, palette, fût...">
												</div>
												<div class="col-md-4 mb-3">
													<label class="form-label">Nombre de colis préparés</label>
													<input type="number" name="nombre_colis" min="0" class="form-control" value="{{ old('nombre_colis', $entry->nombre_colis) }}">
												</div>
												<div class="col-md-4 mb-3">
													<label class="form-label">Numéro(s) de colis / scellés</label>
													<input type="text" name="numeros_colis_scelles" class="form-control" value="{{ old('numeros_colis_scelles', $entry->numeros_colis_scelles) }}" placeholder="Séparés par virgule">
												</div>
											</div>
											<div class="row">
												<div class="col-md-4 mb-3">
													<label class="form-label">Quai de chargement</label>
													<input type="text" name="quai_chargement" class="form-control" value="{{ old('quai_chargement', $entry->quai_chargement) }}">
												</div>
												<div class="col-md-4 mb-3">
													<label class="form-label">Moyen de chargement</label>
													<input type="text" name="moyen_chargement" class="form-control" value="{{ old('moyen_chargement', $entry->moyen_chargement) }}" placeholder="chariot, grue, manuel, camion...">
												</div>
												<div class="col-md-4 mb-3">
													<label class="form-label">Heure de chargement</label>
													<input type="time" name="heure_chargement" class="form-control" value="{{ old('heure_chargement', optional($entry->heure_chargement)->format('H:i')) }}">
												</div>
											</div>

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
</html>
