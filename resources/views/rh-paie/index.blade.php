@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <h2 class="h3 mb-4 page-title">
                    <i class="fa-solid fa-house text-success" style="margin-right: 20px;"></i></i>{{ __('Ressources Humaines / Paie') }}
                </h2>

                <!-- Statistiques -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body d-flex align-items-center">
                                <i class="fas fa-user-tie text-primary" style="font-size: 2rem;"></i>
                                <div class="ms-3">
                                    <div class="fw-bold">9</div>
                                    <div class="text-muted small">{{ __('Employés') }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body d-flex align-items-center">
                                <i class="fas fa-file-contract text-success" style="font-size: 2rem;"></i>
                                <div class="ms-3">
                                    <div class="fw-bold">3</div>
                                    <div class="text-muted small">{{ __('Types de contrat') }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body d-flex align-items-center">
                                <i class="fas fa-file-signature text-info" style="font-size: 2rem;"></i>
                                <div class="ms-3">
                                    <div class="fw-bold">7</div>
                                    <div class="text-muted small">{{ __('Contrats') }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body d-flex align-items-center">
                                <i class="fas fa-sack-dollar text-warning" style="font-size: 2rem;"></i>
                                <div class="ms-3">
                                    <div class="fw-bold">5</div>
                                    <div class="text-muted small">{{ __('Avances') }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Onglets -->
                <div class="my-4">
                    <ul class="nav nav-tabs mb-4" id="rhTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="employees-tab" data-bs-toggle="tab" href="#employees"
                               role="tab">
                                <i class="fas fa-user-tie me-2"></i>{{ __('Employés') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="contract-types-tab" data-bs-toggle="tab" href="#contract-types"
                               role="tab">
                                <i class="fas fa-file-contract me-2"></i>{{ __('Types de contrat') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="contracts-tab" data-bs-toggle="tab" href="#contracts" role="tab">
                                <i class="fas fa-file-signature me-2"></i>{{ __('Contrats') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="salary-advances-tab" data-bs-toggle="tab" href="#salary-advances"
                               role="tab">
                                <i class="fas fa-sack-dollar me-2"></i>{{ __('Avances sur salaire') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="payrolls-tab" data-bs-toggle="tab" href="#payrolls" role="tab">
                                <i class="fas fa-money-check-dollar me-2"></i>{{ __('Paie') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="leaves-tab" data-bs-toggle="tab" href="#leaves" role="tab">
                                <i class="fas fa-plane-departure me-2"></i>{{ __('Congés') }}
                            </a>
                        </li>
                    </ul>

                    <div class="tab-content" id="rhTabContent">
                        <!-- Onglet Employés -->
                        <div class="tab-pane fade show active" id="employees" role="tabpanel">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="mb-0">{{ __('Gestion des Employés') }}</h5>
                                <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                        data-bs-target="#employeeModal">
                                    <i class="fas fa-plus me-2"></i>{{ __('Nouvel Employé') }}
                                </button>
                            </div>
                            <div class="card border-0 shadow-sm">
                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table id="employeesTable" class="table table-striped table-bordered table-hover">
                                            <thead>
                                            <tr>
                                                <th>
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" id="selectAll" class="custom-control-input">
                                                        <label class="custom-control-label" for="selectAll"></label>
                                                    </div>
                                                </th>
                                                <th>Matricule</th>
                                                <th>Nom</th>
                                                <th>Prénom</th>
                                                <th>Email</th>
                                                <th>Téléphone</th>
                                                <th>Date d'arrivée</th>
                                                <th>Date de départ</th>
                                                <th>Statut</th>
                                                <th>Actions</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            {{-- Les lignes seront générées par DataTables --}}
                                            </tbody>
                                        </table>

                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Onglet Types de contrat -->
                        <div class="tab-pane fade" id="contract-types" role="tabpanel">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="mb-0">{{ __('Gestion des Types de Contrat') }}</h5>
                                <button type="button" class="btn btn-success" data-bs-toggle="modal"
                                        data-bs-target="#contractTypeModal">
                                    <i class="fas fa-plus me-2"></i>{{ __('Nouveau Type') }}
                                </button>
                            </div>
                            <div class="card border-0 shadow-sm">
                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table class="table table-hover mb-0" id="contractTypesTable">
                                            <thead class="bg-light">
                                            <tr>
                                                <th>{{ __('Nom') }}</th>
                                                <th>{{ __('Description') }}</th>
                                                <th>{{ __('Jours Congés') }}</th>
                                                <th>{{ __('Créé le') }}</th>
                                                <th class="text-end">{{ __('Actions') }}</th>
                                            </tr>
                                            </thead>
                                            <tbody></tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Onglet Contrats -->
                        <div class="tab-pane fade" id="contracts" role="tabpanel">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="mb-0">{{ __('Gestion des Contrats') }}</h5>
                                <button type="button" class="btn btn-info" data-bs-toggle="modal"
                                        data-bs-target="#contractModal">
                                    <i class="fas fa-plus me-2"></i>{{ __('Nouveau Contrat') }}
                                </button>
                            </div>
                            <div class="card border-0 shadow-sm">
                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table class="table table-hover mb-0" id="contractsTable">
                                            <thead class="bg-light">
                                            <tr>
                                                <th>{{ __('Employé') }}</th>
                                                <th>{{ __('Type de contrat') }}</th>
                                                <th>{{ __('Salaire') }}</th>
                                                <th>{{ __('Date début') }}</th>
                                                <th>{{ __('Date fin') }}</th>
                                                <th>{{ __('Statut') }}</th>
                                                <th class="text-end">{{ __('Actions') }}</th>
                                            </tr>
                                            </thead>
                                            <tbody></tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Onglet Avances sur salaire -->
                        <div class="tab-pane fade" id="salary-advances" role="tabpanel">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="mb-0">{{ __('Gestion des Avances') }}</h5>
                                <button type="button" class="btn btn-warning" data-bs-toggle="modal"
                                        data-bs-target="#salaryAdvanceModal">
                                    <i class="fas fa-plus me-2"></i>{{ __('Nouvelle Avance') }}
                                </button>
                            </div>
                            <div class="card border-0 shadow-sm">
                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table class="table table-hover mb-0" id="salaryAdvancesTable">
                                            <thead class="bg-light">
                                            <tr>
                                                <th>{{ __('Employé') }}</th>
                                                <th>{{ __('Montant') }}</th>
                                                <th>{{ __('Date') }}</th>
                                                <th>{{ __('Remboursé') }}</th>
                                                <th class="text-end">{{ __('Actions') }}</th>
                                            </tr>
                                            </thead>
                                            <tbody></tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Onglet Paie -->
                        <div class="tab-pane fade" id="payrolls" role="tabpanel">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="mb-0">{{ __('Gestion de la Paie') }}</h5>
                            </div>
                            <div class="card border-0 shadow-sm">
                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table class="table table-hover mb-0" id="payrollsTable">
                                            <thead class="bg-light">
                                            <tr>
                                                <th>{{ __('Employé') }}</th>
                                                <th>{{ __('Période') }}</th>
                                                <th>{{ __('Salaire de base') }}</th>
                                                <th>{{ __('Avances') }}</th>
                                                <th>{{ __('Deductions') }}</th>
                                                <th>{{ __('Net à payer') }}</th>
                                                <th class="text-end">{{ __('Actions') }}</th>
                                            </tr>
                                            </thead>
                                            <tbody></tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Onglet Congés -->
                        <div class="tab-pane fade" id="leaves" role="tabpanel">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="mb-0">{{ __('Gestion des Congés') }}</h5>
                                <button type="button" class="btn btn-secondary" data-bs-toggle="modal"
                                        data-bs-target="#leaveModal">
                                    <i class="fas fa-plus me-2"></i>{{ __('Nouveau Congé') }}
                                </button>
                            </div>
                            <div class="card border-0 shadow-sm">
                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table class="table table-hover mb-0" id="leavesTable">
                                            <thead class="bg-light">
                                            <tr>
                                                <th>{{ __('Employé') }}</th>
                                                <th>{{ __('Date début') }}</th>
                                                <th>{{ __('Date fin') }}</th>
                                                <th>{{ __('Motif') }}</th>
                                                <th>{{ __('Statut') }}</th>
                                                <th class="text-end">{{ __('Actions') }}</th>
                                            </tr>
                                            </thead>
                                            <tbody></tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('rh-paie.employee.modals')
{{--    @include('rh-paie.contract-type.modals')--}}
{{--    @include('rh-paie.contract.modals')--}}
@endsection

@push('scripts')
    @include('rh-paie.employee.script')
{{--    @include('rh-paie.contract-type.script')--}}
{{--    @include('rh-paie.contract.script')--}}
@endpush
