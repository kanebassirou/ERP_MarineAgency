 <!-- Sidebar -->
<div class="sidebar position-fixed top-0 start-0 h-100 bg-white border-end" style="width: 250px; z-index: 1000;">
    <div class="p-3">
        <h4 class="mb-1">Marine Agency</h4>
        <small class="text-muted">Admin</small>
    </div>
    <hr class="mx-3">

    <nav class="nav flex-column">
        <a href="{{ route('dashboard') }}" class="nav-link text-dark {{ request()->routeIs('dashboard') ? 'active bg-light border-start  custom-border-color  border-3' : '' }}">
            <i class="bi bi-grid-3x3-gap me-2"></i> Tableau de bord
        </a>
        <a href="{{ route('gestion-stock') }}" class="nav-link text-dark {{ request()->routeIs('gestion-stock') ? 'active bg-light border-start custom-border-color  border-3' : '' }}">
            <i class="bi bi-box me-2"></i> Gestion Stock
        </a>
        <a href="{{ route('vent-module') }}" class="nav-link text-dark {{ request()->routeIs('vent-module') ? 'active bg-light border-start custom-border-color  border-3' : '' }}">
            <i class="bi bi-cart me-2"></i> Module Vente
        </a>
        <a href="{{ route('fournisseurs') }}" class="nav-link text-dark {{ request()->routeIs('billetterie') ? 'active bg-light border-start custom-border-color  border-3' : '' }}">
            <i class="bi bi-ticket-perforated me-2"></i> Fournisseurs
        </a>
        <a href="{{ route('achats.index') }}" class="nav-link text-dark {{ request()->routeIs('achats.*') ? 'active bg-light border-start custom-border-color  border-3' : '' }}">
            <i class="bi bi-receipt me-2"></i> Achats
        </a>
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
        <a href="#" class="nav-link text-dark {{ request()->routeIs('gestion-produits') ? 'active bg-light border-start custom-border-color  border-3' : '' }}">
            <i class="bi bi-boxes me-2"></i> Gestion Produits
        </a>
        <a href="{{ route('gestion-navires') }}" class="nav-link text-dark {{ request()->routeIs('gestion-navires') || request()->routeIs('navires.*') ? 'active bg-light border-start custom-border-color  border-3' : '' }}">
            <i class="bi bi-ship me-2"></i> Gestion des Navires
        </a>
        <a href="#" class="nav-link text-dark {{ request()->routeIs('parametres') ? 'active bg-light border-start custom-border-color  border-3' : '' }}">
            <i class="bi bi-gear me-2"></i> Paramètres
        </a>
        <a href="{{ route('factures.index') }}" class="nav-link text-dark {{ request()->routeIs('factures.*') ? 'active bg-light border-start custom-border-color  border-3' : '' }}">
            <i class="bi bi-file-earmark-text me-2"></i> Facturation
        </a>
        <a href="{{ route('facture_avoirs.index') }}" class="nav-link text-dark {{ request()->routeIs('facture_avoirs.*') ? 'active bg-light border-start custom-border-color  border-3' : '' }}">
            <i class="bi bi-cash-coin me-2"></i> Factures Avoir
        </a>
        <a href="{{ route('pourboires.index') }}" class="nav-link text-dark {{ request()->routeIs('pourboires.*') ? 'active bg-light border-start custom-border-color  border-3' : '' }}">
            <i class="bi bi-cash-stack me-2"></i> Pourboires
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
