{{-- resources/views/components/notification-widget.blade.php --}}
<div class="dropdown">
    <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
        <i class="bi bi-bell"></i>
        <span class="badge bg-danger" id="notification-count" style="display: none;">0</span>
    </button>
    <div class="dropdown-menu dropdown-menu-end" style="min-width: 300px; max-height: 400px; overflow-y: auto;">
        <h6 class="dropdown-header">Notifications</h6>
        <div id="notifications-list">
            <!-- Notifications chargées dynamiquement -->
        </div>
        <div class="dropdown-divider"></div>
        <a class="dropdown-item text-center small" href="{{ route('agenda') }}">Voir toutes les notifications</a>
    </div>
</div>

<script>
// Fonction pour charger les notifications
function chargerNotifications(userId) {
    $.get(`/api/agenda/notifications/${userId}`)
        .done(function(notifications) {
            const $liste = $('#notifications-list');
            const $count = $('#notification-count');
            
            // Compter les notifications non lues
            const nonLues = notifications.filter(n => !n.lu).length;
            
            if (nonLues > 0) {
                $count.text(nonLues).show();
            } else {
                $count.hide();
            }
            
            // Vider la liste
            $liste.empty();
            
            if (notifications.length === 0) {
                $liste.append('<div class="dropdown-item-text">Aucune notification</div>');
                return;
            }
            
            // Ajouter chaque notification
            notifications.forEach(function(notification) {
                const isRead = notification.lu ? '' : 'fw-bold';
                const bgClass = notification.lu ? '' : 'bg-light';
                
                const $item = $(`
                    <div class="dropdown-item ${bgClass} ${isRead}" style="white-space: normal; cursor: pointer;" 
                         data-notification-id="${notification.id}">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="flex-grow-1">
                                <h6 class="dropdown-header">${notification.titre}</h6>
                                <p class="mb-1 small">${notification.message}</p>
                                <small class="text-muted">${new Date(notification.created_at).toLocaleString('fr-FR')}</small>
                            </div>
                            ${!notification.lu ? '<span class="badge bg-primary">Nouveau</span>' : ''}
                        </div>
                    </div>
                `);
                
                // Marquer comme lue au clic
                if (!notification.lu) {
                    $item.on('click', function() {
                        marquerCommeLue(notification.id);
                    });
                }
                
                $liste.append($item);
            });
        })
        .fail(function() {
            $('#notifications-list').html('<div class="dropdown-item-text text-danger">Erreur de chargement</div>');
        });
}

// Fonction pour marquer une notification comme lue
function marquerCommeLue(notificationId) {
    $.ajax({
        url: `/api/agenda/notifications/${notificationId}/lire`,
        method: 'PATCH',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function() {
            // Recharger les notifications
            chargerNotifications({{ auth()->user()->id ?? 1 }});
        }
    });
}

// Charger les notifications au démarrage
$(document).ready(function() {
    chargerNotifications({{ auth()->user()->id ?? 1 }});
    
    // Recharger toutes les 30 secondes
    setInterval(function() {
        chargerNotifications({{ auth()->user()->id ?? 1 }});
    }, 30000);
});
</script>