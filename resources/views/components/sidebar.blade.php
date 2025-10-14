 <!-- Sidebar -->
  <style>
     .logo {
            font-size: 2rem;
            font-weight: bold;
            color: #20c997;
        }

  </style>
<div class="sidebar position-fixed top-0 start-0 h-100 bg-white border-end" style="width: 250px; z-index: 1000;">
    <div class="p-3">
        <div class="logo ">
         <img src="{{ asset('images/logoMarineAgence-removebg-preview.png') }}" alt="Marine Intelligence & Trade" class="me-2" style="height: 50px; width: auto;">

       </div>
        <!-- <h4 class="mb-1">Marine Agency</h4> -->
        <!-- <small class="text-muted">Admin</small> -->
    </div>
    <hr class="mx-3">

    <nav class="nav flex-column">
        <a href="{{ route('dashboard') }}" class="nav-link text-dark {{ request()->routeIs('dashboard') ? 'active bg-light border-start  custom-border-color  border-3' : '' }}">
            <i class="bi bi-grid-3x3-gap me-2"></i> Tableau de bord
        </a>
        <a href="{{ route('stocks.index') }}"
           class="nav-link text-dark {{ request()->routeIs('stocks.*') || request()->routeIs('bons-de-sortie.*') || request()->routeIs('gestion-stock') ? 'active bg-light border-start custom-border-color border-3' : '' }}">
            <i class="bi bi-box me-2"></i> Gestion Stock
        </a>
        <a href="{{ route('ship-chandler.index') }}" class="nav-link text-dark {{ request()->routeIs('ship-chandler.*') ? 'active bg-light border-start custom-border-color  border-3' : '' }}">
            <i class="bi bi-basket me-2"></i> Ship Chandler
        </a>
        <a href="{{ route('vent-module') }}" class="nav-link text-dark {{ request()->routeIs('vent-module') ? 'active bg-light border-start custom-border-color  border-3' : '' }}">
            <i class="bi bi-cart me-2"></i> Vente
        </a>
        <a href="{{ route('fournisseurs') }}" class="nav-link text-dark {{ request()->routeIs('billetterie') ? 'active bg-light border-start custom-border-color  border-3' : '' }}">
            <i class="bi bi-ticket-perforated me-2"></i> Fournisseurs
        </a>
        <a href="{{ route('achats.index') }}" class="nav-link text-dark {{ request()->routeIs('achats.*') ? 'active bg-light border-start custom-border-color  border-3' : '' }}">
            <i class="bi bi-receipt me-2"></i> Achats
        </a>



        <!-- Notes de frais avec badge notifications -->
        <a href="{{ route('notes-frais.index') }}" class="nav-link text-dark {{ request()->routeIs('notes-frais.*') ? 'active bg-light border-start custom-border-color border-3' : '' }}">
            <div class="d-flex justify-content-between align-items-center">
                <span>
                    <i class="bi bi-receipt-cutoff me-2"></i> Notes de frais
                </span>
                @if(isset($notificationsNonLues) && $notificationsNonLues > 0)
                    <span class="badge bg-danger">{{ $notificationsNonLues }}</span>
                @endif
            </div>
        </a>

        <li class="nav-item">
            <a class="nav-link d-flex justify-content-between align-items-center text-dark
        {{ request()->routeIs('admnistrateur.*') || request()->routeIs('courriers-entrants.*') || request()->routeIs('courriers-normaux.*') ? 'active bg-light border-start custom-border-color border-3' : '' }}"
               data-bs-toggle="collapse" href="#adminMenu" role="button"
               aria-expanded="{{ request()->routeIs('admnistrateur.*') || request()->routeIs('courriers-entrants.*') || request()->routeIs('courriers-normaux.*') ? 'true' : 'false' }}"
               aria-controls="adminMenu">
                <span>
                    <i class="bi bi-shield-check me-2"></i> Administration
                </span>
                <i class="bi bi-chevron-down small"></i>
            </a>

            <div class="collapse {{ request()->routeIs('admnistrateur.*') || request()->routeIs('courriers-entrants.*') || request()->routeIs('courriers-normaux.*') ? 'show' : '' }}" id="adminMenu">
                <ul class="nav flex-column ms-4">
                    <li class="nav-item">
                        <a href="{{ route('administrateur.index') }}"
                           class="nav-link text-dark {{ request()->routeIs('administrateur.index') ? 'active' : '' }}">
                            <i class="bi bi-speedometer2 me-2"></i> Tableau de bord
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('courriers-entrants.index') }}"
                           class="nav-link text-dark {{ request()->routeIs('courriers-entrants.*') ? 'active' : '' }}">
                            <i class="bi bi-envelope-open me-2"></i> Courriers entrants
                            @if(isset($courriersNonTraites) && $courriersNonTraites > 0)
                                <span class="badge bg-warning ms-auto">{{ $courriersNonTraites }}</span>
                            @endif
                        </a>
                    </li>
                    <li class="nav-item">
                   <a href="{{ route('courriers-sortants.index') }}"
                   class="nav-link text-dark {{ request()->routeIs('courriers-sortants.*') ? 'active' : '' }}">
                    <i class="bi bi-envelope-paper me-2"></i> Courriers sortants
                  </a>
                 </li>
                 <li class="nav-item">
               <a href="{{ route('courriers-normaux.index') }}"
                 class="nav-link text-dark {{ request()->routeIs('courriers-normaux.*') ? 'active' : '' }}">
                 <i class="bi bi-envelope-heart me-2"></i> Courriers normaux
                          @if(isset($courriersNormauxCount) && $courriersNormauxCount > 0)
                   <span class="badge bg-info ms-auto">{{ $courriersNormauxCount }}</span>
                 @endif
               </a>
              </li>
                     <li class="nav-item">
                        <a href="{{ route('documents-officiels.index') }}"
                           class="nav-link text-dark {{ request()->routeIs('documents-officiels.*') ? 'active text-primary fw-semibold' : '' }}">
                            <i class="bi bi-file-earmark-text me-2"></i> Documents Officiels
                        </a>
                    </li>

                    <!-- Sous-menu pour Documents Officiels -->
                    @if(request()->routeIs('documents-officiels.*'))
                        <li class="nav-item ms-3">
                            <a href="{{ route('documents-officiels.create', ['type' => 'attestation']) }}"
                               class="nav-link text-dark py-1 {{ request()->get('type') === 'attestation' && request()->routeIs('documents-officiels.create') ? 'text-success fw-semibold' : '' }}">
                                <i class="bi bi-file-plus me-2"></i> Nouvelle attestation
                            </a>
                        </li>
                        <li class="nav-item ms-3">
                            <a href="{{ route('documents-officiels.create', ['type' => 'certificat']) }}"
                               class="nav-link text-dark py-1 {{ request()->get('type') === 'certificat' && request()->routeIs('documents-officiels.create') ? 'text-warning fw-semibold' : '' }}">
                                <i class="bi bi-award me-2"></i> Nouveau certificat
                            </a>
                        </li>
                    @endif
                </ul>
            </div>
        </li>


        <a href="{{ route('check.index') }}" class="nav-link text-dark {{ request()->routeIs('chequier.*') ? 'active bg-light border-start custom-border-color  border-3' : '' }}">
            <i class="bi bi-receipt me-2"></i> Chequier
        </a>

        <li class="nav-item">
            <a class="nav-link d-flex justify-content-between align-items-center text-dark
        {{ request()->routeIs('rh-paie.*') ? 'active bg-light border-start custom-border-color border-3' : '' }}"
               data-bs-toggle="collapse" href="#rhPaieMenu" role="button" aria-expanded="{{ request()->routeIs('rh-paie.*') ? 'true' : 'false' }}" aria-controls="rhPaieMenu">

        <span>
            <i class="bi bi-briefcase me-2"></i> RH-Paie
        </span>
                <i class="bi bi-chevron-down small"></i>
            </a>

            <div class="collapse {{ request()->routeIs('rh-paie.*') ? 'show' : '' }}" id="rhPaieMenu">
                <ul class="nav flex-column ms-4">
                    <li class="nav-item">
                        <a href="{{ route('employees.index') }}"
                           class="nav-link text-dark {{ request()->routeIs('employees.*') ? 'active' : '' }}">
                            <i class="bi bi-people me-2"></i> Employés
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('contrat.index') }}"
                           class="nav-link text-dark {{ request()->routeIs('contracts.*') ? 'active' : '' }}">
                            <i class="bi bi-file-text me-2"></i> Contrats
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('type.contrat.index') }}"
                           class="nav-link text-dark {{ request()->routeIs('type.contrat.*') ? 'active' : '' }}">
                            <i class="bi bi-card-list me-2"></i> Types de contrat
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('advances.admin.index') }}"
                           class="nav-link text-dark {{ request()->routeIs('advances.admin.*') ? 'active' : '' }}">
                            <i class="bi bi-card-list me-2"></i> Demande sur salaire
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('leave.admin.index') }}"
                           class="nav-link text-dark {{ request()->routeIs('leave.admin.*') ? 'active' : '' }}">
                            <i class="bi bi-card-list me-2"></i> Demande de congé
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('role.index') }}"
                           class="nav-link text-dark {{ request()->routeIs('leave.admin.*') ? 'active' : '' }}">
                            <i class="bi bi-card-list me-2"></i> Rôles
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('permission.index') }}"
                           class="nav-link text-dark {{ request()->routeIs('leave.admin.*') ? 'active' : '' }}">
                            <i class="bi bi-card-list me-2"></i> Permission
                        </a>
                    </li>
                </ul>
            </div>
        </li>
        <li class="nav-item">
            <a class="nav-link d-flex justify-content-between align-items-center text-dark
        {{ request()->routeIs('rh-paie.*') ? 'active bg-light border-start custom-border-color border-3' : '' }}"
               data-bs-toggle="collapse" href="#monCompte" role="button" aria-expanded="{{ request()->routeIs('rh-paie.*') ? 'true' : 'false' }}" aria-controls="rhPaieMenu">

        <span>
            <i class="bi bi-briefcase me-2"></i> Mes demandes
        </span>
                <i class="bi bi-chevron-down small"></i>
            </a>

            <div class="collapse {{ request()->routeIs('demande.*') ? 'show' : '' }}" id="monCompte">
                <ul class="nav flex-column ms-4">
                    <li class="nav-item">
                        <a href="{{ route('leave.index') }}"
                           class="nav-link text-dark {{ request()->routeIs('employees.*') ? 'active' : '' }}">
                            <i class="bi bi-people me-2"></i> Congés
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('advance.index') }}"
                           class="nav-link text-dark {{ request()->routeIs('demande.*') ? 'active' : '' }}">
                            <i class="bi bi-file-text me-2"></i> Avances sur salaires
                        </a>
                    </li>
                </ul>
            </div>
        </li>
        <a href="#" class="nav-link text-dark {{ request()->routeIs('notes-frais') ? 'active bg-light border-start custom-border-color  border-3' : '' }}">
            <i class="bi bi-receipt-cutoff me-2"></i> Notes de frais

        </a>

        <a href="{{ route('agenda.index') }}" class="nav-link text-dark {{ request()->routeIs('agenda.*') ? 'active bg-light border-start custom-border-color border-3' : '' }}">
            <div class="d-flex justify-content-between align-items-center">
                <span>
                    <i class="bi bi-calendar3 me-2"></i> Agenda
                </span>
                @if(isset($tachesEnAttente) && $tachesEnAttente > 0)
                    <span class="badge bg-primary">{{ $tachesEnAttente }}</span>
                @endif
            </div>
        </a>

        {{-- Lien Gestion Produits retiré (placeholder sans implémentation) --}}
        <a href="{{ route('gestion-navires') }}" class="nav-link text-dark {{ request()->routeIs('gestion-navires') || request()->routeIs('navires.*') ? 'active bg-light border-start custom-border-color  border-3' : '' }}">
            <i class="bi bi-tsunami me-2"></i> Gestion des Navires
        </a>
        <a href="#" class="nav-link text-dark {{ request()->routeIs('parametres') ? 'active bg-light border-start custom-border-color  border-3' : '' }}">
            <i class="bi bi-gear me-2"></i> Paramètres
        </a>
        <a href="{{ route('factures.index') }}" class="nav-link text-dark {{ request()->routeIs('factures.*') ? 'active bg-light border-start custom-border-color  border-3' : '' }}">
            <i class="bi bi-file-earmark-text me-2"></i> Facturation
        </a>

        <a href="{{ route('transferts.index') }}" class="nav-link text-dark {{ request()->routeIs('transferts.*') ? 'active bg-light border-start custom-border-color  border-3' : '' }}">
            <i class="bi bi-arrow-left-right me-2"></i> Transferts
        </a>

        <a href="{{ route('pointages.index') }}" class="nav-link text-dark {{ request()->routeIs('pointages.*') ? 'active bg-light border-start custom-border-color  border-3' : '' }}">
            <i class="bi bi-clock-history me-2"></i> Pointages
        </a>


        <!-- Rapports -->
        <div class="nav-item">
            <a href="{{ route('rapports.activites') }}" class="nav-link text-dark {{ request()->routeIs('rapports.*') ? 'active bg-light border-start custom-border-color border-3' : '' }}">
                <i class="bi bi-activity me-2"></i> Rapports d'activités
            </a>
        </div>

        <!-- Comptabilité avec sous-menu -->
        <div class="nav-item">
            <a href="#comptabiliteCollapse" class="nav-link text-dark d-flex justify-content-between align-items-center {{ request()->routeIs('comptabilite.*') ? 'active bg-light border-start custom-border-color border-3' : '' }}" data-bs-toggle="collapse" aria-expanded="{{ request()->routeIs('comptabilite.*') ? 'true' : 'false' }}">
                <span>
                    <i class="bi bi-calculator me-2"></i> Comptabilité
                </span>
                <i class="bi bi-chevron-{{ request()->routeIs('comptabilite.*') ? 'down' : 'right' }}"></i>
            </a>
            <div class="collapse {{ request()->routeIs('comptabilite.*') ? 'show' : '' }}" id="comptabiliteCollapse">
                <div class="nav flex-column ms-3 mt-1">
                    <a href="{{ route('comptabilite.index') }}" class="nav-link text-dark py-1 {{ request()->routeIs('comptabilite.index') ? 'text-primary fw-semibold' : '' }}">
                        <i class="bi bi-journal-text me-2"></i>Tableau de bord
                    </a>
                    <a href="{{ route('comptes-comptables.index') }}" class="nav-link text-dark py-1 {{ request()->routeIs('comptes-comptables.*') ? 'text-primary fw-semibold' : '' }}">
                        <i class="bi bi-list-ol me-2"></i>Comptes Comptables
                    </a>
                    <a href="{{ route('comptabilite.grand-livre') }}" class="nav-link text-dark py-1 {{ request()->routeIs('comptabilite.grand-livre') ? 'text-primary fw-semibold' : '' }}">
                        <i class="bi bi-book me-2"></i>Grand livre
                    </a>
                    <a href="{{ route('comptabilite.balance') }}" class="nav-link text-dark py-1 {{ request()->routeIs('comptabilite.balance') ? 'text-primary fw-semibold' : '' }}">
                        <i class="bi bi-scale me-2"></i>Balance
                    </a>
                    <a href="{{ route('comptabilite.journal-general') }}" class="nav-link text-dark py-1 {{ request()->routeIs('comptabilite.journal-general') ? 'text-primary fw-semibold' : '' }}">
                        <i class="bi bi-journal me-2"></i>Journal général
                    </a>
                    <a href="{{ route('comptabilite.bilan') }}" class="nav-link text-dark py-1 {{ request()->routeIs('comptabilite.bilan') ? 'text-primary fw-semibold' : '' }}">
                        <i class="bi bi-pie-chart me-2"></i>Bilan
                    </a>
                    <a href="{{ route('comptabilite.compte-resultat') }}" class="nav-link text-dark py-1 {{ request()->routeIs('comptabilite.compte-resultat') ? 'text-primary fw-semibold' : '' }}">
                        <i class="bi bi-graph-up me-2"></i>Compte de résultat
                    </a>
                </div>
            </div>
        </div>
            <a href="{{ route('facture_avoirs.index') }}" class="nav-link text-dark {{ request()->routeIs('facture_avoirs.*') ? 'active bg-light border-start custom-border-color  border-3' : '' }}">
                <i class="bi bi-cash-coin me-2"></i> Factures Avoir
            </a>
            <a href="{{ route('pourboires.index') }}" class="nav-link text-dark {{ request()->routeIs('pourboires.*') ? 'active bg-light border-start custom-border-color  border-3' : '' }}">
                <i class="bi bi-cash-stack me-2"></i> Pourboires
            </a>
            <a href="{{ route('advance.index') }}" class="nav-link text-dark {{ request()->routeIs('advance.*') ? 'active bg-light border-start custom-border-color  border-3' : '' }}">
                <i class="bi bi-cash-stack me-2"></i> Demande sur salaire
            </a>
            <a href="{{ route('leave.index') }}" class="nav-link text-dark {{ request()->routeIs('leave.*') ? 'active bg-light border-start custom-border-color  border-3' : '' }}">
                <i class="bi bi-cash-stack me-2"></i> Demande de congés
            </a>
        <a href="{{ route('account.index') }}" class="nav-link text-dark {{ request()->routeIs('account.*') ? 'active bg-light border-start custom-border-color  border-3' : '' }}">
            <i class="bi bi-cash-stack me-2"></i> Mon Compte
        </a>

    </nav>
    <hr class="mx-3">
    <!-- Déconnexion -->
    <form method="POST" action="{{ route('logout') }}" class="px-3">
        @csrf
        <button type="submit" class="btn btn-link text-dark text-decoration-none w-100 text-start p-0">
            <i class="bi bi-box-arrow-right me-2"></i> Déconnexion
        </button>
    </form>
</div>
