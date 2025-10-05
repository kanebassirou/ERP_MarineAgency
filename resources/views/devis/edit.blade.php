<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier Devis - {{ $devis->numero }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
    <x-sidebar />

    <div class="main-content" style="margin-left: 250px;">
        <x-header />

        <div class="content-area p-4" style="margin-top: 80px; min-height: calc(100vh - 80px);">
            <div class="container-fluid">
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <div class="card shadow">
                            <div class="card-header bg-primary text-white">
                                <h4 class="mb-0">
                                    <i class="bi bi-pencil-square me-2"></i>
                                    Modifier le Devis {{ $devis->numero }}
                                </h4>
                            </div>
                            <div class="card-body">
                                @if($errors->any())
                                    <div class="alert alert-danger">
                                        <ul class="mb-0">
                                            @foreach($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <form action="{{ route('devis.update', $devis->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')

                                    <div class="row">
                                        <!-- Client -->
                                        <div class="col-md-6">
                                            <h6 class="fw-bold mb-3">Informations Client</h6>
                                            <div class="mb-3">
                                                <label for="client" class="form-label">Nom complet *</label>
                                                <input type="text" class="form-control @error('client') is-invalid @enderror"
                                                       id="client" name="client" value="{{ old('client', $devis->client) }}" required>
                                                @error('client')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Type de client</label>
                                                <div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input" type="radio" name="particulier_entreprise" id="edit_type_particulier" value="particulier" {{ old('particulier_entreprise', $devis->particulier_entreprise ?? 'particulier') == 'particulier' ? 'checked' : '' }}>
                                                        <label class="form-check-label" for="edit_type_particulier">Particulier</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input" type="radio" name="particulier_entreprise" id="edit_type_entreprise" value="entreprise" {{ old('particulier_entreprise', $devis->particulier_entreprise) == 'entreprise' ? 'checked' : '' }}>
                                                        <label class="form-check-label" for="edit_type_entreprise">Entreprise</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input" type="radio" name="particulier_entreprise" id="edit_type_navire" value="navire" {{ old('particulier_entreprise', $devis->particulier_entreprise) == 'navire' ? 'checked' : '' }}>
                                                        <label class="form-check-label" for="edit_type_navire">Navire</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <label for="email" class="form-label">Email</label>
                                                <input type="email" class="form-control @error('email') is-invalid @enderror"
                                                       id="email" name="email" value="{{ old('email', $devis->email) }}">
                                                @error('email')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <div class="mb-3">
                                                <label for="telephone" class="form-label">Téléphone</label>
                                                <input type="tel" class="form-control @error('telephone') is-invalid @enderror"
                                                       id="telephone" name="telephone" value="{{ old('telephone', $devis->telephone) }}">
                                                @error('telephone')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div id="edit_entreprise_fields" style="display: none;">
                                                <div class="mb-3">
                                                    <label for="entreprise_site_url" class="form-label">Site web de l'entreprise</label>
                                                    <input type="url" class="form-control @error('entreprise_site_url') is-invalid @enderror"
                                                           id="entreprise_site_url" name="entreprise_site_url" value="{{ old('entreprise_site_url', $devis->entreprise_site_url) }}">
                                                    @error('entreprise_site_url')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                                <div class="mb-3">
                                                    <label for="entreprise_reference" class="form-label">Référence entreprise</label>
                                                    <input type="text" class="form-control @error('entreprise_reference') is-invalid @enderror"
                                                           id="entreprise_reference" name="entreprise_reference" value="{{ old('entreprise_reference', $devis->entreprise_reference) }}">
                                                    @error('entreprise_reference')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                                <div class="mb-3">
                                                    <label for="entreprise_numero_tva" class="form-label">Numéro TVA</label>
                                                    <input type="text" class="form-control @error('entreprise_numero_tva') is-invalid @enderror"
                                                           id="entreprise_numero_tva" name="entreprise_numero_tva" value="{{ old('entreprise_numero_tva', $devis->entreprise_numero_tva) }}">
                                                    @error('entreprise_numero_tva')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <!-- Champs navire (affichés seulement si type = navire) -->
                                            <div id="edit_navire_fields" style="display: none;">
                                                <div class="mb-3">
                                                    <label for="navire_nom" class="form-label">Nom du navire</label>
                                                    <input type="text" class="form-control @error('navire_nom') is-invalid @enderror" id="navire_nom" name="navire_nom" value="{{ old('navire_nom', $devis->navire_nom) }}">
                                                    @error('navire_nom')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                                <div class="mb-3">
                                                    <label for="navire_imo" class="form-label">Numéro IMO</label>
                                                    <input type="text" class="form-control @error('navire_imo') is-invalid @enderror" id="navire_imo" name="navire_imo" value="{{ old('navire_imo', $devis->navire_imo) }}">
                                                    @error('navire_imo')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                                <div class="mb-3">
                                                    <label for="navire_commandant" class="form-label">Nom du commandant</label>
                                                    <input type="text" class="form-control @error('navire_commandant') is-invalid @enderror" id="navire_commandant" name="navire_commandant" value="{{ old('navire_commandant', $devis->navire_commandant) }}">
                                                    @error('navire_commandant')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                                <div class="mb-3">
                                                    <label for="navire_email" class="form-label">Email (navire)</label>
                                                    <input type="email" class="form-control @error('navire_email') is-invalid @enderror" id="navire_email" name="navire_email" value="{{ old('navire_email', $devis->navire_email) }}">
                                                    @error('navire_email')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                                <div class="mb-3">
                                                    <label for="navire_contact" class="form-label">Contact</label>
                                                    <input type="text" class="form-control @error('navire_contact') is-invalid @enderror" id="navire_contact" name="navire_contact" value="{{ old('navire_contact', $devis->navire_contact) }}">
                                                    @error('navire_contact')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                                <div class="mb-3">
                                                    <label for="navire_agence_sc" class="form-label">Agence (S/C)</label>
                                                    <input type="text" class="form-control @error('navire_agence_sc') is-invalid @enderror" id="navire_agence_sc" name="navire_agence_sc" value="{{ old('navire_agence_sc', $devis->navire_agence_sc) }}">
                                                    @error('navire_agence_sc')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Devis -->
                                        <div class="col-md-6">
                                            <h6 class="fw-bold mb-3">Informations Devis</h6>
                                            <div class="mb-3">
                                                <label for="numero" class="form-label">N° Devis</label>
                                                <input type="text" class="form-control" id="numero" value="{{ $devis->numero }}" readonly>
                                                <small class="text-muted">Le numéro ne peut pas être modifié</small>
                                            </div>
                                            <div class="mb-3">
                                                <label for="date" class="form-label">Date de validité *</label>
                                                <input type="date" class="form-control @error('date') is-invalid @enderror"
                                                       id="date" name="date" value="{{ old('date', $devis->date) }}" required>
                                                @error('date')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <div class="mb-3">
                                                <label for="montant" class="form-label">Montant *</label>
                                                <div class="input-group">
                                                    <input type="number" class="form-control @error('montant') is-invalid @enderror"
                                                           id="montant" name="montant" min="0" step="0.01"
                                                           value="{{ old('montant', $devis->montant) }}" required>
                                                    <select class="form-select @error('devise') is-invalid @enderror" name="devise" style="max-width: 100px;">
                                                        <option value="FCFA" {{ old('devise', $devis->devise) == 'FCFA' ? 'selected' : '' }}>FCFA</option>
                                                        <option value="EUR" {{ old('devise', $devis->devise) == 'EUR' ? 'selected' : '' }}>EUR</option>
                                                        <option value="USD" {{ old('devise', $devis->devise) == 'USD' ? 'selected' : '' }}>USD</option>
                                                    </select>
                                                </div>
                                                @error('montant')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                                @error('devise')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <div class="mb-3">
                                                <label for="statut" class="form-label">Statut</label>
                                                <select class="form-select @error('statut') is-invalid @enderror" name="statut">
                                                    <option value="En attente" {{ old('statut', $devis->statut) == 'En attente' ? 'selected' : '' }}>En attente</option>
                                                    <option value="Validé" {{ old('statut', $devis->statut) == 'Validé' ? 'selected' : '' }}>Validé</option>
                                                    <option value="Refusé" {{ old('statut', $devis->statut) == 'Refusé' ? 'selected' : '' }}>Refusé</option>
                                                    <option value="Expiré" {{ old('statut', $devis->statut) == 'Expiré' ? 'selected' : '' }}>Expiré</option>
                                                </select>
                                                @error('statut')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Services / Produits -->
                                    <hr>
                                    <h5>Services / Produits associés</h5>
                                    <div class="card p-3 mb-3">
                                        <div class="row g-2 align-items-end">
                                            <div class="col-md-6">
                                                <label class="form-label">Service / Produit</label>
                                                <select id="edit-devis-service-select" class="form-select">
                                                    <option value="">-- sélectionner --</option>
                                                    @foreach($services as $s)
                                                        <option value="{{ $s->id }}" data-prix="{{ $s->prix_unitaire }}">{{ $s->produit_service }} — {{ number_format($s->prix_unitaire,2,',',' ') }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-2">
                                                <label class="form-label">Quantité</label>
                                                <input id="edit-devis-service-qty" type="number" class="form-control" value="1" min="1">
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label">Prix</label>
                                                <input id="edit-devis-service-price" type="number" class="form-control" step="0.01" min="0">
                                            </div>
                                            <div class="col-md-1">
                                                <button id="edit-devis-add-service" type="button" class="btn btn-primary w-100">Ajouter</button>
                                            </div>
                                        </div>

                                        <table class="table mt-3" id="edit-devis-services-table">
                                            <thead>
                                                <tr>
                                                    <th>Nom</th>
                                                    <th>Qté</th>
                                                    <th>Prix</th>
                                                    <th></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($devis->services as $idx => $ds)
                                                    <tr>
                                                        <td>{{ $ds->produit_service }}<input type="hidden" name="services[{{ $idx }}][service_id]" value="{{ $ds->id }}"></td>
                                                        <td>{{ $ds->pivot->quantite }}<input type="hidden" name="services[{{ $idx }}][quantite]" value="{{ $ds->pivot->quantite }}"></td>
                                                        <td>{{ $ds->pivot->prix ?? $ds->prix_unitaire }}<input type="hidden" name="services[{{ $idx }}][prix]" value="{{ $ds->pivot->prix ?? $ds->prix_unitaire }}"></td>
                                                        <td><button type="button" class="btn btn-sm btn-danger remove">Suppr</button></td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>

                                    <!-- Actions -->
                                    <div class="text-end mt-4">
                                        <a href="{{ route('vent-module') }}" class="btn btn-secondary me-2">
                                            <i class="bi bi-arrow-left"></i> Annuler
                                        </a>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="bi bi-check-circle"></i> Mettre à jour
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const select = document.getElementById('edit-devis-service-select');
            const qty = document.getElementById('edit-devis-service-qty');
            const price = document.getElementById('edit-devis-service-price');
            const addBtn = document.getElementById('edit-devis-add-service');
            const tbody = document.querySelector('#edit-devis-services-table tbody');
            const montantInput = document.getElementById('montant');

            // remplir prix sur changement
            if (select) select.addEventListener('change', function () {
                const option = this.options[this.selectedIndex];
                price.value = option ? (option.dataset.prix || '') : '';
            });

            addBtn && addBtn.addEventListener('click', function () {
                const option = select.options[select.selectedIndex];
                if (!option || !option.value) return alert('Sélectionnez un service');
                const id = option.value;
                const name = option.text;
                const q = parseFloat(qty.value) || 1;
                const p = parseFloat(price.value) || parseFloat(option.dataset.prix) || 0;

                const rowIdx = tbody.children.length;
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td>${name}<input type="hidden" name="services[${rowIdx}][service_id]" value="${id}"></td>
                    <td>${q}<input type="hidden" name="services[${rowIdx}][quantite]" value="${q}"></td>
                    <td>${p}<input type="hidden" name="services[${rowIdx}][prix]" value="${p}"></td>
                    <td><button type="button" class="btn btn-sm btn-danger remove">Suppr</button></td>
                `;
                tbody.appendChild(tr);
                tr.querySelector('.remove').addEventListener('click', function () { tr.remove(); recalcMontant(); });

                // reset
                qty.value = 1;
                price.value = '';
                select.selectedIndex = 0;
                recalcMontant();
            });

            // supprimer existants
            document.querySelectorAll('#edit-devis-services-table .remove').forEach(btn => {
                btn.addEventListener('click', function () { this.closest('tr').remove(); recalcMontant(); });
            });

            function recalcMontant() {
                let total = 0;
                document.querySelectorAll('#edit-devis-services-table tbody tr').forEach(r => {
                    const q = parseFloat(r.querySelector('input[name$="[quantite]"]')?.value || r.cells[1].textContent) || 0;
                    const p = parseFloat(r.querySelector('input[name$="[prix]"]')?.value || r.cells[2].textContent) || 0;
                    total += q * p;
                });
                if (montantInput) montantInput.value = total.toFixed(2);
            }

            // initial calc
            recalcMontant();

            // toggle entreprise/navire fields
            function toggleClientTypeEdit() {
                const entCont = document.getElementById('edit_entreprise_fields');
                const navCont = document.getElementById('edit_navire_fields');
                const isPart = document.getElementById('edit_type_particulier')?.checked;
                const isEnt = document.getElementById('edit_type_entreprise')?.checked;
                const isNav = document.getElementById('edit_type_navire')?.checked;

                if (entCont) entCont.style.display = isEnt ? 'block' : 'none';
                if (navCont) navCont.style.display = isNav ? 'block' : 'none';
            }

            document.getElementById('edit_type_particulier')?.addEventListener('change', toggleClientTypeEdit);
            document.getElementById('edit_type_entreprise')?.addEventListener('change', toggleClientTypeEdit);
            document.getElementById('edit_type_navire')?.addEventListener('change', toggleClientTypeEdit);
            toggleClientTypeEdit();
        });
    </script>
</body>
</html>
