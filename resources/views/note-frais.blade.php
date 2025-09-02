<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Module de Vente - MarineAgencie</title>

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
          <h1 class="fw-bold">Note de Frais </h1>
          <p class="text-muted">Gestion des ventes, devis et facturation</p>
        </div>
        <div>
                  
          <button id="btnCaisse" class="btn btn-dark">Caisse ouverte</button>
        </div>
      </div>

      <!-- Onglets -->
      <ul class="nav nav-tabs mt-4 mb-3">
        <li class="nav-item">
                    <a class="nav-link active" data-bs-toggle="tab" href="#devis">Note de Frais</a>
        </li>
       
        <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#employer">Employer</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" data-bs-toggle="tab" href="#rapports">Depense</a>
        </li>
      </ul>

      <!-- Contenus des onglets -->
      <div class="tab-content">

        <!-- Devis -->
        <div class="tab-pane fade show active" id="devis">
          <div class="card shadow-sm">
            

     
          </div>
        </div>

        <!-- Facturation -->
                <!-- <div class="tab-pane fade" id="facturation">
                    <div class="alert alert-info">Ici s'afficheront les facturations.</div>
                </div> -->

        <!-- Factures Pro Forma -->
        <div class="tab-pane fade" id="factures-pro-forma">
          <div class="card shadow-sm">
           
          </div>
        </div>

        <!-- Créanciers -->
        <div class="tab-pane fade" id="employer">
          <div class="alert alert-info">Ici s'afficheront les Employer.</div>
        </div>

        <!-- Rapports -->
        <div class="tab-pane fade" id="rapports">
                    <div class="alert alert-info">Depense.</div>
        </div>
      </div>
        </div>
    </div>

    
    <div class="modal fade" id="nouveauDevisModal" tabindex="-1" aria-labelledby="nouveauDevisModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                
            </div>
        </div>
                             </div>

<!-- Script pour les actions rapides sur les factures Pro Forma -->
<script>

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





</body>
</html>
