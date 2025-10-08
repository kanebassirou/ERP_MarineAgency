@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
    <h1 class="text-2xl font-bold mb-4">
        <i class="bi bi-graph-up me-2"></i>Compte de Résultat
    </h1>

    <!-- Barre d'actions / Filtres -->
    <form method="get" class="relative bg-white/70 backdrop-blur shadow-sm border rounded-lg p-3 mb-6" aria-label="Filtres compte de résultat">
        <div class="flex flex-col md:flex-row md:items-end gap-3">
            <div class="flex-1 min-w-[180px]">
                <label for="du" class="block text-xs font-semibold text-gray-600 tracking-wide mb-1">Période - Du</label>
                <input id="du" type="date" name="du" value="{{ request('du', now()->startOfYear()->format('Y-m-d')) }}" class="w-full border rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500" />
            </div>
            <div class="flex-1 min-w-[180px]">
                <label for="au" class="block text-xs font-semibold text-gray-600 tracking-wide mb-1">Au</label>
                <input id="au" type="date" name="au" value="{{ request('au', now()->format('Y-m-d')) }}" class="w-full border rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500" />
            </div>
            <div class="flex items-center gap-3 md:ms-auto">
                <a href="{{ route('comptabilite.compte-resultat') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-md text-sm font-medium bg-gray-100 text-gray-700 hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-offset-1 focus:ring-gray-400 transition" aria-label="Réinitialiser les filtres">
                    <i class="bi bi-arrow-counterclockwise"></i><span class="hidden sm:inline">Réinitialiser</span>
                </a>
                <a href="{{ route('comptabilite.export.compte-resultat-excel', request()->query()) }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-md text-sm font-medium bg-green-600 text-white hover:bg-green-500 focus:outline-none focus:ring-2 focus:ring-offset-1 focus:ring-green-500 transition" aria-label="Exporter en Excel">
                    <i class="bi bi-file-earmark-excel"></i><span class="hidden sm:inline">Excel</span>
                </a>
                <button class="group inline-flex items-center gap-2 px-5 py-2.5 rounded-md text-sm font-semibold bg-gradient-to-r from-blue-600 to-indigo-600 text-white shadow-lg shadow-blue-600/30 hover:from-blue-500 hover:to-indigo-500 focus:outline-none focus:ring-2 focus:ring-offset-1 focus:ring-blue-500 transition active:scale-[.98]" aria-label="Générer le compte de résultat">
                    <i class="bi bi-calculator"></i>
                    <span>Générer</span>
                </button>
            </div>
        </div>
        <!-- Ligne décorative -->
        <div class="absolute -bottom-2 left-3 right-3 h-1 bg-gradient-to-r from-blue-500 via-indigo-500 to-purple-500 rounded-full opacity-60"></div>
    </form>

    <!-- Compte de Résultat -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- CHARGES -->
        <div class="bg-white shadow rounded p-4">
            <h2 class="text-xl font-bold mb-4 text-red-600 border-b pb-2">CHARGES</h2>

            <div class="space-y-3">
                <div class="flex justify-between items-center">
                    <span class="flex items-center gap-2">
                        <i class="bi bi-cart text-red-500"></i>
                        Achats (606000)
                    </span>
                    <span class="font-semibold text-red-600">{{ number_format($compteResultat['charges']['achats'] ?? 0, 2, ',', ' ') }} FCFA</span>
                </div>

                <div class="flex justify-between items-center">
                    <span class="flex items-center gap-2">
                        <i class="bi bi-receipt-cutoff text-orange-500"></i>
                        Frais divers (625000)
                    </span>
                    <span class="font-semibold text-red-600">{{ number_format($compteResultat['charges']['frais_divers'] ?? 0, 2, ',', ' ') }} FCFA</span>
                </div>

                <div class="flex justify-between items-center">
                    <span class="flex items-center gap-2">
                        <i class="bi bi-people text-blue-500"></i>
                        Salaires (641000)
                    </span>
                    <span class="font-semibold text-red-600">{{ number_format($compteResultat['charges']['salaires'] ?? 0, 2, ',', ' ') }} FCFA</span>
                </div>

                <div class="flex justify-between items-center">
                    <span class="flex items-center gap-2">
                        <i class="bi bi-shield-check text-purple-500"></i>
                        Charges sociales (645000)
                    </span>
                    <span class="font-semibold text-red-600">{{ number_format($compteResultat['charges']['charges_sociales'] ?? 0, 2, ',', ' ') }} FCFA</span>
                </div>

                <hr class="my-3">

                <div class="flex justify-between items-center text-lg font-bold text-red-600 border-t pt-2">
                    <span>TOTAL CHARGES</span>
                    <span>{{ number_format($compteResultat['charges']['total_charges'], 2, ',', ' ') }} FCFA</span>
                </div>
            </div>
        </div>

        <!-- PRODUITS -->
        <div class="bg-white shadow rounded p-4">
            <h2 class="text-xl font-bold mb-4 text-green-600 border-b pb-2">PRODUITS</h2>

            <div class="space-y-3">
                <div class="flex justify-between items-center">
                    <span class="flex items-center gap-2">
                        <i class="bi bi-cart-check text-green-500"></i>
                        Ventes (706000)
                    </span>
                    <span class="font-semibold text-green-600">{{ number_format($compteResultat['produits']['ventes'] ?? 0, 2, ',', ' ') }} FCFA</span>
                </div>

                <div class="flex justify-between items-center">
                    <span class="flex items-center gap-2">
                        <i class="bi bi-briefcase text-teal-500"></i>
                        Prestations (707000)
                    </span>
                    <span class="font-semibold text-green-600">{{ number_format($compteResultat['produits']['prestations'] ?? 0, 2, ',', ' ') }} FCFA</span>
                </div>

                <hr class="my-3">

                <div class="flex justify-between items-center text-lg font-bold text-green-600 border-t pt-2">
                    <span>TOTAL PRODUITS</span>
                    <span>{{ number_format($compteResultat['produits']['total_produits'], 2, ',', ' ') }} FCFA</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Résultat -->
    <div class="mt-8 relative overflow-hidden rounded-xl {{ $compteResultat['resultat'] >= 0 ? 'bg-gradient-to-br from-emerald-50 via-white to-emerald-100' : 'bg-gradient-to-br from-rose-50 via-white to-rose-100' }} shadow ring-1 ring-black/5">
        <div class="absolute inset-0 pointer-events-none opacity-40 bg-[radial-gradient(circle_at_20%_20%,rgba(59,130,246,.25),transparent_60%),radial-gradient(circle_at_80%_30%,rgba(99,102,241,.25),transparent_55%)]"></div>
        <div class="relative p-6 md:p-8 text-center">
            <h2 class="text-xs tracking-[0.25em] font-bold mb-4 {{ $compteResultat['resultat'] >= 0 ? 'text-emerald-700' : 'text-rose-700' }}">RÉSULTAT NET</h2>
            <p class="text-5xl font-extrabold tabular-nums mb-2 {{ $compteResultat['resultat'] >= 0 ? 'text-emerald-600 drop-shadow-sm' : 'text-rose-600 drop-shadow-sm' }}">
                {{ number_format($compteResultat['resultat'], 2, ',', ' ') }} <span class="text-xl font-semibold">FCFA</span>
            </p>
            <p class="mt-2 text-base font-medium {{ $compteResultat['resultat'] >= 0 ? 'text-emerald-800' : 'text-rose-800' }}">
                @if($compteResultat['resultat'] >= 0)
                    Bénéfice - Entreprise rentable
                @else
                    Perte - Amélioration nécessaire
                @endif
            </p>
        </div>
    </div>

    <!-- Détail du calcul -->
    <div class="mt-8 bg-white shadow-sm ring-1 ring-black/5 rounded-lg p-5">
        <h3 class="font-semibold mb-4 text-gray-700 flex items-center gap-2"><i class="bi bi-bar-chart"></i> Détail du calcul</h3>
        <div class="space-y-2 text-sm">
            <div class="flex justify-between">
                <span class="text-gray-600">Total Produits</span>
                <span class="font-semibold text-green-600">+ {{ number_format($compteResultat['produits']['total_produits'], 2, ',', ' ') }} FCFA</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-600">Total Charges</span>
                <span class="font-semibold text-red-600">- {{ number_format($compteResultat['charges']['total_charges'], 2, ',', ' ') }} FCFA</span>
            </div>
            <div class="h-2 bg-gradient-to-r from-green-500 via-indigo-400 to-pink-400 rounded-full my-3 opacity-30"></div>
            <div class="flex justify-between text-base font-bold">
                <span>Résultat Net</span>
                <span class="{{ $compteResultat['resultat'] >= 0 ? 'text-green-600' : 'text-red-600' }}">
                    = {{ number_format($compteResultat['resultat'], 2, ',', ' ') }} FCFA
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
                <p class="text-lg">{{ number_format($compteResultat['produits']['total_produits'], 0, ',', ' ') }} FCFA</p>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
