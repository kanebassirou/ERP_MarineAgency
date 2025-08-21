<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Ajout Achat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4>Test - Ajout d'Achat</h4>
                    </div>
                    <div class="card-body">
                        <div id="alert-container"></div>

                        <form id="achatForm" action="{{ route('test.achat.store') }}" method="POST">
                            @csrf
                            
                            <div class="mb-3">
                                <label for="fournisseur_id" class="form-label">Fournisseur *</label>
                                <select class="form-select" id="fournisseur_id" name="fournisseur_id" required>
                                    <option value="">Sélectionner un fournisseur</option>
                                    @foreach($fournisseurs as $fournisseur)
                                        <option value="{{ $fournisseur->id }}">
                                            {{ $fournisseur->nom }} - {{ $fournisseur->email }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="produit" class="form-label">Produit *</label>
                                <input type="text" class="form-control" id="produit" name="produit" required>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="montant" class="form-label">Montant *</label>
                                        <input type="number" step="0.01" class="form-control" id="montant" name="montant" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="devise" class="form-label">Devise *</label>
                                        <select class="form-select" id="devise" name="devise" required>
                                            <option value="FCFA">FCFA</option>
                                            <option value="EUR">EUR</option>
                                            <option value="USD">USD</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="date_demande" class="form-label">Date *</label>
                                <input type="date" class="form-control" id="date_demande" name="date_demande" value="{{ date('Y-m-d') }}" required>
                            </div>

                            <button type="submit" class="btn btn-primary">Tester l'ajout</button>
                        </form>

                        <hr class="my-4">

                        <h5>Liste des achats existants :</h5>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>N°</th>
                                        <th>Produit</th>
                                        <th>Fournisseur</th>
                                        <th>Montant</th>
                                        <th>Date</th>
                                        <th>Statut</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($achats as $achat)
                                        <tr>
                                            <td>{{ $achat->numero }}</td>
                                            <td>{{ $achat->fournisseur }}</td>
                                            <td>{{ $achat->fournisseur_rel->nom ?? 'N/A' }}</td>
                                            <td>{{ $achat->montant }} {{ $achat->devise }}</td>
                                            <td>{{ $achat->date }}</td>
                                            <td>{{ $achat->statut }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center">Aucun achat trouvé</td>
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

    <script>
        document.getElementById('achatForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            fetch('{{ route("test.achat.store") }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showAlert('success', data.message);
                    this.reset();
                    // Recharger la page pour voir le nouvel achat
                    setTimeout(() => location.reload(), 1000);
                } else {
                    showAlert('danger', data.message);
                }
            })
            .catch(error => {
                showAlert('danger', 'Erreur: ' + error.message);
            });
        });

        function showAlert(type, message) {
            const alertContainer = document.getElementById('alert-container');
            alertContainer.innerHTML = `
                <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            `;
        }
    </script>
</body>
</html>
