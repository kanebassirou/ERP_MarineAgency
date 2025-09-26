<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Module de Vente - MarineAgencie</title>
    @vite(['resources/css/app.scss', 'resources/js/app.js'])


    <!-- Bootstrap CSS et JS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body class="bg-light">

    <!-- Sidebar -->
    <x-sidebar />

    <!-- Main Content -->
    <div class="main-content" style="margin-left: 250px;">
        <!-- Fixed Top Header -->
        <x-header />

        <!-- Scrollable Content Area -->
        <div class="content-area p-4" style="margin-top: 80px; min-height: calc(100vh - 80px);">

            <!-- Messages de succès/erreur -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Titre et bouton -->
      <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
          <h1 class="fw-bold">Module de Vente</h1>
          <p class="text-muted">Gestion des ventes, devis et facturation</p>
        </div>
        <div>
                    <select id="villeSelect" class="form-select d-inline-block w-auto me-2">
            <option value="centre">Boutique Centre-ville</option>
            <option value="nord">Boutique Nord</option>
            <option value="sud">Boutique Sud</option>
          </select>
          <button id="btnCaisse" class="btn btn-dark">Caisse ouverte</button>
        </div>
      </div>

      <!-- Onglets -->
      <ul class="nav nav-tabs mt-4 mb-3">
        <li class="nav-item">
                    <a class="nav-link active" data-bs-toggle="tab" href="#devis">Devis</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" data-bs-toggle="tab" href="#services">Services</a>
        </li>
        <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#factures-pro-forma">Factures Pro Forma</a>
                </li>
        <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#creanciers">Facture Avoir</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" data-bs-toggle="tab" href="#rapports">Rapports</a>
        </li>
    <!-- Suppression du texte parasite -->
      </ul>

      <!-- Contenus des onglets -->
      <div class="tab-content">

        <!-- Devis -->
        <div class="tab-pane fade show active" id="devis">
          <div class="card shadow-sm">
            <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5>Devis et propositions</h5>
                                <button class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#nouveauDevisModal">+ Nouveau devis</button>
              </div>

              <table class="table" id="devisTable">
                <thead>
                  <tr>
                    <th>N° Devis</th>
                    <th>Client</th>
                    <th>Montant</th>
                                        <th>Téléphone</th>
                    <th>Email</th>
                    <th>Date</th>
                    <th>Statut</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($devis ?? [] as $devisItem)
                    <tr>
                      <td>{{ $devisItem->numero }}</td>
                                            <td>{{ $devisItem->client }}</td>
                                            <td>{{ number_format($devisItem->montant, 0, ',', ' ') }} {{ $devisItem->devise }}</td>
                                            <td>{{ $devisItem->telephone ?? '-' }}</td>
                                            <td>{{ $devisItem->email ?? '-' }}</td>
                                            <td>{{ $devisItem->date }}</td>
                      <td>
                        @if($devisItem->statut === 'En attente')
                          <span class="badge bg-warning text-dark">{{ $devisItem->statut }}</span>
                        @elseif($devisItem->statut === 'Validé')
                          <span class="badge bg-success">{{ $devisItem->statut }}</span>
                        @elseif($devisItem->statut === 'Refusé')
                          <span class="badge bg-danger">{{ $devisItem->statut }}</span>
                        @else
                                                    <span class="badge bg-secondary">{{ $devisItem->statut ?? 'En attente' }}</span>
                        @endif
                      </td>
                      <td>
                                                                                         <div class="btn-group" role="group">
     <a href="{{ route('devis.edit', $devisItem->id) }}" class="btn btn-sm btn-warning me-1" title="Modifier">
         <i class="bi bi-pencil"></i>
     </a>
    <a href="{{ route('devis.show', $devisItem->id) }}" class="btn btn-sm btn-info me-1" title="Voir">
        <i class="bi bi-eye"></i>
    </a>

                        @if($devisItem->statut === 'Validé')
         <a href="{{ route('devis.facturer', $devisItem->id) }}" class="btn btn-sm btn-success me-1" title="Facturer">
             Facturer
         </a>
                        @endif

     <form action="{{ route('devis.destroy', $devisItem->id) }}" method="POST" class="d-inline"
           onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce devis ?')">
         @csrf
         @method('DELETE')
         <button type="submit" class="btn btn-sm btn-danger" title="Supprimer">
             <i class="bi bi-trash"></i>
         </button>
     </form>
 </div>

                      </td>
                    </tr>
                  @empty
                    <tr>
                      <td colspan="8" class="text-center text-muted">Aucun devis trouvé</td>
                    </tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <!-- Services -->
        <div class="tab-pane fade" id="services">
          <div class="card shadow-sm">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-center mb-3">
                <h5>Produits & Services</h5>
                <div>
                  <a href="{{ route('services.index') }}" class="btn btn-outline-secondary me-2">Voir la gestion complète</a>
                  {{-- <button class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#createServiceModal">+ Nouveau</button> --}}
                </div>
              </div>

              <div class="table-responsive">
                {{-- <table class="table">
                  <thead>
                    <tr>
                      <th>Produit / Service</th>
                      <th>Prix</th>
                      <th>TVA</th>
                      <th>Quantité</th>
                      <th>Actions</th>
                    </tr>
                  </thead>
                  <tbody id="servicesListBody">
                    <!-- rempli via JS (fetch /api/services) -->
                  </tbody>
                </table> --}}
              </div>
            </div>
          </div>
        </div>

        <!-- Facturation -->
                <!-- <div class="tab-pane fade" id="facturation">
                    <div class="alert alert-info">Ici s'afficheront les facturations.</div>
                </div> -->

        <!-- Factures Pro Forma -->
        <div class="tab-pane fade" id="factures-pro-forma">
          <div class="card shadow-sm">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-center mb-3">
                <h5>Factures Pro Forma</h5>
                <a href="{{ route('factures.par-type', 'pro_forma') }}" class="btn btn-outline-primary">
                  <i class="bi bi-eye"></i> Voir toutes
                </a>
              </div>

              <table class="table">
                <thead>
                  <tr>
                    <th>N° Facture</th>
                    <th>Devis associé</th>
                    <th>Client</th>
                    <th>Montant TTC</th>
                    <th>Date création</th>
                    <th>Échéance</th>
                    <th>Statut</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($facturesProForma ?? [] as $facture)
                    <tr>
                      <td><strong>{{ $facture->numero_facture }}</strong></td>
                      <td>
                        @if($facture->devis)
                          <a href="{{ route('devis.show', $facture->devis) }}" class="text-decoration-none">
                            {{ $facture->devis->numero }}
                          </a>
                        @else
                          -
                        @endif
                      </td>
                      <td>{{ $facture->client }}</td>
                      <td>{{ number_format($facture->montant_ttc, 2, ',', ' ') }} FCFA</td>
                      <td>{{ $facture->date_facture ? \Carbon\Carbon::parse($facture->date_facture)->format('d/m/Y') : '-' }}</td>
                      <td>{{ $facture->date_echeance ? \Carbon\Carbon::parse($facture->date_echeance)->format('d/m/Y') : '-' }}</td>
                      <td>
                        @php
                          $statut = $facture->statut_facture ?? $facture->statut_paiement ?? 'Brouillon';
                          $isProForma = ($facture->type === 'Pro Forma' || $facture->type === 'pro_forma');
                        @endphp
                        @if($statut === 'Brouillon')
                          <span class="badge bg-secondary">{{ $statut }}</span>
                        @elseif($statut === 'Envoyée')
                          @if($isProForma)
                            <span class="badge bg-success">{{ $statut }}</span>
                          @else
                            <span class="badge bg-warning text-dark">{{ $statut }}</span>
                          @endif
                        @elseif($statut === 'Payée' && !$isProForma)
                          <span class="badge bg-primary">{{ $statut }}</span>
                        @elseif($statut === 'Annulée')
                          <span class="badge bg-danger">{{ $statut }}</span>
                        @else
                          <span class="badge bg-light text-dark">{{ $statut }}</span>
                        @endif
                      </td>
                      <td>
                        <div class="btn-group btn-group-sm">
                          <!-- Boutons d'action rapide selon le statut et le type -->
                          @if($isProForma)
                            @if($statut === 'Brouillon')
                              <button type="button" class="btn btn-success btn-sm"
                                      onclick="changerStatutRapide({{ $facture->id }}, 'Envoyée')"
                                      title="Marquer comme envoyée">
                                <i class="bi bi-send"></i>
                              </button>
                            @endif

                            @if($statut === 'Envoyée')
                              <button type="button" class="btn btn-warning btn-sm"
                                      onclick="changerStatutRapide({{ $facture->id }}, 'Brouillon')"
                                      title="Remettre en brouillon pour modification">
                                <i class="bi bi-arrow-counterclockwise"></i>
                              </button>
                            @endif
                          @else
                            @if(in_array($statut, ['Brouillon', 'Prête']))
                              <button type="button" class="btn btn-success btn-sm"
                                      onclick="changerStatutRapide({{ $facture->id }}, 'Envoyée')"
                                      title="Marquer comme envoyée">
                                <i class="bi bi-send"></i>
                              </button>
                            @endif

                            @if($statut === 'Envoyée')
                              <button type="button" class="btn btn-primary btn-sm"
                                      onclick="changerStatutRapide({{ $facture->id }}, 'Payée')"
                                      title="Marquer comme payée">
                                <i class="bi bi-check-circle"></i>
                              </button>
                            @endif
                          @endif

                          <!-- Boutons standards -->
                          <a href="{{ route('factures.show', $facture) }}" class="btn btn-outline-primary btn-sm" title="Voir">
                            <i class="bi bi-eye"></i>
                          </a>
                          <a href="{{ route('factures.telecharger', $facture) }}" class="btn btn-outline-success btn-sm" target="_blank" title="PDF">
                            <i class="bi bi-file-pdf"></i>
                          </a>
                          @if(in_array($statut, ['Brouillon', 'Prête']))
                            <a href="{{ route('factures.edit', $facture) }}" class="btn btn-outline-warning btn-sm" title="Modifier">
                              <i class="bi bi-pencil"></i>
                            </a>
                          @endif

                          <!-- Bouton supprimer spécifique aux factures Pro Forma -->
                          @if($isProForma)
                            <button type="button" class="btn btn-outline-danger btn-sm"
                                    onclick="confirmerSuppression({{ $facture->id }}, '{{ $facture->numero_facture }}')"
                                    title="Supprimer cette facture Pro Forma">
                              <i class="bi bi-trash"></i>
                            </button>
                          @endif
                        </div>
                      </td>
                    </tr>
                  @empty
                    <tr>
                      <td colspan="8" class="text-center text-muted py-4">
                        <i class="bi bi-file-earmark-text display-1 d-block mb-2"></i>
                        Aucune facture Pro Forma trouvée
                      </td>
                    </tr>
                  @endforelse
                </tbody>
              </table>

              @if(count($facturesProForma ?? []) > 0)
                <div class="mt-3">
                  <small class="text-muted">
                    <i class="bi bi-info-circle"></i>
                    Les factures Pro Forma sont générées automatiquement lors de la création d'un devis.
                  </small>
                </div>
              @endif
            </div>
          </div>
        </div>

        <!-- Facture Avoir -->
        <div class="tab-pane fade" id="creanciers">
          @include('facture_avoirs._index')
        </div>

        <!-- Rapports -->
        <div class="tab-pane fade" id="rapports">
            <div class="row mb-4">
                <!-- Filtres de période -->
                <div class="col-md-12">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">
                                <i class="bi bi-graph-up me-2"></i>Rapports de Vente
                            </h5>
                            <div class="row mb-3">
                                <div class="col-md-3">
                                    <label for="periodeSelect" class="form-label">Période</label>
                                    <select id="periodeSelect" class="form-select">
                                        <option value="mois" {{ (request('periode', 'mois') == 'mois') ? 'selected' : '' }}>Ce mois</option>
                                        <option value="trimestre" {{ (request('periode') == 'trimestre') ? 'selected' : '' }}>Ce trimestre</option>
                                        <option value="annee" {{ (request('periode') == 'annee') ? 'selected' : '' }}>Cette année</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label for="anneeSelect" class="form-label">Année</label>
                                    <select id="anneeSelect" class="form-select">
                                        @for($i = 2020; $i <= date('Y') + 1; $i++)
                                            <option value="{{ $i }}" {{ (request('annee', date('Y')) == $i) ? 'selected' : '' }}>{{ $i }}</option>
                                        @endfor
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label for="moisSelect" class="form-label">Mois</label>
                                    <select id="moisSelect" class="form-select">
                                        @foreach(['Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'] as $index => $mois)
                                            <option value="{{ $index + 1 }}" {{ (request('mois', date('n')) == $index + 1) ? 'selected' : '' }}>{{ $mois }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3 d-flex align-items-end">
                                    <button id="filtrerRapports" class="btn btn-primary">
                                        <i class="bi bi-funnel me-1"></i>Filtrer
                                    </button>
                                    <button id="exporterRapports" class="btn btn-success ms-2">
                                        <i class="bi bi-file-excel me-1"></i>Exporter
                                    </button>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistiques générales -->
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6>Devis Créés</h6>
                                    <h3 id="totalDevis">{{ $rapportData['stats']['totalDevis'] ?? 0 }}</h3>
                                </div>
                                <div class="align-self-center">
                                    <i class="bi bi-file-earmark-text" style="font-size: 2rem;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6>Devis Validés</h6>
                                    <h3 id="devisValides">{{ $rapportData['stats']['devisValides'] ?? 0 }}</h3>
                                </div>
                                <div class="align-self-center">
                                    <i class="bi bi-check-circle" style="font-size: 2rem;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-secondary text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6>Montant total des Devis</h6>
                                    <h3 id="devisMontantTotal">{{ isset($rapportData['stats']['devisMontantTotal']) ? number_format($rapportData['stats']['devisMontantTotal'], 0, ',', ' ') : 0 }} FCFA</h3>
                                </div>
                                <div class="align-self-center">
                                    <i class="bi bi-file-text" style="font-size: 2rem;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

      <!-- KPI supplémentaires -->
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card bg-danger text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6>Avoirs (Nombre / Montant)</h6>
                                    <h3>
                                        <span id="totalAvoirs">{{ $rapportData['stats']['totalAvoirs'] ?? 0 }}</span>
                                        <small class="ms-2" id="totalAvoirsMontant">{{ isset($rapportData['stats']['totalAvoirsMontant']) ? number_format($rapportData['stats']['totalAvoirsMontant'], 0, ',', ' ') : 0 }} FCFA</small>
                                    </h3>
                                </div>
                                <div class="align-self-center">
                                    <i class="bi bi-receipt-cutoff" style="font-size: 2rem;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-info text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6>Total Factures</h6>
                                    <h3 id="totalFactures">{{ $rapportData['stats']['totalFactures'] ?? 0 }}</h3>
                                </div>
                                <div class="align-self-center">
                                    <i class="bi bi-receipt" style="font-size: 2rem;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-dark text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6>Services ou Produits</h6>
                                    <h3>
                                        <span id="servicesCatalogue">{{ $rapportData['stats']['servicesCatalogue'] ?? 0 }}</span>
                                        {{-- <small class="ms-2" id="servicesVendus">{{ $rapportData['stats']['servicesVendus'] ?? 0 }}</small> --}}
                                    </h3>
                                </div>
                                <div class="align-self-center">
                                    <i class="bi bi-grid" style="font-size: 2rem;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>      <!-- Graphiques -->
            <div class="row mb-4">
                <!-- Évolution des ventes -->
                <div class="col-md-8">
                    <div class="card shadow-sm">
                        <div class="card-body">
              <h5 class="card-title" id="evolutionTitle">Évolution des Ventes {{ $rapportData['annee'] ?? date('Y') }}</h5>
              <div style="height:300px">
                <canvas id="evolutionVentesChart"></canvas>
              </div>
                        </div>
                    </div>
                </div>
                <!-- Répartition par statut -->
                <div class="col-md-4">
                    <div class="card shadow-sm">
                        <div class="card-body">
              <h5 class="card-title">Performance Devis</h5>
              <div style="height:300px">
                <canvas id="performanceDevisChart"></canvas>
              </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tableaux détaillés -->
            <div class="row">
                <!-- Top clients -->
                <div class="col-md-6">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">Top 10 Clients</h5>
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Client</th>
                                            <th>Nb Devis</th>
                                            <th>Montant Total</th>
                                        </tr>
                                    </thead>
                                    <tbody id="topClientsTable">
                                        @if(isset($rapportData['topClients']))
                                            @foreach($rapportData['topClients'] as $client)
                                                <tr>
                                                    <td>{{ $client->client }}</td>
                                                    <td>{{ $client->nombre_devis }}</td>
                                                    <td>{{ number_format($client->total, 0, ',', ' ') }} FCFA</td>
                                                </tr>
                                            @endforeach
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Répartition par service -->
                <div class="col-md-6">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">Répartition par Service</h5>
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Service</th>
                                            <th>Nb Ventes</th>
                                            <th>Montant</th>
                                        </tr>
                                    </thead>
                                    <tbody id="repartitionServicesTable">
                                        @if(isset($rapportData['repartitionServices']))
                                            @foreach($rapportData['repartitionServices'] as $service)
                                                <tr>
                                                    <td>{{ $service->nom }}</td>
                                                    <td>{{ $service->nombre }}</td>
                                                    <td>{{ number_format($service->total, 0, ',', ' ') }} FCFA</td>
                                                </tr>
                                            @endforeach
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
      </div>
        </div>
    </div>

    <!-- Modal Nouveau Devis -->
    <div class="modal fade" id="nouveauDevisModal" tabindex="-1" aria-labelledby="nouveauDevisModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="nouveauDevisModalLabel">
                        <i class="bi bi-file-earmark-text me-2"></i>Nouveau Devis
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('devis.store') }}" method="POST">
                        @csrf
                        <div class="row mb-4">
                            <!-- Client -->
                            <div class="col-md-6">
                                <h6 class="fw-bold mb-3">Informations Client</h6>
                                <div class="mb-3">
                                    <label for="client" class="form-label">Nom complet *</label>
                                    <input type="text" class="form-control @error('client') is-invalid @enderror"
                                           id="client" name="client" value="{{ old('client') }}" required>
                                    @error('client')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                <div class="mb-3">
                  <label class="form-label">Type de client</label>
                  <div id="partTypeRadios">
                    <div class="form-check form-check-inline">
                      <input class="form-check-input" type="radio" name="particulier_entreprise" id="type_particulier" value="particulier" {{ old('particulier_entreprise', 'particulier') == 'particulier' ? 'checked' : '' }}>
                      <label class="form-check-label" for="type_particulier">Particulier</label>
                    </div>
                    <div class="form-check form-check-inline">
                      <input class="form-check-input" type="radio" name="particulier_entreprise" id="type_entreprise" value="entreprise" {{ old('particulier_entreprise') == 'entreprise' ? 'checked' : '' }}>
                      <label class="form-check-label" for="type_entreprise">Entreprise</label>
                    </div>
                    <div class="form-check form-check-inline">
                      <input class="form-check-input" type="radio" name="particulier_entreprise" id="type_navire" value="navire" {{ old('particulier_entreprise') == 'navire' ? 'checked' : '' }}>
                      <label class="form-check-label" for="type_navire">Navire</label>
                    </div>
                  </div>
                </div>
                <div class="mb-3">
                  <label for="email" class="form-label">Email</label>
                  <input type="email" class="form-control @error('email') is-invalid @enderror"
                       id="email" name="email" value="{{ old('email') }}">
                  @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>
                <div class="mb-3">
                  <label for="telephone" class="form-label">Téléphone</label>
                  <input type="tel" class="form-control @error('telephone') is-invalid @enderror"
                       id="telephone" name="telephone" value="{{ old('telephone') }}">
                  @error('telephone')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>

                <!-- Champs entreprise (cachés sauf si type=entreprise) -->
                <div id="entreprise-fields" style="display: none;">
                  <div class="mb-3">
                    <label for="entreprise_site_url" class="form-label">Site web de l'entreprise</label>
                    <input type="url" class="form-control @error('entreprise_site_url') is-invalid @enderror"
                         id="entreprise_site_url" name="entreprise_site_url" value="{{ old('entreprise_site_url') }}">
                    @error('entreprise_site_url')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="mb-3">
                    <label for="entreprise_reference" class="form-label">Référence entreprise</label>
                    <input type="text" class="form-control @error('entreprise_reference') is-invalid @enderror"
                         id="entreprise_reference" name="entreprise_reference" value="{{ old('entreprise_reference') }}">
                    @error('entreprise_reference')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="mb-3">
                    <label for="entreprise_numero_tva" class="form-label">Numéro TVA</label>
                    <input type="text" class="form-control @error('entreprise_numero_tva') is-invalid @enderror"
                         id="entreprise_numero_tva" name="entreprise_numero_tva" value="{{ old('entreprise_numero_tva') }}">
                    @error('entreprise_numero_tva')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                </div>

                <!-- Champs navire (cachés sauf si type=navire) -->
                <div id="navire-fields" style="display: none;">
                  <div class="mb-3">
                    <label for="navire_nom" class="form-label">Nom du navire</label>
                    <input type="text" class="form-control" id="navire_nom" name="navire_nom" value="{{ old('navire_nom') }}">
                  </div>
                  <div class="mb-3">
                    <label for="navire_imo" class="form-label">Numéro IMO</label>
                    <input type="text" class="form-control" id="navire_imo" name="navire_imo" value="{{ old('navire_imo') }}">
                  </div>
                  <div class="mb-3">
                    <label for="navire_commandant" class="form-label">Nom du commandant</label>
                    <input type="text" class="form-control" id="navire_commandant" name="navire_commandant" value="{{ old('navire_commandant') }}">
                  </div>
                  <div class="mb-3">
                    <label for="navire_email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="navire_email" name="navire_email" value="{{ old('navire_email') }}">
                  </div>
                  <div class="mb-3">
                    <label for="navire_contact" class="form-label">Contact</label>
                    <input type="text" class="form-control" id="navire_contact" name="navire_contact" value="{{ old('navire_contact') }}">
                  </div>
                  <div class="mb-3">
                    <label for="navire_agence_sc" class="form-label">Nom Agence (S/C)</label>
                    <input type="text" class="form-control" id="navire_agence_sc" name="navire_agence_sc" value="{{ old('navire_agence_sc') }}">
                  </div>
                </div>
                            </div>

                            <!-- Devis -->
                            <div class="col-md-6">
                                <h6 class="fw-bold mb-3">Informations Devis</h6>
                                <div class="mb-3">
                                    <label for="numero" class="form-label">N° Devis</label>
                                    <input type="text" class="form-control" id="numero" value="DEV..." readonly>
                                    <!-- <small class="text-muted">Le numéro sera généré automatiquement (DEV001, DEV002, etc.)</small> -->
                                </div>
                                <div class="mb-3">
                                    <label for="date" class="form-label">Date de validité *</label>
                                    <input type="date" class="form-control @error('date') is-invalid @enderror"
                                           id="date" name="date" value="{{ old('date', date('Y-m-d', strtotime('+30 days'))) }}" required>
                                    @error('date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="montant" class="form-label">Montant *</label>
                                    <div class="input-group">
               <input type="number" readonly class="form-control @error('montant') is-invalid @enderror"
                 id="montant" name="montant" min="0" step="0.01" value="{{ old('montant') }}" required>
                                        <select class="form-select @error('devise') is-invalid @enderror" name="devise" style="max-width: 100px;">
                                            <option value="FCFA" {{ old('devise', 'FCFA') == 'FCFA' ? 'selected' : '' }}>FCFA</option>
                                            <option value="EUR" {{ old('devise') == 'EUR' ? 'selected' : '' }}>EUR</option>
                                            <option value="USD" {{ old('devise') == 'USD' ? 'selected' : '' }}>USD</option>
                                        </select>
                                        @error('montant')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        @error('devise')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="statut" class="form-label">Statut</label>
                                    <select class="form-select @error('statut') is-invalid @enderror" name="statut">
                                        <option value="En attente" {{ old('statut', 'En attente') == 'En attente' ? 'selected' : '' }}>En attente</option>
                                        <option value="Validé" {{ old('statut') == 'Validé' ? 'selected' : '' }}>Validé</option>
                                        <option value="Refusé" {{ old('statut') == 'Refusé' ? 'selected' : '' }}>Refusé</option>
                                        <option value="Expiré" {{ old('statut') == 'Expiré' ? 'selected' : '' }}>Expiré</option>
                                    </select>
                                    @error('statut')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                             </div>

                <!-- SECTION: Services / Produits (sélection et ajout au devis) -->
                <hr>
                <h6 class="fw-bold mb-2">Services / Produits à ajouter</h6>
                <div class="card mb-3">
                  <div class="card-body">
                    <div class="row g-2 align-items-end">
                      <div class="col-md-5">
                        <label class="form-label">Service / Produit</label>
                        <select id="devis-service-select" class="form-select">
                          <option value="">-- chargement... --</option>
                        </select>
                      </div>
                      <div class="col-md-2">
                        <label class="form-label">Quantité</label>
                        <input id="devis-service-qty" type="number" class="form-control" value="1" min="1">
                      </div>
                      <div class="col-md-3">
                        <label class="form-label">Prix</label>
                        <input id="devis-service-price" type="number" class="form-control" step="0.01" min="0">
                      </div>
                      <div class="col-md-2">
                        <button id="devis-add-service" type="button" class="btn btn-primary w-100">Ajouter</button>
                      </div>
                    </div>

                    <table class="table mt-3" id="devis-services-table">
                      <thead>
                        <tr><th>Nom</th><th>Qté</th><th>Prix</th><th></th></tr>
                      </thead>
                      <tbody></tbody>
                    </table>
                  </div>
                </div>

                        <!-- Actions -->
                        <div class="text-end">
                            <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Annuler</button>
                            <button type="submit" class="btn btn-dark">Enregistrer le devis</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
                             </div>

<!-- Script pour les actions rapides sur les factures Pro Forma -->
<script>
// Fonction pour changer rapidement le statut d'une facture
function changerStatutRapide(factureId, nouveauStatut) {
    if (confirm(`Êtes-vous sûr de vouloir marquer cette facture comme "${nouveauStatut}" ?`)) {
        // Créer un formulaire dynamique pour soumettre la requête
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/factures/${factureId}/changer-statut`;

        // Token CSRF
        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_token';
        csrfInput.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        form.appendChild(csrfInput);

        // Méthode PATCH
        const methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = 'PATCH';
        form.appendChild(methodInput);

        // Nouveau statut
        const statutInput = document.createElement('input');
        statutInput.type = 'hidden';
        statutInput.name = 'statut';
        statutInput.value = nouveauStatut;
        form.appendChild(statutInput);

        // Soumettre le formulaire
        document.body.appendChild(form);
        form.submit();
    }
}

// Fonction pour confirmer la suppression d'une facture Pro Forma
function confirmerSuppression(factureId, numeroFacture) {
    if (confirm(` ATTENTION  \n\nÊtes-vous sûr de vouloir supprimer définitivement la facture Pro Forma "${numeroFacture}" ?\n\nCette action est irréversible !`)) {
        // Créer un formulaire pour la suppression
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/factures/${factureId}`;

        // Token CSRF
        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_token';
        csrfInput.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        form.appendChild(csrfInput);

        // Méthode DELETE
        const methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = 'DELETE';
        form.appendChild(methodInput);

        // Soumettre le formulaire
        document.body.appendChild(form);
        form.submit();
    }
}

// Animation pour les boutons d'action rapide
document.addEventListener('DOMContentLoaded', function() {
    // Ajouter des tooltips améliorés
    const actionButtons = document.querySelectorAll('.btn-group-sm .btn');
    actionButtons.forEach(button => {
        button.addEventListener('mouseenter', function() {
            this.style.transform = 'scale(1.1)';
            this.style.transition = 'transform 0.2s ease';
        });

        button.addEventListener('mouseleave', function() {
            this.style.transform = 'scale(1)';
        });
    });

    // Mettre en évidence les factures "Prête"
    const factsElements = document.querySelectorAll('.badge');
    factsElements.forEach(badge => {
        if (badge.textContent.includes('Prête')) {
            badge.style.animation = 'pulse 2s infinite';
        }
    });
});
</script>

<!-- CSS pour l'animation pulse -->
<style>
@keyframes pulse {
    0% { opacity: 1; }
    50% { opacity: 0.7; }
    100% { opacity: 1; }
}

.btn-group-sm .btn {
    transition: all 0.2s ease;
}

.btn-group-sm .btn:hover {
    transform: scale(1.05);
    box-shadow: 0 2px 4px rgba(0,0,0,0.2);
}

.badge.bg-info {
    background-color: #17a2b8 !important;
    color: white;
}
</style>


<!-- Modal de création de service (réutilisable depuis l'onglet Services) -->
<div class="modal fade" id="createServiceModal" tabindex="-1" aria-labelledby="createServiceModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title fw-bold" id="createServiceModalLabel">
          <i class="bi bi-plus-circle me-2"></i>Créer un nouveau service
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="{{ route('services.store') }}" method="POST" id="createServiceFormInline">
          @csrf
          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="produit_service_inline" class="form-label">Produit / Services *</label>
              <input type="text" class="form-control" id="produit_service_inline" name="produit_service" required>
            </div>
            <div class="col-md-6 mb-3">
              <label for="quantite_inline" class="form-label">Quantité *</label>
              <input type="number" class="form-control" id="quantite_inline" name="quantite" min="1" value="1" required>
            </div>
            <div class="col-md-6 mb-3">
              <label for="prix_unitaire_inline" class="form-label">Prix unitaire *</label>
              <div class="input-group">
                <input type="number" class="form-control" id="prix_unitaire_inline" name="prix_unitaire" min="0" step="0.01" required>
                <span class="input-group-text">FCFA</span>
              </div>
            </div>
            <div class="col-md-6 mb-3">
              <label for="tva_inline" class="form-label">TVA(%) *</label>
              <select class="form-select" id="tva_inline" name="tva">
                <option value="0">0%</option>
                <option value="10">10%</option>
                <option value="18">18%</option>
              </select>
            </div>
            <div class="col-12 mb-3">
              <label for="description_inline" class="form-label">Description</label>
              <textarea class="form-control" id="description_inline" name="description" rows="3"></textarea>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
        <button type="button" id="createServiceSubmitInline" class="btn btn-success">Créer le service</button>
      </div>
    </div>
  </div>
</div>

<!-- Scripts pour charger les services et gérer l'ajout au devis -->
<script>
document.addEventListener('DOMContentLoaded', function () {
  const serviceSelect = document.getElementById('devis-service-select');
  const qty = document.getElementById('devis-service-qty');
  const price = document.getElementById('devis-service-price');
  const addBtn = document.getElementById('devis-add-service');
  const tbody = document.querySelector('#devis-services-table tbody');

  // Charger la liste via l'API
  fetch('/api/services')
    .then(r => r.json())
    .then(data => {
      serviceSelect.innerHTML = '<option value="">-- sélectionner --</option>';
      data.forEach(s => {
        const opt = document.createElement('option');
        opt.value = s.id;
        opt.dataset.prix = s.prix || 0;
        opt.text = `${s.nom} (${s.type || 'service'}) — ${Number(s.prix || 0).toFixed(2)}`;
        serviceSelect.appendChild(opt);
      });
    }).catch(() => {
      serviceSelect.innerHTML = '<option value="">Erreur de chargement</option>';
    });

  // --- Remplir le tableau "Produits & Services" (onglet Services)
  const servicesListBody = document.getElementById('servicesListBody');
  function loadServicesTable() {
    if (!servicesListBody) return;
    servicesListBody.innerHTML = '<tr><td colspan="5" class="text-center text-muted">Chargement...</td></tr>';
    fetch('/api/services')
      .then(r => r.json())
      .then(list => {
        if (!Array.isArray(list) || list.length === 0) {
          servicesListBody.innerHTML = '<tr><td colspan="5" class="text-center text-muted">Aucun service trouvé</td></tr>';
          return;
        }

        servicesListBody.innerHTML = '';
        list.forEach(s => {
          const id = s.id;
          const label = s.nom || s.produit_service || s.name || 'Service';
          const prix = (s.prix !== undefined) ? Number(s.prix).toFixed(2) : (s.prix_unitaire !== undefined ? Number(s.prix_unitaire).toFixed(2) : '-');
          const tva = (s.tva !== undefined) ? s.tva + '%' : '-';
          const quantite = (s.quantite !== undefined) ? s.quantite : '-';

          const tr = document.createElement('tr');
          tr.innerHTML = `
            <td>${label}</td>
            <td>${prix}</td>
            <td>${tva}</td>
            <td>${quantite}</td>
            <td>
              <div class="btn-group" role="group">
                <a href="/services/${id}/edit" class="btn btn-sm btn-warning me-1" title="Modifier"><i class="bi bi-pencil"></i></a>
                <button data-id="${id}" class="btn btn-sm btn-danger btn-delete-service" title="Supprimer"><i class="bi bi-trash"></i></button>
              </div>
            </td>
          `;

          servicesListBody.appendChild(tr);
        });

        // Attacher les handlers de suppression
        document.querySelectorAll('.btn-delete-service').forEach(btn => {
          btn.addEventListener('click', function () {
            const sid = this.dataset.id;
            if (!confirm('Confirmer la suppression du service ?')) return;

            fetch(`/services/${sid}`, {
              method: 'DELETE',
              headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'X-Requested-With': 'XMLHttpRequest'
              }
            }).then(resp => {
              if (resp.ok) {
                loadServicesTable();
              } else {
                resp.json().then(j => alert(j.message || 'Erreur lors de la suppression')).catch(() => alert('Erreur lors de la suppression'));
              }
            }).catch(() => alert('Erreur réseau lors de la suppression'));
          });
        });
      }).catch(() => {
        servicesListBody.innerHTML = '<tr><td colspan="5" class="text-center text-danger">Erreur de chargement</td></tr>';
      });
  }

  // charger au démarrage
  loadServicesTable();

  addBtn.addEventListener('click', function () {
    const option = serviceSelect.options[serviceSelect.selectedIndex];
    if (!option || !option.value) return alert('Sélectionnez un service/produit.');
    const id = option.value;
    const name = option.text;
    const q = parseFloat(qty.value) || 1;
    const p = parseFloat(price.value) || parseFloat(option.dataset.prix) || 0;

    const rowIdx = tbody.children.length;
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td>${name}
        <input type="hidden" name="services[${rowIdx}][service_id]" value="${id}">
      </td>
      <td>${q}<input type="hidden" name="services[${rowIdx}][quantite]" value="${q}"></td>
      <td>${p}<input type="hidden" name="services[${rowIdx}][prix]" value="${p}"></td>
      <td><button type="button" class="btn btn-sm btn-danger remove">Suppr</button></td>
    `;
    tbody.appendChild(tr);

  tr.querySelector('.remove').addEventListener('click', function () { tr.remove(); recalcMontant(); });

    // reset
    qty.value = 1; price.value = ''; serviceSelect.selectedIndex = 0;
    recalcMontant();
  });

  // Basculer affichage champs entreprise/navire selon type client
  function toggleClientTypeFields() {
    const entrepriseFields = document.getElementById('entreprise-fields');
    const navireFields = document.getElementById('navire-fields');
    const typeParticulier = document.getElementById('type_particulier');
    const typeEntreprise = document.getElementById('type_entreprise');
    const typeNavire = document.getElementById('type_navire');

    if (entrepriseFields) entrepriseFields.style.display = (typeEntreprise && typeEntreprise.checked) ? 'block' : 'none';
    if (navireFields) navireFields.style.display = (typeNavire && typeNavire.checked) ? 'block' : 'none';
  }

  document.getElementById('type_particulier')?.addEventListener('change', toggleClientTypeFields);
  document.getElementById('type_entreprise')?.addEventListener('change', toggleClientTypeFields);
  document.getElementById('type_navire')?.addEventListener('change', toggleClientTypeFields);
  // initial
  toggleClientTypeFields();

  // Quand on change la sélection, remplir le prix par défaut
  serviceSelect.addEventListener('change', function () {
    const option = this.options[this.selectedIndex];
    if (!option || !option.value) {
      price.value = '';
      return;
    }
    price.value = option.dataset.prix || '';
  });

  // recalcul montant total depuis les lignes du tableau devis-services
  function recalcMontant() {
    const rows = document.querySelectorAll('#devis-services-table tbody tr');
    let total = 0;
    rows.forEach((r) => {
      const qInput = r.querySelector('input[name$="[quantite]"]');
      const pInput = r.querySelector('input[name$="[prix]"]');
      const q = qInput ? parseFloat(qInput.value) : 0;
      const p = pInput ? parseFloat(pInput.value) : 0;
      if (!isNaN(q) && !isNaN(p)) total += q * p;
    });
    // Écrire dans le champ montant (2 décimales)
    const montantInput = document.getElementById('montant');
    if (montantInput) {
      montantInput.value = total.toFixed(2);
    }
  }

  // Création inline d'un service: soumettre via AJAX et l'ajouter au select
  const createBtn = document.getElementById('createServiceSubmitInline');
  createBtn.addEventListener('click', function () {
    const form = document.getElementById('createServiceFormInline');
    const formData = new FormData(form);

    // fallback : si quantite non fournie, forcer 1
    if (!formData.get('quantite')) formData.set('quantite', '1');
    // fallback prix_unitaire
    if (!formData.get('prix_unitaire')) formData.set('prix_unitaire', '0');

    fetch('{{ route('services.store') }}', {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
        'X-Requested-With': 'XMLHttpRequest',
        'Accept': 'application/json'
      },
      body: formData
    }).then(async (response) => {
      const contentType = response.headers.get('content-type') || '';
      let json = {};
      if (contentType.includes('application/json')) json = await response.json();

      if (!response.ok) {
        // gestion des erreurs (422 validation ou autres)
        if (response.status === 422 && json.errors) {
          const messages = Object.values(json.errors).flat().join('\n');
          alert('Validation: \n' + messages);
        } else if (json && json.message) {
          alert('Erreur: ' + json.message);
        } else {
          alert('Erreur serveur lors de la création du service.');
        }
        return;
      }

      if (json.success) {
        // recharger la liste via l'API pour assurer le bon mapping
        fetch('/api/services')
          .then(r => r.json())
          .then(data => {
            // reconstruire le select
            serviceSelect.innerHTML = '<option value="">-- sélectionner --</option>';
            data.forEach(s => {
              // essayer plusieurs clés possibles selon l'API
              const label = s.nom || s.produit_service || s.name || 'Service';
              const prix = s.prix || s.prix_unitaire || s.prix_unitaire || 0;
              const opt = document.createElement('option');
              opt.value = s.id;
              opt.dataset.prix = prix || 0;
              opt.text = `${label} (${s.type || 'service'}) — ${Number(prix || 0).toFixed(2)}`;
              serviceSelect.appendChild(opt);
            });
            const modal = bootstrap.Modal.getInstance(document.getElementById('createServiceModal'));
            modal.hide();
            form.reset();
          }).catch(() => {
            const modal = bootstrap.Modal.getInstance(document.getElementById('createServiceModal'));
            modal.hide();
            form.reset();
          });
      } else {
        alert(json.message || 'Erreur lors de la création');
      }
    }).catch(err => {
      console.error(err);
      alert('Erreur lors de la création du service (réseau).');
    });
  });
});
</script>

<!-- Script pour Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- Scripts pour les rapports -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Données des rapports depuis le serveur
    let rapportData = @json($rapportData ?? []);
  // Références des graphiques pour éviter les duplications
  const charts = { evolution: null, performance: null };

    // Initialiser les graphiques
    initCharts();

    // Event listeners pour les filtres
    document.getElementById('filtrerRapports').addEventListener('click', function() {
        const periode = document.getElementById('periodeSelect').value;
        const annee = document.getElementById('anneeSelect').value;
        const mois = document.getElementById('moisSelect').value;

        // Afficher un indicateur de chargement
        document.getElementById('filtrerRapports').disabled = true;
        document.getElementById('filtrerRapports').innerHTML = '<i class="bi bi-hourglass-split me-1"></i>Chargement...';

        // Recharger les données avec les nouveaux filtres
        fetch(`/rapports-vente/json?periode=${periode}&annee=${annee}&mois=${mois}`)
            .then(response => {
                if (!response.ok) {
                    return response.json().then(errorData => {
                        throw new Error(errorData.message || 'Erreur lors du chargement des rapports');
                    });
                }
                return response.json();
            })
            .then(data => {
                rapportData = data;
                updateRapports();
                document.getElementById('filtrerRapports').disabled = false;
                document.getElementById('filtrerRapports').innerHTML = '<i class="bi bi-funnel me-1"></i>Filtrer';
            })
            .catch(error => {
                console.error('Erreur lors du chargement des rapports:', error);
                alert('Erreur lors du chargement des rapports: ' + error.message);
                document.getElementById('filtrerRapports').disabled = false;
                document.getElementById('filtrerRapports').innerHTML = '<i class="bi bi-funnel me-1"></i>Filtrer';
            });
    });

    // Event listener pour l'export direct en Excel
    document.getElementById('exporterRapports').addEventListener('click', function() {
        const periode = document.getElementById('periodeSelect').value;
        const annee = document.getElementById('anneeSelect').value;
        const mois = document.getElementById('moisSelect').value;

        // Désactiver le bouton pendant l'export
        document.getElementById('exporterRapports').disabled = true;
        document.getElementById('exporterRapports').innerHTML = '<i class="bi bi-hourglass-split me-1"></i>Export...';

        // Préparer l'URL d'export
        const exportUrl = `/rapports-vente/json?periode=${periode}&annee=${annee}&mois=${mois}&export=1&format=excel`;

        // Créer un élément temporaire pour le téléchargement
        const link = document.createElement('a');
        link.href = exportUrl;
        link.target = '_blank';
        document.body.appendChild(link);

        // Déclencher le téléchargement
        link.click();

        // Nettoyer
        document.body.removeChild(link);

        // Réactiver le bouton après un court délai
        setTimeout(function() {
            document.getElementById('exporterRapports').disabled = false;
            document.getElementById('exporterRapports').innerHTML = '<i class="bi bi-file-excel me-1"></i>Exporter Excel';
        }, 3000);
    });

  // Fonction pour initialiser/rafraîchir les graphiques
    function initCharts() {
        if (!rapportData || !rapportData.evolutionVentes) return;

        // Graphique d'évolution des ventes
        const ctxEvolution = document.getElementById('evolutionVentesChart');
        if (ctxEvolution) {
      // Détruire l'ancien graphique si existant
      if (charts.evolution) {
        try { charts.evolution.destroy(); } catch (e) { /* ignore */ }
      }
      charts.evolution = new Chart(ctxEvolution, {
                type: 'line',
                data: {
                    labels: rapportData.evolutionVentes.map(item => item.nom_mois),
                    datasets: [{
                        label: 'Chiffre d\'affaires (FCFA)',
                        data: rapportData.evolutionVentes.map(item => item.montant),
                        borderColor: 'rgb(75, 192, 192)',
                        backgroundColor: 'rgba(75, 192, 192, 0.2)',
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return new Intl.NumberFormat('fr-FR').format(value) + ' FCFA';
                                }
                            }
                        }
                    },
                    plugins: {
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return 'CA: ' + new Intl.NumberFormat('fr-FR').format(context.parsed.y) + ' FCFA';
                                }
                            }
                        }
                    }
                }
            });
      // Mettre à jour le titre dynamique
      const titleEl = document.getElementById('evolutionTitle');
      if (titleEl) {
        const periode = (document.getElementById('periodeSelect')?.value) || rapportData.periode || 'annee';
        const annee = (document.getElementById('anneeSelect')?.value) || rapportData.annee || new Date().getFullYear();
        const mois = (document.getElementById('moisSelect')?.value) || rapportData.mois || '';
        const moisNoms = { '1':'Janvier','2':'Février','3':'Mars','4':'Avril','5':'Mai','6':'Juin','7':'Juillet','8':'Août','9':'Septembre','10':'Octobre','11':'Novembre','12':'Décembre','01':'Janvier','02':'Février','03':'Mars','04':'Avril','05':'Mai','06':'Juin','07':'Juillet','08':'Août','09':'Septembre' };
        const libelle = periode === 'mois' && mois ? `${moisNoms[mois] ?? mois} ${annee}` : `${annee}`;
        titleEl.textContent = `Évolution des Ventes ${libelle}`;
      }
        }

        // Graphique de performance des devis
        const ctxPerformance = document.getElementById('performanceDevisChart');
        if (ctxPerformance && rapportData.performanceDevis) {
      // Détruire l'ancien graphique si existant
      if (charts.performance) {
        try { charts.performance.destroy(); } catch (e) { /* ignore */ }
      }
      charts.performance = new Chart(ctxPerformance, {
                type: 'doughnut',
                data: {
                    labels: rapportData.performanceDevis.map(item => item.statut),
                    datasets: [{
                        data: rapportData.performanceDevis.map(item => item.nombre),
                        backgroundColor: [
                            '#28a745', // Validé - vert
                            '#ffc107', // En attente - jaune
                            '#dc3545', // Refusé - rouge
                            '#6c757d'  // Autres - gris
                        ]
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const item = rapportData.performanceDevis[context.dataIndex];
                                    return item.statut + ': ' + item.nombre + ' (' + item.pourcentage + '%)';
                                }
                            }
                        }
                    }
                }
            });
        }
    }

    // Fonction pour mettre à jour les rapports
    function updateRapports() {
    // Mettre à jour les statistiques (vérifier l'existence des éléments DOM)
    if (rapportData.stats) {
      const totalDevisEl = document.getElementById('totalDevis');
      if (totalDevisEl) totalDevisEl.textContent = rapportData.stats.totalDevis || 0;

      const devisValidesEl = document.getElementById('devisValides');
      if (devisValidesEl) devisValidesEl.textContent = rapportData.stats.devisValides || 0;

      const chiffreAffairesEl = document.getElementById('chiffreAffaires');
      if (chiffreAffairesEl) {
        chiffreAffairesEl.textContent = new Intl.NumberFormat('fr-FR').format(rapportData.stats.chiffreAffaires || 0) + ' FCFA';
      }

      const tauxConversionEl = document.getElementById('tauxConversion');
      if (tauxConversionEl) {
        tauxConversionEl.textContent = (rapportData.stats.tauxConversion || 0) + '%';
      }

      // Nouveaux KPI
      const devisMontantTotalEl = document.getElementById('devisMontantTotal');
      if (devisMontantTotalEl && typeof rapportData.stats.devisMontantTotal !== 'undefined') {
        devisMontantTotalEl.textContent = new Intl.NumberFormat('fr-FR').format(rapportData.stats.devisMontantTotal) + ' FCFA';
      }
      const totalAvoirsEl = document.getElementById('totalAvoirs');
      if (totalAvoirsEl && typeof rapportData.stats.totalAvoirs !== 'undefined') {
        totalAvoirsEl.textContent = rapportData.stats.totalAvoirs;
      }
      const totalAvoirsMontantEl = document.getElementById('totalAvoirsMontant');
      if (totalAvoirsMontantEl && typeof rapportData.stats.totalAvoirsMontant !== 'undefined') {
        totalAvoirsMontantEl.textContent = new Intl.NumberFormat('fr-FR').format(rapportData.stats.totalAvoirsMontant) + ' FCFA';
      }
      const servicesCatalogueEl = document.getElementById('servicesCatalogue');
      if (servicesCatalogueEl && typeof rapportData.stats.servicesCatalogue !== 'undefined') {
        servicesCatalogueEl.textContent = rapportData.stats.servicesCatalogue;
      }
      const servicesVendusEl = document.getElementById('servicesVendus');
      if (servicesVendusEl && typeof rapportData.stats.servicesVendus !== 'undefined') {
        servicesVendusEl.textContent = rapportData.stats.servicesVendus;
      }
    }

        // Mettre à jour le tableau des top clients
        const topClientsTable = document.getElementById('topClientsTable');
        if (topClientsTable && rapportData.topClients) {
            topClientsTable.innerHTML = '';
            rapportData.topClients.forEach(client => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${client.client}</td>
                    <td>${client.nombre_devis}</td>
                    <td>${new Intl.NumberFormat('fr-FR').format(client.total)} FCFA</td>
                `;
                topClientsTable.appendChild(row);
            });
        }

        // Mettre à jour le tableau de répartition par service
        const repartitionTable = document.getElementById('repartitionServicesTable');
        if (repartitionTable && rapportData.repartitionServices) {
            repartitionTable.innerHTML = '';
            rapportData.repartitionServices.forEach(service => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${service.nom}</td>
                    <td>${service.nombre}</td>
                    <td>${new Intl.NumberFormat('fr-FR').format(service.total)} FCFA</td>
                `;
                repartitionTable.appendChild(row);
            });
        }

  // Réinitialiser les graphiques
        initCharts();
    }

    // Gestion de l'affichage/masquage du filtre mois selon la période
    document.getElementById('periodeSelect').addEventListener('change', function() {
        const moisSelect = document.getElementById('moisSelect').parentElement;
        if (this.value === 'mois') {
            moisSelect.style.display = 'block';
        } else {
            moisSelect.style.display = 'none';
        }
    });

    // Initialisation de l'affichage du filtre mois
    const periodeInitiale = document.getElementById('periodeSelect').value;
    const moisSelectDiv = document.getElementById('moisSelect').parentElement;
    if (periodeInitiale !== 'mois') {
        moisSelectDiv.style.display = 'none';
    }
});
</script>

</body>
</html>
