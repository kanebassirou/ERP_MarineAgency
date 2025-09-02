<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Notifications - MarineAgencie</title>

    <!-- Bootstrap CSS et JS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <style>
        .notification-item {
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }
        .notification-item:hover {
            background-color: #f8f9fa;
            border-left-color: #667eea;
        }
        .notification-item.unread {
            background-color: #e3f2fd;
            border-left-color: #2196f3;
        }
        .notification-badge {
            position: absolute;
            top: 5px;
            right: 5px;
            width: 8px;
            height: 8px;
            background: #ff4757;
            border-radius: 50%;
        }
        .card-hover {
            transition: all 0.3s ease;
            border: none;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }
        .card-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
    </style>
</head>
<body class="bg-light">

    <!-- Sidebar -->
    <x-sidebar />

    <!-- Main Content -->
    <div class="main-content" style="margin-left: 250px;">
        <!-- Fixed Top Header -->
        <x-header />

        <!-- Scrollable Content Area -->
        <div class="content-area p-4" style="margin-top: 100px; min-height: calc(100vh - 100px);">

            <!-- En-tête -->
            <div class="row mb-4">
                <div class="col-md-8">
                    <h1 class="h3 mb-0 text-gray-800">
                        <i class="bi bi-bell me-2 text-primary"></i>
                        Notifications
                    </h1>
                    <p class="text-muted">Gérez vos notifications de notes de frais</p>
                </div>
                <div class="col-md-4 text-end">
                    @if($notificationsNonLues > 0)
                        <form action="{{ route('notifications.toutes-lues') }}" method="POST" class="d-inline me-2">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-check-all me-1"></i>Tout marquer comme lu
                            </button>
                        </form>
                    @endif
                    
                    <form action="{{ route('notifications.supprimer-lues') }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger" 
                                onclick="return confirm('Supprimer toutes les notifications lues ?')">
                            <i class="bi bi-trash me-1"></i>Supprimer lues
                        </button>
                    </form>
                </div>
            </div>

            <!-- Messages de succès/erreur -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Statistiques -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card card-hover text-center">
                        <div class="card-body">
                            <i class="bi bi-bell fs-1 text-primary mb-2"></i>
                            <h4>{{ $notifications->total() }}</h4>
                            <p class="text-muted mb-0">Total</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card card-hover text-center">
                        <div class="card-body">
                            <i class="bi bi-bell-fill fs-1 text-warning mb-2"></i>
                            <h4>{{ $notificationsNonLues }}</h4>
                            <p class="text-muted mb-0">Non lues</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card card-hover text-center">
                        <div class="card-body">
                            <i class="bi bi-check-circle fs-1 text-success mb-2"></i>
                            <h4>{{ $notifications->total() - $notificationsNonLues }}</h4>
                            <p class="text-muted mb-0">Lues</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card card-hover text-center">
                        <div class="card-body">
                            <i class="bi bi-clock fs-1 text-info mb-2"></i>
                            <h4>{{ $notifications->where('created_at', '>=', now()->subDay())->count() }}</h4>
                            <p class="text-muted mb-0">Aujourd'hui</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Liste des notifications -->
            <div class="card card-hover">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="bi bi-list-ul me-2"></i>
                        Liste des Notifications
                    </h5>
                </div>
                <div class="card-body p-0">
                    @if($notifications->count() > 0)
                        @foreach($notifications as $notification)
                            <div class="notification-item p-3 border-bottom position-relative {{ !$notification->lue ? 'unread' : '' }}">
                                @if(!$notification->lue)
                                    <div class="notification-badge"></div>
                                @endif
                                
                                <div class="row align-items-center">
                                    <div class="col-md-1 text-center">
                                        @switch($notification->type)
                                            @case('creation')
                                                <i class="bi bi-plus-circle text-success fs-4"></i>
                                                @break
                                            @case('soumission')
                                                <i class="bi bi-send text-warning fs-4"></i>
                                                @break
                                            @case('validation')
                                                <i class="bi bi-check-circle text-success fs-4"></i>
                                                @break
                                            @case('refus')
                                                <i class="bi bi-x-circle text-danger fs-4"></i>
                                                @break
                                            @case('remboursement')
                                                <i class="bi bi-cash text-info fs-4"></i>
                                                @break
                                            @default
                                                <i class="bi bi-bell text-muted fs-4"></i>
                                        @endswitch
                                    </div>
                                    
                                    <div class="col-md-8">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <h6 class="mb-1 {{ !$notification->lue ? 'fw-bold text-primary' : '' }}">
                                                    {{ $notification->titre }}
                                                </h6>
                                                <p class="text-muted mb-1">{{ $notification->message }}</p>
                                                <small class="text-muted">
                                                    <i class="bi bi-clock me-1"></i>
                                                    {{ $notification->created_at->diffForHumans() }}
                                                    
                                                    @if($notification->noteFrais && $notification->noteFrais->employe)
                                                        | <i class="bi bi-person me-1"></i>
                                                        {{ $notification->noteFrais->employe->nom_complet }}
                                                    @endif
                                                    
                                                    @if($notification->noteFrais)
                                                        | <i class="bi bi-currency-euro me-1"></i>
                                                        {{ number_format($notification->noteFrais->totalTtc, 2, ',', ' ') }} FCFA
                                                    @endif
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-3 text-end">
                                        <div class="btn-group btn-group-sm">
                                            @if($notification->noteFrais)
                                                <a href="{{ route('notes-frais.show', $notification->noteFrais->id) }}" 
                                                   class="btn btn-outline-primary" title="Voir la note">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                            @endif
                                            
                                            @if(!$notification->lue)
                                                <a href="{{ route('notifications.marquer-lue', $notification->id) }}" 
                                                   class="btn btn-outline-success" title="Marquer comme lue">
                                                    <i class="bi bi-check"></i>
                                                </a>
                                            @endif
                                            
                                            <form action="{{ route('notifications.supprimer', $notification->id) }}" 
                                                  method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger" 
                                                        title="Supprimer"
                                                        onclick="return confirm('Supprimer cette notification ?')">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                        
                        <!-- Pagination -->
                        @if($notifications->hasPages())
                            <div class="card-footer bg-white">
                                {{ $notifications->links() }}
                            </div>
                        @endif
                    @else
                        <div class="text-center py-5">
                            <div class="mb-3">
                                <i class="bi bi-bell-slash display-1 text-muted"></i>
                            </div>
                            <h5 class="text-muted">Aucune notification</h5>
                            <p class="text-muted">Vous n'avez pas encore de notifications.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Script pour actualisation automatique (optionnel) -->
    <script>
        // Actualiser le compteur de notifications toutes les 30 secondes
        setInterval(function() {
            fetch('{{ route("notifications.count") }}')
                .then(response => response.json())
                .then(data => {
                    // Mettre à jour le badge dans le header si nécessaire
                    const badge = document.querySelector('.navbar .badge');
                    if (badge && data.count > 0) {
                        badge.textContent = data.count > 99 ? '99+' : data.count;
                        badge.style.display = 'inline';
                    } else if (badge && data.count === 0) {
                        badge.style.display = 'none';
                    }
                })
                .catch(error => console.log('Erreur lors de la récupération des notifications:', error));
        }, 30000);
    </script>

</body>
</html>