@extends('layouts.app')

@section('title', 'Transferts')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">Transferts</h2>
        <div class="d-flex align-items-center gap-2">
        <div>
            <form method="GET" action="{{ route('transferts.index') }}" class="d-inline-flex align-items-center gap-2">
                <input type="date" name="date" value="{{ $date }}" class="form-control form-control-sm" onchange="this.form.submit()" />
            </form>
            <a href="{{ route('transferts.print', ['date' => $date]) }}" target="_blank" class="btn btn-outline-secondary btn-sm ms-2">
                <i class="bi bi-printer"></i> Imprimer le journal du {{ \Carbon\Carbon::parse($date)->format('d/m/Y') }}
            </a>
        </div>
    </div>
        </div>

    <div class="row g-3">
        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-header">Ajouter un transfert</div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger py-2">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    @if (session('success'))
                        <div class="alert alert-success py-2">{{ session('success') }}</div>
                    @endif

                    <form method="POST" action="{{ route('transferts.store') }}">
                        @csrf
                        <div class="mb-2">
                            <label class="form-label">Date</label>
                            <input type="date" name="date" value="{{ $date }}" class="form-control" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Catégorie</label>
                            <select name="categorie" class="form-select" required>
                                <option value="flooz">Flooz</option>
                                <option value="tmoney">Tmoney</option>
                                <option value="credit">Credit</option>
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Type</label>
                            <select name="type" class="form-select" required>
                                <option value="envoie">Envoie</option>
                                <option value="retrait">Retrait</option>
                                <option value="apport">Apports</option>
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Montant</label>
                            <input type="number" step="0.01" name="montant" class="form-control" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Commission</label>
                            <input type="number" step="0.01" name="commission" class="form-control" value="0">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Numéro</label>
                            <input type="text" name="numero" class="form-control" placeholder="Référence, téléphone, etc.">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Solde</label>
                            <input type="number" step="0.01" name="solde" class="form-control" placeholder="Solde après opération (optionnel)">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Notes</label>
                            <textarea name="notes" class="form-control" rows="2" placeholder="Observation (optionnel)"></textarea>
                        </div>
                        <div class="mt-3 d-grid">
                            <button class="btn btn-primary">Enregistrer</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>
                        @if(($start ?? null) && ($end ?? null))
                            Journal du {{ \Carbon\Carbon::parse($start)->format('d/m/Y') }} au {{ \Carbon\Carbon::parse($end)->format('d/m/Y') }}
                        @else
                            Journal du {{ \Carbon\Carbon::parse($date)->format('d/m/Y') }}
                        @endif
                    </span>
                    <small class="text-muted">Total montant: {{ number_format($totalMontant, 0, ',', ' ') }} FCFA | Total commissions: {{ number_format($totalCommission, 0, ',', ' ') }} FCFA</small>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-sm align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Date</th>
                                    <th>Catégorie</th>
                                    <th>Type</th>
                                    <th class="text-end">Montant</th>
                                    <th class="text-end">Commission</th>
                                    <th>Numéro</th>
                                    <th class="text-end">Solde</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($transferts as $item)
                                    <tr>
                                        <td>{{ $item->id }}</td>
                                        <td>{{ $item->date->format('d/m/Y') }}</td>
                                        <td class="text-uppercase">{{ $item->categorie }}</td>
                                        <td class="text-capitalize">{{ $item->type }}</td>
                                        <td class="text-end">{{ number_format($item->montant, 0, ',', ' ') }} FCFA</td>
                                        <td class="text-end">{{ number_format($item->commission, 0, ',', ' ') }} FCFA</td>
                                        <td>{{ $item->numero }}</td>
                                        <td class="text-end">{{ $item->solde !== null ? number_format($item->solde, 0, ',', ' ') . ' FCFA' : '-' }}</td>
                                        <td class="text-end">
                                            <div class="btn-group btn-group-sm" role="group">
                                                <button type="button"
                                                    class="btn btn-outline-primary btn-edit-transfert"
                                                    data-bs-toggle="modal" data-bs-target="#editTransfertModal"
                                                    data-id="{{ $item->id }}"
                                                    data-date="{{ $item->date->toDateString() }}"
                                                    data-categorie="{{ $item->categorie }}"
                                                    data-type="{{ $item->type }}"
                                                    data-montant="{{ $item->getRawOriginal('montant') }}"
                                                    data-commission="{{ $item->getRawOriginal('commission') }}"
                                                    data-numero="{{ $item->numero }}"
                                                    data-solde="{{ $item->solde }}"
                                                    data-notes="{{ $item->notes }}">
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                                <form action="{{ route('transferts.destroy', $item) }}" method="POST" onsubmit="return confirm('Supprimer cette ligne ?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-outline-danger"><i class="bi bi-trash"></i></button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="8" class="text-center py-4">Aucun transfert pour ce jour.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if($transferts->hasPages())
                <div class="card-footer">{{ $transferts->links('custom.pagination') }}</div>
                @endif
            </div>

            <div class="row mt-3 g-3">
                <div class="col-md-4">
                    <div class="card border-success">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <span>Envoies</span>
                                <strong>{{ number_format($stats['envoie']->total_montant ?? 0, 0, ',', ' ') }} FCFA</strong>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-warning">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <span>Retraits</span>
                                <strong>{{ number_format($stats['retrait']->total_montant ?? 0, 0, ',', ' ') }} FCFA</strong>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-info">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <span>Apports</span>
                                <strong>{{ number_format($stats['apport']->total_montant ?? 0, 0, ',', ' ') }} FCFA</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('modals')
