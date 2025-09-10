@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
    <h1 class="text-2xl font-bold mb-4">
        <i class="bi bi-graph-up me-2"></i>Compte de Résultat
    </h1>

    <!-- Filtres -->
    <form method="get" class="grid grid-cols-1 md:grid-cols-3 gap-2 mb-4">
        <input type="date" name="du" value="{{ request('du', now()->startOfYear()->format('Y-m-d')) }}" class="border rounded p-2" placeholder="Du" />
        <input type="date" name="au" value="{{ request('au', now()->format('Y-m-d')) }}" class="border rounded p-2" placeholder="Au" />
        <button class="bg-blue-600 text-white rounded p-2">
            <i class="bi bi-calculator me-1"></i>Générer Résultat
        </button>
    </form>

    <!-- Compte de Résultat -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- CHARGES -->
        <div class="bg-white shadow rounded p-4">
            <h2 class="text-xl font-bold mb-4 text-red-600 border-b pb-2">CHARGES</h2>

            <div class="space-y-3">
                <div class="flex justify-between items-center">
                    <span>Achats et charges (606000)</span>
                    <span class="font-semibold text-red-600">{{ number_format($compteResultat['charges']['achats'], 2, ',', ' ') }} €</span>
                </div>

                <!-- Espace pour futures charges -->
                <div class="flex justify-between items-center text-gray-400">
                    <span>Autres charges</span>
                    <span class="font-semibold">0,00 €</span>
                </div>

                <hr class="my-3">

                <div class="flex justify-between items-center text-lg font-bold text-red-600 border-t pt-2">
                    <span>TOTAL CHARGES</span>
                    <span>{{ number_format($compteResultat['charges']['total_charges'], 2, ',', ' ') }} €</span>
                </div>
            </div>
        </div>

        <!-- PRODUITS -->
        <div class="bg-white shadow rounded p-4">
            <h2 class="text-xl font-bold mb-4 text-green-600 border-b pb-2">PRODUITS</h2>

            <div class="space-y-3">
                <div class="flex justify-between items-center">
                    <span>Ventes (706000)</span>
                    <span class="font-semibold text-green-600">{{ number_format($compteResultat['produits']['ventes'], 2, ',', ' ') }} €</span>
                </div>

                <!-- Espace pour futurs produits -->
                <div class="flex justify-between items-center text-gray-400">
                    <span>Autres produits</span>
                    <span class="font-semibold">0,00 €</span>
                </div>

                <hr class="my-3">

                <div class="flex justify-between items-center text-lg font-bold text-green-600 border-t pt-2">
                    <span>TOTAL PRODUITS</span>
                    <span>{{ number_format($compteResultat['produits']['total_produits'], 2, ',', ' ') }} €</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Résultat -->
    <div class="mt-6 p-6 text-center {{ $compteResultat['resultat'] >= 0 ? 'bg-green-100' : 'bg-red-100' }} rounded">
        <h2 class="text-2xl font-bold mb-2 {{ $compteResultat['resultat'] >= 0 ? 'text-green-800' : 'text-red-800' }}">
            RÉSULTAT NET
        </h2>
        <p class="text-4xl font-bold {{ $compteResultat['resultat'] >= 0 ? 'text-green-600' : 'text-red-600' }}">
            {{ number_format($compteResultat['resultat'], 2, ',', ' ') }} €
        </p>
        <p class="mt-2 text-lg {{ $compteResultat['resultat'] >= 0 ? 'text-green-700' : 'text-red-700' }}">
            @if($compteResultat['resultat'] >= 0)
                🎉 Bénéfice - L'entreprise est rentable
            @else
                ⚠️ Perte - L'entreprise doit améliorer sa rentabilité
            @endif
        </p>
    </div>

    <!-- Détail du calcul -->
    <div class="mt-6 bg-gray-100 p-4 rounded">
        <h3 class="font-bold mb-3">📊 Détail du calcul</h3>
        <div class="space-y-2 text-sm">
            <div class="flex justify-between">
                <span>Total des Produits</span>
                <span class="font-semibold text-green-600">+ {{ number_format($compteResultat['produits']['total_produits'], 2, ',', ' ') }} €</span>
            </div>
            <div class="flex justify-between">
                <span>Total des Charges</span>
                <span class="font-semibold text-red-600">- {{ number_format($compteResultat['charges']['total_charges'], 2, ',', ' ') }} €</span>
            </div>
            <hr>
            <div class="flex justify-between text-lg font-bold">
                <span>Résultat Net</span>
                <span class="{{ $compteResultat['resultat'] >= 0 ? 'text-green-600' : 'text-red-600' }}">
                    = {{ number_format($compteResultat['resultat'], 2, ',', ' ') }} €
                </span>
            </div>
        </div>
    </div>

    <!-- Ratios et indicateurs -->
    @if($compteResultat['produits']['total_produits'] > 0)
    <div class="mt-6 bg-blue-50 p-4 rounded">
        <h3 class="font-bold mb-3 text-blue-800">📈 Ratios de Performance</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
            <div class="text-center">
                <p class="font-semibold text-blue-600">Marge Brute</p>
                <p class="text-lg">{{ number_format(($compteResultat['resultat'] / $compteResultat['produits']['total_produits']) * 100, 1) }}%</p>
            </div>
            <div class="text-center">
                <p class="font-semibold text-blue-600">Taux de Charges</p>
                <p class="text-lg">{{ number_format(($compteResultat['charges']['total_charges'] / $compteResultat['produits']['total_produits']) * 100, 1) }}%</p>
            </div>
            <div class="text-center">
                <p class="font-semibold text-blue-600">CA Période</p>
                <p class="text-lg">{{ number_format($compteResultat['produits']['total_produits'], 0, ',', ' ') }} €</p>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
