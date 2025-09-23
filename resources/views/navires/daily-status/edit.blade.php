@extends('layouts.app')

@section('title', 'Modifier Rapport Journalier')

@section('content')
    <div class="container-fluid py-4">
        <!-- Header Section -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="h3 mb-2 text-dark fw-bold">
                            <i class="bi bi-pencil-square me-2 text-warning"></i>
                            Modifier Rapport Journalier
                        </h1>
                        <p class="text-muted mb-0">Mettre à jour le rapport de statut journalier de cargaison</p>
                    </div>
                    <div>
                        <a href="{{ route('navires.daily-status.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-2"></i>Retour à la liste
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Card -->
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form id="dailyStatusForm" action="{{ route('navires.daily-status.update', $report->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Ship and Date Selection -->
                    <div class="mb-5">
                        <h5 class="text-dark fw-semibold mb-3 border-bottom pb-2">
                            <i class="bi bi-info-circle me-2 text-primary"></i>
                            Informations Générales
                        </h5>
                        <div class="row">
                            <div class="col-md-6">
                                <label for="navire_id" class="form-label fw-medium">Navire <span
                                        class="text-danger">*</span></label>
                                <select class="form-select @error('navire_id') is-invalid @enderror" id="navire_id"
                                    name="navire_id" required>
                                    <option value="">-- Sélectionner un navire --</option>
                                    @foreach ($navires as $navire)
                                        <option value="{{ $navire->id }}"
                                            {{ old('navire_id', $report->navire_id) == $navire->id ? 'selected' : '' }}>
                                            {{ $navire->nom }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('navire_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="report_date" class="form-label fw-medium">Date du rapport <span
                                        class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('report_date') is-invalid @enderror"
                                    id="report_date" name="report_date"
                                    value="{{ old('report_date', $report->report_date->format('Y-m-d')) }}" required>
                                @error('report_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Discharged Last 24 Hours Section -->
                    <div class="mb-5">
                        <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
                            <h5 class="text-success fw-semibold mb-0">
                                <i class="bi bi-arrow-down-circle me-2"></i>
                                Déchargé durant les dernières 24 heures
                            </h5>
                            <button type="button" class="btn btn-success btn-sm" onclick="addDischargedRow()">
                                <i class="bi bi-plus-circle me-1"></i>Ajouter ligne
                            </button>
                        </div>

                        <div id="dischargedContainer">
                            <!-- Discharged rows will be added here -->
                        </div>

                        <!-- Discharged Total Display -->
                        <div class="mt-3 p-3 bg-success bg-opacity-10 rounded-3">
                            <h6 class="text-success fw-semibold mb-2">Total Déchargé (TDD)</h6>
                            <div id="dischargedTotalDisplay" class="text-success fw-bold">
                                0 sacs (0.000 MT)
                            </div>
                        </div>
                    </div>

                    <!-- Cumulative Section -->
                    <div class="mb-5">
                        <h5 class="text-info fw-semibold mb-3 border-bottom pb-2">
                            <i class="bi bi-bar-chart me-2"></i>
                            Cumulatif à ce jour
                        </h5>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="previous_cumulative_sacks" class="form-label fw-medium">Cumulatif précédent
                                    (sacs)</label>
                                <input type="number" class="form-control" id="previous_cumulative_sacks"
                                    name="previous_cumulative_sacks" min="0"
                                    value="{{ old('previous_cumulative_sacks', $report->previous_cumulative_sacks) }}"
                                    placeholder="Ex: 550160">
                            </div>
                            <div class="col-md-6">
                                <label for="previous_cumulative_weight" class="form-label fw-medium">Cumulatif précédent
                                    (MT)</label>
                                <input type="number" step="0.001" class="form-control" id="previous_cumulative_weight"
                                    name="previous_cumulative_weight" min="0"
                                    value="{{ old('previous_cumulative_weight', $report->previous_cumulative_weight) }}"
                                    placeholder="Ex: 20564.375">
                            </div>
                        </div>

                        <!-- Cumulative Total Display -->
                        <div class="p-3 bg-info bg-opacity-10 rounded-3">
                            <h6 class="text-info fw-semibold mb-2">Nouveau Total Cumulatif</h6>
                            <div id="cumulativeTotalDisplay" class="text-info fw-bold">
                                0 sacs (0.000 MT)
                            </div>
                        </div>
                    </div>

                    <!-- Remaining on Board Section -->
                    <div class="mb-5">
                        <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
                            <h5 class="text-warning fw-semibold mb-0">
                                <i class="bi bi-box-seam me-2"></i>
                                Restant à Bord (ROB)
                            </h5>
                            <button type="button" class="btn btn-warning btn-sm" onclick="addRemainingRow()">
                                <i class="bi bi-plus-circle me-1"></i>Ajouter ligne
                            </button>
                        </div>

                        <div id="remainingContainer">
                            <!-- Remaining rows will be added here -->
                        </div>

                        <!-- Remaining Total Display -->
                        <div class="mt-3 p-3 bg-warning bg-opacity-10 rounded-3">
                            <h6 class="text-warning fw-semibold mb-2">Total Restant à Bord</h6>
                            <div id="remainingTotalDisplay" class="text-warning fw-bold">
                                0 sacs (0.000 MT)
                            </div>
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="border-top pt-4 mt-5">
                        <div class="d-flex flex-column flex-md-row gap-3 justify-content-end">
                            <a href="{{ route('navires.daily-status.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-x-circle me-2"></i>Annuler
                            </a>
                            <button type="submit" class="btn btn-warning">
                                <i class="bi bi-check-circle me-2"></i>Mettre à jour
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Discharged Row Template -->
    <template id="dischargedTemplate">
        <div class="discharged-row mb-3">
            <div class="card border-start border-4 border-success">
                <div class="card-body">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-3">
                            <label class="form-label fw-medium">Type de sac</label>
                            <select class="form-control discharged-type" name="discharged[INDEX][bag_type]"
                                onchange="updateTotals()" required>
                                <option value="">Sélectionner</option>
                                @foreach ($bagTypes as $value => $label)
                                    <option value="{{ $value }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-medium">Poids unitaire (kg)</label>
                            <input type="number" class="form-control discharged-unit-weight"
                                name="discharged[INDEX][unit_weight]" min="1" step="0.1"
                                onchange="updateTotals()" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-medium">Nombre de sacs</label>
                            <input type="number" class="form-control discharged-sacks"
                                name="discharged[INDEX][sacks_count]" min="0" onchange="updateTotals()" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-medium">Poids (MT)</label>
                            <input type="number" class="form-control discharged-weight" step="0.001" readonly>
                        </div>
                        <div class="col-md-1">
                            <button type="button" class="btn btn-outline-danger btn-sm"
                                onclick="removeRow(this, 'discharged')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </template>

    <!-- Remaining Row Template -->
    <template id="remainingTemplate">
        <div class="remaining-row mb-3">
            <div class="card border-start border-4 border-warning">
                <div class="card-body">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-3">
                            <label class="form-label fw-medium">Type de sac</label>
                            <select class="form-control remaining-type" name="remaining[INDEX][bag_type]"
                                onchange="updateTotals()" required>
                                <option value="">Sélectionner</option>
                                @foreach ($bagTypes as $value => $label)
                                    <option value="{{ $value }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-medium">Poids unitaire (kg)</label>
                            <input type="number" class="form-control remaining-unit-weight"
                                name="remaining[INDEX][unit_weight]" min="1" step="0.1"
                                onchange="updateTotals()" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-medium">Nombre de sacs</label>
                            <input type="number" class="form-control remaining-sacks"
                                name="remaining[INDEX][sacks_count]" min="0" onchange="updateTotals()" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-medium">Poids (MT)</label>
                            <input type="number" class="form-control remaining-weight" step="0.001" readonly>
                        </div>
                        <div class="col-md-1">
                            <button type="button" class="btn btn-outline-danger btn-sm"
                                onclick="removeRow(this, 'remaining')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </template>

    <script>
        let dischargedCounter = 0;
        let remainingCounter = 0;

        // Edit mode: store existing data
        const existingData = {
            discharged: [
                @if (isset($dischargedDetails) && count($dischargedDetails) > 0)
                    @foreach ($dischargedDetails as $detail)
                        {
                            bag_type: '{{ $detail['bag_type'] }}',
                            unit_weight: {{ $detail['unit_weight'] }},
                            sacks_count: {{ $detail['sacks_count'] }}
                        },
                    @endforeach
                @endif
            ],
            remaining: [
                @if (isset($remainingDetails) && count($remainingDetails) > 0)
                    @foreach ($remainingDetails as $detail)
                        {
                            bag_type: '{{ $detail['bag_type'] }}',
                            unit_weight: {{ $detail['unit_weight'] }},
                            sacks_count: {{ $detail['sacks_count'] }}
                        },
                    @endforeach
                @endif
            ]
        };

        document.addEventListener('DOMContentLoaded', function() {
            // Load existing data if in edit mode, otherwise add default rows
            if (existingData.discharged.length > 0) {
                existingData.discharged.forEach(data => {
                    addDischargedRow();
                    const lastRow = document.querySelector(
                        '#dischargedContainer .discharged-row:last-child');
                    lastRow.querySelector('.discharged-type').value = data.bag_type;
                    lastRow.querySelector('.discharged-unit-weight').value = data.unit_weight;
                    lastRow.querySelector('.discharged-sacks').value = data.sacks_count;
                });
            } else {
                addDischargedRow();
            }

            if (existingData.remaining.length > 0) {
                existingData.remaining.forEach(data => {
                    addRemainingRow();
                    const lastRow = document.querySelector('#remainingContainer .remaining-row:last-child');
                    lastRow.querySelector('.remaining-type').value = data.bag_type;
                    lastRow.querySelector('.remaining-unit-weight').value = data.unit_weight;
                    lastRow.querySelector('.remaining-sacks').value = data.sacks_count;
                });
            } else {
                addRemainingRow();
            }

            // Initial calculation
            updateTotals();

            // Form submission handling
            const form = document.getElementById('dailyStatusForm');
            form.addEventListener('submit', function(e) {
                if (!validateForm()) {
                    e.preventDefault();
                    return false;
                }
                // Let the form submit normally if validation passes
            });

            // Update cumulative totals when previous values change
            document.getElementById('previous_cumulative_sacks').addEventListener('input', updateCumulativeTotal);
            document.getElementById('previous_cumulative_weight').addEventListener('input', updateCumulativeTotal);
        });

        function addDischargedRow() {
            const container = document.getElementById('dischargedContainer');
            const template = document.getElementById('dischargedTemplate');
            const clone = template.content.cloneNode(true);

            // Replace INDEX with actual counter
            const html = clone.querySelector('.discharged-row').outerHTML.replace(/INDEX/g, dischargedCounter);

            const tempDiv = document.createElement('div');
            tempDiv.innerHTML = html;

            // Add event listeners for type selection
            const typeSelect = tempDiv.querySelector('.discharged-type');
            typeSelect.addEventListener('change', function() {
                const unitWeightInput = tempDiv.querySelector('.discharged-unit-weight');
                if (this.value === '25') {
                    unitWeightInput.value = '25';
                } else if (this.value === '50') {
                    unitWeightInput.value = '50';
                } else {
                    unitWeightInput.value = '';
                }
                updateTotals();
            });

            container.appendChild(tempDiv.firstElementChild);
            dischargedCounter++;
            updateTotals();
        }

        function addRemainingRow() {
            const container = document.getElementById('remainingContainer');
            const template = document.getElementById('remainingTemplate');
            const clone = template.content.cloneNode(true);

            // Replace INDEX with actual counter
            const html = clone.querySelector('.remaining-row').outerHTML.replace(/INDEX/g, remainingCounter);

            const tempDiv = document.createElement('div');
            tempDiv.innerHTML = html;

            // Add event listeners for type selection
            const typeSelect = tempDiv.querySelector('.remaining-type');
            typeSelect.addEventListener('change', function() {
                const unitWeightInput = tempDiv.querySelector('.remaining-unit-weight');
                if (this.value === '25') {
                    unitWeightInput.value = '25';
                } else if (this.value === '50') {
                    unitWeightInput.value = '50';
                } else {
                    unitWeightInput.value = '';
                }
                updateTotals();
            });

            container.appendChild(tempDiv.firstElementChild);
            remainingCounter++;
            updateTotals();
        }

        function removeRow(button, type) {
            const row = button.closest(`.${type}-row`);

            // Add fade out animation
            row.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
            row.style.opacity = '0';
            row.style.transform = 'translateY(-20px)';

            setTimeout(() => {
                row.remove();
                updateTotals();
            }, 300);
        }

        function updateTotals() {
            updateDischargedTotals();
            updateRemainingTotals();
            updateCumulativeTotal();
        }

        function updateDischargedTotals() {
            const rows = document.querySelectorAll('.discharged-row');
            let totalSacks = 0;
            let totalWeight = 0;

            rows.forEach(row => {
                const unitWeight = parseFloat(row.querySelector('.discharged-unit-weight').value) || 0;
                const sacks = parseInt(row.querySelector('.discharged-sacks').value) || 0;
                const weight = (unitWeight * sacks) / 1000; // Convert to MT

                row.querySelector('.discharged-weight').value = weight.toFixed(3);

                totalSacks += sacks;
                totalWeight += weight;
            });

            document.getElementById('dischargedTotalDisplay').textContent =
                `${formatNumber(totalSacks)} sacs (${formatWeight(totalWeight)} MT)`;
        }

        function updateRemainingTotals() {
            const rows = document.querySelectorAll('.remaining-row');
            let totalSacks = 0;
            let totalWeight = 0;

            rows.forEach(row => {
                const unitWeight = parseFloat(row.querySelector('.remaining-unit-weight').value) || 0;
                const sacks = parseInt(row.querySelector('.remaining-sacks').value) || 0;
                const weight = (unitWeight * sacks) / 1000; // Convert to MT

                row.querySelector('.remaining-weight').value = weight.toFixed(3);

                totalSacks += sacks;
                totalWeight += weight;
            });

            document.getElementById('remainingTotalDisplay').textContent =
                `${formatNumber(totalSacks)} sacs (${formatWeight(totalWeight)} MT)`;
        }

        function updateCumulativeTotal() {
            const previousSacks = parseInt(document.getElementById('previous_cumulative_sacks').value) || 0;
            const previousWeight = parseFloat(document.getElementById('previous_cumulative_weight').value) || 0;

            // Get discharged totals
            const dischargedRows = document.querySelectorAll('.discharged-row');
            let dischargedSacks = 0;
            let dischargedWeight = 0;

            dischargedRows.forEach(row => {
                const unitWeight = parseFloat(row.querySelector('.discharged-unit-weight').value) || 0;
                const sacks = parseInt(row.querySelector('.discharged-sacks').value) || 0;
                const weight = (unitWeight * sacks) / 1000;

                dischargedSacks += sacks;
                dischargedWeight += weight;
            });

            const newTotalSacks = previousSacks + dischargedSacks;
            const newTotalWeight = previousWeight + dischargedWeight;

            document.getElementById('cumulativeTotalDisplay').textContent =
                `${formatNumber(newTotalSacks)} sacs (${formatWeight(newTotalWeight)} MT)`;
        }

        function validateForm() {
            const shipSelect = document.getElementById('navire_id');
            const dateInput = document.getElementById('report_date');
            const dischargedRows = document.querySelectorAll('.discharged-row');
            const remainingRows = document.querySelectorAll('.remaining-row');

            // Check ship selection
            if (!shipSelect.value) {
                alert('Veuillez sélectionner un navire.');
                shipSelect.focus();
                return false;
            }

            // Check date
            if (!dateInput.value) {
                alert('Veuillez sélectionner une date.');
                dateInput.focus();
                return false;
            }

            // Check that at least one discharged or remaining row exists
            if (dischargedRows.length === 0 && remainingRows.length === 0) {
                alert('Veuillez ajouter au moins une ligne de données.');
                return false;
            }

            // Validate discharged rows
            for (let i = 0; i < dischargedRows.length; i++) {
                const row = dischargedRows[i];
                const type = row.querySelector('.discharged-type').value;
                const unitWeight = row.querySelector('.discharged-unit-weight').value;
                const sacks = row.querySelector('.discharged-sacks').value;

                if (!type || !unitWeight || !sacks) {
                    alert(`Veuillez remplir tous les champs de la ligne déchargée ${i + 1}.`);
                    return false;
                }
            }

            // Validate remaining rows
            for (let i = 0; i < remainingRows.length; i++) {
                const row = remainingRows[i];
                const type = row.querySelector('.remaining-type').value;
                const unitWeight = row.querySelector('.remaining-unit-weight').value;
                const sacks = row.querySelector('.remaining-sacks').value;

                if (!type || !unitWeight || !sacks) {
                    alert(`Veuillez remplir tous les champs de la ligne restante ${i + 1}.`);
                    return false;
                }
            }

            return true;
        }

        function collectFormData() {
            const shipId = document.getElementById('navire_id').value;
            const reportDate = document.getElementById('report_date').value;
            const previousSacks = parseInt(document.getElementById('previous_cumulative_sacks').value) || 0;
            const previousWeight = parseFloat(document.getElementById('previous_cumulative_weight').value) || 0;

            const discharged = [];
            const remaining = [];

            // Collect discharged data
            document.querySelectorAll('.discharged-row').forEach((row, index) => {
                const type = row.querySelector('.discharged-type').value;
                const unitWeight = parseFloat(row.querySelector('.discharged-unit-weight').value);
                const sacks = parseInt(row.querySelector('.discharged-sacks').value);
                const weight = parseFloat(row.querySelector('.discharged-weight').value);

                discharged.push({
                    type: type,
                    unit_weight: unitWeight,
                    sacks: sacks,
                    weight: weight
                });
            });

            // Collect remaining data
            document.querySelectorAll('.remaining-row').forEach((row, index) => {
                const type = row.querySelector('.remaining-type').value;
                const unitWeight = parseFloat(row.querySelector('.remaining-unit-weight').value);
                const sacks = parseInt(row.querySelector('.remaining-sacks').value);
                const weight = parseFloat(row.querySelector('.remaining-weight').value);

                remaining.push({
                    type: type,
                    unit_weight: unitWeight,
                    sacks: sacks,
                    weight: weight
                });
            });

            return {
                navire_id: shipId,
                report_date: reportDate,
                previous_cumulative: {
                    sacks: previousSacks,
                    weight: previousWeight
                },
                discharged: discharged,
                remaining: remaining,
                totals: {
                    discharged: calculateTotals(discharged),
                    remaining: calculateTotals(remaining),
                    cumulative: {
                        sacks: previousSacks + calculateTotals(discharged).sacks,
                        weight: previousWeight + calculateTotals(discharged).weight
                    }
                }
            };
        }

        function calculateTotals(items) {
            return items.reduce((total, item) => ({
                sacks: total.sacks + item.sacks,
                weight: total.weight + item.weight
            }), {
                sacks: 0,
                weight: 0
            });
        }

        // Utility functions
        function formatNumber(num) {
            return new Intl.NumberFormat('fr-FR').format(num);
        }

        function formatWeight(weight) {
            return new Intl.NumberFormat('fr-FR', {
                minimumFractionDigits: 3,
                maximumFractionDigits: 3
            }).format(weight);
        }
    </script>

    <style>
        .form-label {
            color: #495057;
            margin-bottom: 0.5rem;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #86b7fe;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
        }

        .border-bottom {
            border-color: #dee2e6 !important;
        }

        .card {
            border-radius: 12px;
        }

        .discharged-row,
        .remaining-row {
            transition: all 0.3s ease;
        }

        .discharged-row:hover,
        .remaining-row:hover {
            transform: translateY(-2px);
        }

        .btn {
            transition: all 0.3s ease;
        }

        .btn:hover {
            transform: translateY(-1px);
        }

        .bg-success.bg-opacity-10 {
            background-color: rgba(25, 135, 84, 0.1) !important;
        }

        .bg-info.bg-opacity-10 {
            background-color: rgba(13, 202, 240, 0.1) !important;
        }

        .bg-warning.bg-opacity-10 {
            background-color: rgba(255, 193, 7, 0.1) !important;
        }

        .text-success {
            color: #198754 !important;
        }

        .text-info {
            color: #0dcaf0 !important;
        }

        .text-warning {
            color: #ffc107 !important;
        }

        @media (max-width: 768px) {
            .card-body {
                padding: 1rem;
            }

            .row.g-3 .col-md-1 {
                text-align: center;
                margin-top: 1rem;
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .discharged-row,
        .remaining-row {
            animation: fadeInUp 0.3s ease;
        }
    </style>
@endsection
