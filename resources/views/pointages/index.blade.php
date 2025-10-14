@extends('layouts.app')

@section('title', 'Pointages')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Pointage des présences</h4>
        <div>
            <form class="d-inline" method="GET" action="{{ route('pointages.export') }}">
                <input type="hidden" name="mois" value="{{ $mois }}">
                @if($employeId)
                    <input type="hidden" name="employe_id" value="{{ $employeId }}">
                @endif
                <button class="btn btn-outline-primary"><i class="bi bi-download"></i> Export Excel</button>
            </form>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">
            <div class="fw-semibold mb-1">Action non effectuée :</div>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-body">
            <form class="row g-2" method="GET" action="{{ route('pointages.index') }}">
                <div class="col-md-3">
                    <label class="form-label">Mois</label>
                    <input type="month" class="form-control" name="mois" value="{{ $mois }}" />
                </div>

                <div class="col-md-4">
                    <label class="form-label">Employé</label>
                    <select id="selectEmploye" class="form-select" name="employe_id">
                        <option value="">— Moi (utilisateur connecté) —</option>
                        @foreach($employes as $e)
                            <option value="{{ $e->id }}" {{ $employeId==$e->id? 'selected':'' }}>{{ $e->nom_complet ?? ($e->prenom.' '.$e->nom) }} ({{ $e->email }})</option>
                        @endforeach
                    </select>
                    <div class="form-text">Par défaut, vos pointages personnels sont affichés. Sélectionnez un employé pour pointer ou consulter ses pointages.</div>
                </div>

                <div class="col-md-3 d-flex align-items-end gap-2">
                    <button class="btn btn-primary">Filtrer</button>
                    <a class="btn btn-secondary" href="{{ route('pointages.index') }}">Réinitialiser</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-body d-flex gap-2">
            <form id="formToggle" method="POST" action="{{ route('pointages.pointer-toggle') }}">
                @csrf
                <input type="hidden" name="mois" value="{{ $mois }}">
                <input type="hidden" name="employee_id" value="{{ $employeId }}">
                <button class="btn btn-primary">
                    <i class="bi bi-toggle-on"></i> Pointer
                </button>
            </form>
            <div class="ms-auto">
                <span class="badge text-bg-info">Total mois: {{ $totalHumain }}</span>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped align-middle">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Matricule</th>
                            <th>Prénom</th>
                            <th>Nom</th>
                            <th>Email</th>
                            <th>Arrivée</th>
                            <th>Départ</th>
                            <th>Statut</th>
                            <th>Durée</th>
                            <th>Note</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pointages as $p)
                            <tr>
                                <td>{{ $p->date_display ? \Carbon\Carbon::parse($p->date_display)->format('d/m/Y') : '' }}</td>
                                <td>{{ $p->employee?->matricule ?? '—' }}</td>
                                <td>{{ $p->employee?->prenom ?? '—' }}</td>
                                <td>{{ ($p->employee?->nom === 'Connecté' ? '' : ($p->employee?->nom ?? '—')) }}</td>
                                <td>{{ $p->employee?->email ?? '—' }}</td>
                                <td>{{ $p->heure_arrivee ? \Carbon\Carbon::parse($p->heure_arrivee)->format('H:i') : '' }}</td>
                                <td>{{ $p->heure_depart ? \Carbon\Carbon::parse($p->heure_depart)->format('H:i') : '' }}</td>
                                <td>
                                    @php
                                        $status = 'Non pointé';
                                        $badge = 'secondary';
                                        if ($p->heure_arrivee && !$p->heure_depart) { $status = 'En cours'; $badge = 'warning'; }
                                        elseif ($p->heure_arrivee && $p->heure_depart) { $status = 'Terminé'; $badge = 'success'; }
                                    @endphp
                                    <span class="badge text-bg-{{ $badge }}">{{ $status }}</span>
                                </td>
                                <td>{{ $p->duree_humaine ?? '' }}</td>
                                <td>{{ $p->note }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="9" class="text-center text-muted">Aucun pointage</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function(){
        const formToggle = document.getElementById('formToggle');
        const selectEmploye = document.getElementById('selectEmploye');
        if(formToggle && selectEmploye){
            formToggle.addEventListener('submit', function(){
                const hidden = formToggle.querySelector('input[name="employee_id"]');
                if(hidden){ hidden.value = selectEmploye.value || ''; }
            });
        }
    })();
</script>
@endpush
