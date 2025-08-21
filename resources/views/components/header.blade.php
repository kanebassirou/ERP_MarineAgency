<!-- Fixed Top Header -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm position-fixed top-0 start-0 end-0" style="margin-left: 250px; z-index: 999;">
    <div class="container-fluid">
        <!-- Mobile Toggle Button -->
        <button class="btn btn-link d-md-none me-3" onclick="toggleSidebar()" type="button">
            <i class="bi bi-list fs-4"></i>
        </button>
        
        <div>
            <h5 class="mb-1">Système de Gestion d'Entreprise</h5>
            <small class="text-muted">{{ now()->format('l d F Y') }}</small>
        </div>
        <div class="d-flex align-items-center">
            <div class="position-relative me-3">
                <i class="bi bi-bell fs-5"></i>
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">3</span>
            </div>
            <div class="btn btn-outline-secondary">
                <i class="bi bi-person-circle me-1"></i> 
                {{ Auth::user()->prenom ?? Auth::user()->name }}
            </div>
        </div>
    </div>
</nav>