<!-- Modal d'édition transfert -->
<div class="modal fade" id="editTransfertModal" tabindex="-1" aria-labelledby="editTransfertLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editTransfertLabel">Modifier le transfert</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editTransfertForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                        <div class="mb-2">
                                <label class="form-label">Date</label>
                                <input type="date" name="date" class="form-control" required>
                        </div>
            <div class="mb-2">
                <label class="form-label">Catégorie</label>
                <select name="categorie" class="form-select" required>
                    <option value="flooz">Flooz</option>
                    <option value="tmoney">Tmoney</option>
                    <option value="credit">Credit</option>
                </select>
            </div>
                        <div class="mb-2">
                                <label class="form-label">Type</label>
                                <select name="type" class="form-select" required>
                                        <option value="envoie">Envoie</option>
                                        <option value="retrait">Retrait</option>
                                        <option value="apport">Apports</option>
                                </select>
                        </div>
                        <div class="mb-2">
                                <label class="form-label">Montant</label>
                                <input type="number" step="0.01" name="montant" class="form-control" required>
                        </div>
                        <div class="mb-2">
                                <label class="form-label">Commission</label>
                                <input type="number" step="0.01" name="commission" class="form-control">
                        </div>
                        <div class="mb-2">
                                <label class="form-label">Numéro</label>
                                <input type="text" name="numero" class="form-control">
                        </div>
                        <div class="mb-2">
                                <label class="form-label">Solde</label>
                                <input type="number" step="0.01" name="solde" class="form-control">
                        </div>
                        <div class="mb-2">
                                <label class="form-label">Notes</label>
                                <textarea name="notes" class="form-control" rows="2"></textarea>
                        </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
    </div>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
        const modalEl = document.getElementById('editTransfertModal');
        const form = document.getElementById('editTransfertForm');

        modalEl.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;
                if (!button) return;
                const id = button.getAttribute('data-id');
                const date = button.getAttribute('data-date');
                const type = button.getAttribute('data-type');
                const montant = button.getAttribute('data-montant');
                const commission = button.getAttribute('data-commission');
                const numero = button.getAttribute('data-numero');
                const solde = button.getAttribute('data-solde');
                const notes = button.getAttribute('data-notes');

                // Définir l'action du formulaire pour PUT
                form.action = `{{ url('transferts') }}/${id}`;

                // Remplir les champs
                form.querySelector('[name="date"]').value = date;
                form.querySelector('[name="categorie"]').value = button.getAttribute('data-categorie') ?? '';
                form.querySelector('[name="type"]').value = type;
                form.querySelector('[name="montant"]').value = montant;
                form.querySelector('[name="commission"]').value = commission ?? 0;
                form.querySelector('[name="numero"]').value = numero ?? '';
                form.querySelector('[name="solde"]').value = solde ?? '';
                form.querySelector('[name="notes"]').value = notes ?? '';
        });
});
</script>
@endpush
