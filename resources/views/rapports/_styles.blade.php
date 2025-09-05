<!-- Styles spécifiques pour les rapports -->
<style>
.chart-container {
    position: relative;
    height: 300px;
}

.stat-card {
    transition: transform 0.2s;
}

.stat-card:hover {
    transform: translateY(-5px);
}

.table-rapport {
    font-size: 0.9rem;
}

.badge-custom {
    font-size: 0.75rem;
}

@media print {
    .no-print {
        display: none !important;
    }
    
    .chart-container {
        height: 200px;
    }
}
</style>

<!-- Rapports de Vente - Section complète -->
<div class="rapports-vente">
    <!-- Message de chargement -->
    <div id="loadingRapports" class="text-center py-4" style="display: none;">
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Chargement...</span>
        </div>
        <p class="mt-2">Chargement des rapports...</p>
    </div>
    
    <!-- Contenu des rapports -->
    <div id="contenuRapports">
        <!-- Le contenu sera mis à jour via JavaScript -->
    </div>
</div>

<!-- Scripts utilitaires pour les rapports -->
<script>
// Fonctions utilitaires pour les rapports
const RapportUtils = {
    // Formater un nombre avec espaces pour les milliers
    formatMontant: function(montant, devise = 'FCFA') {
        return new Intl.NumberFormat('fr-FR').format(montant) + ' ' + devise;
    },
    
    // Formater un pourcentage
    formatPourcentage: function(valeur, decimales = 2) {
        return parseFloat(valeur).toFixed(decimales) + '%';
    },
    
    // Couleurs pour les graphiques
    couleurs: {
        primary: '#0d6efd',
        success: '#198754',
        warning: '#ffc107',
        danger: '#dc3545',
        info: '#0dcaf0',
        secondary: '#6c757d'
    },
    
    // Afficher un message de chargement
    showLoading: function() {
        document.getElementById('loadingRapports').style.display = 'block';
        document.getElementById('contenuRapports').style.opacity = '0.5';
    },
    
    // Masquer le message de chargement
    hideLoading: function() {
        document.getElementById('loadingRapports').style.display = 'none';
        document.getElementById('contenuRapports').style.opacity = '1';
    },
    
    // Afficher une notification toast
    showToast: function(message, type = 'info') {
        // Créer un toast Bootstrap
        const toastHtml = `
            <div class="toast align-items-center text-bg-${type} border-0" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="d-flex">
                    <div class="toast-body">${message}</div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            </div>
        `;
        
        // Ajouter le toast au container
        let toastContainer = document.querySelector('.toast-container');
        if (!toastContainer) {
            toastContainer = document.createElement('div');
            toastContainer.className = 'toast-container position-fixed top-0 end-0 p-3';
            document.body.appendChild(toastContainer);
        }
        
        toastContainer.insertAdjacentHTML('beforeend', toastHtml);
        const toastElement = toastContainer.lastElementChild;
        const toast = new bootstrap.Toast(toastElement);
        toast.show();
        
        // Supprimer le toast après affichage
        toastElement.addEventListener('hidden.bs.toast', function() {
            toastElement.remove();
        });
    }
};
</script>
