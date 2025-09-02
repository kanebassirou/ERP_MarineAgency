<div class="dropdown">
    <button id="exporterRapports" class="btn btn-success dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="bi bi-download me-1"></i>Exporter
    </button>
    <ul class="dropdown-menu">
        <li><a class="dropdown-item export-format" data-format="json" href="#">JSON</a></li>
        <li><a class="dropdown-item export-format" data-format="excel" href="#">Excel</a></li>
        <li><a class="dropdown-item export-format" data-format="pdf" href="#">PDF</a></li>
    </ul>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Event listeners pour les boutons d'export
        document.querySelectorAll('.export-format').forEach(function(element) {
            element.addEventListener('click', function(e) {
                e.preventDefault();
                const format = this.getAttribute('data-format');
                const periode = document.getElementById('periodeSelect').value;
                const annee = document.getElementById('anneeSelect').value;
                const mois = document.getElementById('moisSelect').value;
                
                // Télécharger le rapport dans le format choisi
                window.open(`/rapports-vente/json?periode=${periode}&annee=${annee}&mois=${mois}&export=1&format=${format}`);
            });
        });
    });
</script>
