@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h1 class="fw-bold">Congée</h1>
                        <p class="text-muted">Gestion de vos demandes de congé</p>
                    </div>
                    <div>
                        <a href="{{ route('achats.create') }}" class="btn btn-primary">
                            <i class="bi bi-plus-circle"></i> Nouvel Demande
                        </a>
                    </div>
                </div>

                <!-- Contenus des onglets -->
                <div class="tab-content">
                    <!-- Demandes de prix -->
                    <div class="tab-pane fade show active" id="demandes">
                        <div class="card shadow-sm">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5>Demandes de prix</h5>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead class="table-light">
                                        <tr>
                                            <th>N° Devis</th>
                                            <th>Fournisseur</th>
                                            <th>Produits/Services</th>
                                            <th>Montant total</th>
                                            <th>Date</th>
                                            <th>Numero Tel</th>
                                            <th>Contact</th>
                                            <th>Statut</th>
                                            <th>Actions</th>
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
@endsection
