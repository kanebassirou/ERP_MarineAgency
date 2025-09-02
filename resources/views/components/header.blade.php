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
            <!-- Dropdown notifications -->
            <div class="dropdown me-3">
                <a class="btn btn-outline-secondary position-relative" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-bell fs-5"></i>
                    @php
                        $notificationsNonLues = \App\Models\NotificationNoteFrais::compterNonLues(Auth::id());
                        $dernieresNotifications = \App\Models\NotificationNoteFrais::getRecentes(Auth::id(), 5);
                    @endphp
                    @if($notificationsNonLues > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            {{ $notificationsNonLues > 99 ? '99+' : $notificationsNonLues }}
                        </span>
                    @endif
                </a>

                <div class="dropdown-menu dropdown-menu-end shadow" style="width: 350px;">
                    <div class="dropdown-header d-flex justify-content-between align-items-center">
                        <span><i class="bi bi-bell me-2"></i>Notifications</span>
                        @if($notificationsNonLues > 0)
                            <span class="badge bg-danger">{{ $notificationsNonLues }}</span>
                        @endif
                    </div>

                    <div class="dropdown-divider"></div>

                    @if($dernieresNotifications->count() > 0)
                        <div style="max-height: 300px; overflow-y: auto;">
                            @foreach($dernieresNotifications as $notification)
                                <a class="dropdown-item {{ !$notification->lue ? 'bg-light' : '' }}" 
                                   href="{{ route('notifications.marquer-lue', $notification->id) }}">
                                    <div class="d-flex align-items-start">
                                        <div class="me-3">
                                            @switch($notification->type)
                                                @case('creation') <i class="bi bi-plus-circle text-success"></i> @break
                                                @case('soumission') <i class="bi bi-send text-warning"></i> @break
                                                @case('validation') <i class="bi bi-check-circle text-success"></i> @break
                                                @case('refus') <i class="bi bi-x-circle text-danger"></i> @break
                                                @case('remboursement') <i class="bi bi-cash text-info"></i> @break
                                                @default <i class="bi bi-bell text-muted"></i>
                                            @endswitch
                                        </div>
                                        <div class="flex-grow-1">
                                            <div class="fw-bold {{ !$notification->lue ? 'text-primary' : '' }}">
                                                {{ Str::limit($notification->titre, 35) }}
                                            </div>
                                            <small class="text-muted">{{ Str::limit($notification->message, 50) }}</small>
                                            <br>
                                            <small class="text-muted">
                                                <i class="bi bi-clock me-1"></i>
                                                {{ $notification->created_at->diffForHumans() }}
                                            </small>
                                        </div>
                                        @if(!$notification->lue)
                                            <span class="badge bg-primary rounded-pill ms-2">●</span>
                                        @endif
                                    </div>
                                </a>
                            @endforeach
                        </div>
                        <div class="dropdown-divider"></div>
                        <div class="dropdown-item-text text-center">
                            <a href="{{ route('notifications.index') }}" class="btn btn-primary btn-sm me-2">
                                <i class="bi bi-eye me-1"></i>Tout voir
                            </a>
                            @if($notificationsNonLues > 0)
                                <form action="{{ route('notifications.toutes-lues') }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-outline-success btn-sm">
                                        <i class="bi bi-check-all me-1"></i>Tout marquer
                                    </button>
                                </form>
                            @endif
                        </div>
                    @else
                        <div class="dropdown-item-text text-center py-3">
                            <i class="bi bi-bell-slash text-muted me-2"></i>
                            <span class="text-muted">Aucune notification</span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Utilisateur -->
            <div class="btn btn-outline-secondary">
                <i class="bi bi-person-circle me-1"></i> 
                {{ Auth::user()->prenom ?? Auth::user()->name }}
            </div>
        </div>
    </div>
</nav>

<style>
.dropdown-menu { border: none; box-shadow: 0 0.5rem 1rem rgba(0,0,0,.15); }
.dropdown-item:hover { background-color: #f8f9fc; }
.bg-light.dropdown-item { background-color: #e3f2fd !important; }
.badge { font-size: 0.75rem; }
</style>