@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <h2 class="h3 mb-4 page-title">
                    <i class="fa-solid fa-house text-success" style="margin-right: 20px;"></i></i>{{ __('Chequier') }}
                </h2>

                <!-- Statistiques -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body d-flex align-items-center">
                                <i class="fas fa-user-tie text-primary" style="font-size: 2rem;"></i>
                                <div class="ms-3">
                                    <div class="fw-bold">{{ $incomingCheckCount }}</div>
                                    <div class="text-muted small">{{ __('Cheques Entrant') }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body d-flex align-items-center">
                                <i class="fas fa-file-contract text-success" style="font-size: 2rem;"></i>
                                <div class="ms-3">
                                    <div class="fw-bold">{{ $outgoingCheckCount }}</div>
                                    <div class="text-muted small">{{ __('Checque Sortant') }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body d-flex align-items-center">
                                <i class="fas fa-user-tie text-primary" style="font-size: 2rem;"></i>
                                <div class="ms-3">
                                    <div class="fw-bold">{{ number_format($incomingCheckSum, 0, ',', ' ') }} FCFA</div>
                                    <div class="text-muted small">{{ __('Cheques Entrant') }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body d-flex align-items-center">
                                <i class="fas fa-file-contract text-success" style="font-size: 2rem;"></i>
                                <div class="ms-3">
                                    <div class="fw-bold"> {{ number_format($outgoingCheckSum, 0, ',', ' ') }} FCFA</div>
                                    <div class="text-muted small">{{ __('Checque Sortant') }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <!-- Onglets -->
                <div class="my-4">
                    <ul class="nav nav-tabs mb-4" id="rhTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="incoming-check-tab" data-bs-toggle="tab" href="#incoming-check"
                               role="tab">
                                <i class="fas fa-user-tie me-2"></i>{{ __('Cheques Entrants') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="contract-types-tab" data-bs-toggle="tab" href="#outgoing-check"
                               role="tab">
                                <i class="fas fa-file-contract me-2"></i>{{ __('Cheques Sortants') }}
                            </a>
                        </li>
                    </ul>

                    <div class="tab-content" id="rhTabContent">
                        <!-- Onglet Cheque Entant -->
                        <div class="tab-pane fade show active" id="incoming-check" role="tabpanel">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="mb-0">{{ __('Gestion des Cheques entrants') }}</h5>
                                <a class="btn btn-primary" href="{{ route('check.create') }}">
                                    <i class="fas fa-plus me-2"></i>{{ __('Nouveau Check') }}
                                </a>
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
                                                <th>Numéro</th>
                                                <th>Montant (FCFA)</th>
                                                <th>Banque</th>
                                                <th>Titulaire</th>
                                                <th>Date émission</th>
                                                <th>Date échéance</th>
                                                <th>Actions</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @forelse($incomingCheck as $item)
                                                <tr>
                                                    <td>
                                                        <div class="custom-control custom-checkbox">
                                                            <input type="checkbox" name="selected[]" value="{{ $item->id }}" class="custom-control-input">
                                                        </div>
                                                    </td>
                                                    <td>{{ $item->numero }}</td>
                                                    <td>{{ number_format($item->montant, 0, ',', ' ') }}</td>
                                                    <td>{{ $item->banque }}</td>
                                                    <td>{{ $item->titulaire }}</td>
                                                    <td>{{ \Carbon\Carbon::parse($item->date_emission)->format('d/m/Y') }}</td>
                                                    <td>{{ \Carbon\Carbon::parse($item->date_echeance)->format('d/m/Y') }}</td>

                                                    <td>
                                                        <a href="{{ route('check.edit', $item->id) }}" class="btn btn-sm btn-primary">Modifier</a>
                                                        <form action="{{ route('check.destroy', $item->id) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-danger"
                                                                    onclick="return confirm('Voulez-vous vraiment supprimer ce chèque ?')">
                                                                Supprimer
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="7" class="text-center">Aucun chèque trouvé</td>
                                                </tr>
                                            @endforelse
                                            </tbody>
                                        </table>

                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Onglet Cheque Sortant -->
                        <div class="tab-pane fade" id="outgoing-check" role="tabpanel">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="mb-0">{{ __('Gestion des cheques sortants') }}</h5>
                                <a class="btn btn-primary" href="{{ route('check.create') }}">
                                    <i class="fas fa-plus me-2"></i>{{ __('Nouveau Check') }}
                                </a>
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
                                                <th>Numéro</th>
                                                <th>Montant (FCFA)</th>
                                                <th>Banque</th>
                                                <th>Titulaire</th>
                                                <th>Date émission</th>
                                                <th>Date échéance</th>
                                                <th>Actions</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @forelse($outgoingCheck as $item)
                                                <tr>
                                                    <td>
                                                        <div class="custom-control custom-checkbox">
                                                            <input type="checkbox" name="selected[]" value="{{ $item->id }}" class="custom-control-input">
                                                        </div>
                                                    </td>
                                                    <td>{{ $item->numero }}</td>
                                                    <td>{{ number_format($item->montant, 0, ',', ' ') }}</td>
                                                    <td>{{ $item->banque }}</td>
                                                    <td>{{ $item->titulaire }}</td>
                                                    <td>{{ \Carbon\Carbon::parse($item->date_emission)->format('d/m/Y') }}</td>
                                                    <td>{{ \Carbon\Carbon::parse($item->date_echeance)->format('d/m/Y') }}</td>

                                                    <td>
                                                        <a href="{{ route('check.edit', $item->id) }}" class="btn btn-sm btn-primary">Modifier</a>
                                                        <form action="{{ route('check.destroy', $item->id) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-danger"
                                                                    onclick="return confirm('Voulez-vous vraiment supprimer ce chèque ?')">
                                                                Supprimer
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="7" class="text-center">Aucun chèque trouvé</td>
                                                </tr>
                                            @endforelse
                                            </tbody>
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

{{--    @include('check.partials.modal-incoming-check')--}}
{{--    @include('check.partials.modal-outgoing-check')--}}

@endsection
