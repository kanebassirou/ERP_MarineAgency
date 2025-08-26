<div class="card mt-4">
    <div class="card-header">Services / Produits</div>
    <div class="card-body">
        <div class="row g-2 align-items-end">
            <div class="col-md-6">
                <label class="form-label">Service / Produit</label>
                <select id="service-select" class="form-select">
                    <option value="">-- sélectionner --</option>
                    @foreach($services as $service)
                        <option value="{{ $service->id }}" data-prix="{{ $service->prix ?? 0 }}">
                            {{ $service->nom }} ({{ $service->type }}) — {{ number_format($service->prix ?? 0, 2) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Quantité</label>
                <input id="service-qty" type="number" class="form-control" value="1" min="1">
            </div>
            <div class="col-md-2">
                <label class="form-label">Prix</label>
                <input id="service-price" type="number" class="form-control" step="0.01" min="0">
            </div>
            <div class="col-md-2">
                <button id="add-service" type="button" class="btn btn-primary w-100">Ajouter</button>
            </div>
        </div>

        <table class="table mt-3" id="services-table">
            <thead>
                <tr><th>Nom</th><th>Qté</th><th>Prix</th><th></th></tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const select = document.getElementById('service-select');
    const qty = document.getElementById('service-qty');
    const price = document.getElementById('service-price');
    const addBtn = document.getElementById('add-service');
    const tbody = document.querySelector('#services-table tbody');

    addBtn.addEventListener('click', function () {
        const option = select.options[select.selectedIndex];
        if (!option || !option.value) return alert('Sélectionnez un service/produit.');
        const id = option.value;
        const name = option.text;
        const q = parseFloat(qty.value) || 1;
        const p = parseFloat(price.value) || parseFloat(option.dataset.prix) || 0;

        // ligne HTML + inputs cachés nommés services[index][...]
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

        tr.querySelector('.remove').addEventListener('click', function () { tr.remove(); });
        // reset quantite/prix
        qty.value = 1;
        price.value = '';
        select.selectedIndex = 0;
    });
});
</script>
