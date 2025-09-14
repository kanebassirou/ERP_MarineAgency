@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
    <h1 class="text-2xl font-bold mb-4">
        <i class="bi bi-pie-chart me-2"></i>Bilan Simplifié
    </h1>

    <!-- Filtres -->
    <form method="get" class="grid grid-cols-1 md:grid-cols-3 gap-2 mb-4">
        <input type="date" name="au" value="{{ request('au', now()->format('Y-m-d')) }}" class="border rounded p-2" placeholder="Au" />
        <a href="{{ route('comptabilite.export.bilan-excel', request()->query()) }}" class="inline-flex items-center justify-center gap-2 bg-green-600 text-white rounded p-2 hover:bg-green-500 focus:outline-none focus:ring-2 focus:ring-green-500 transition">
            <i class="bi bi-file-earmark-excel"></i>Excel
        </a>
        <button class="bg-blue-600 text-white rounded p-2">
            <i class="bi bi-calculator me-1"></i>Générer Bilan
        </button>
    </form>

    <!-- Bilan -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- ACTIF -->
        <div class="bg-white shadow rounded p-4">
            <h2 class="text-xl font-bold mb-4 text-blue-600 border-b pb-2">ACTIF</h2>

            <div class="space-y-3">
                <div class="flex justify-between items-center">
                    <span>Créances clients (411000)</span>
                    <span class="font-semibold">{{ number_format($bilan['actif']['clients'], 2, ',', ' ') }} FCFA</span>
                </div>

                <div class="flex justify-between items-center">
                    <span>Disponibilités banque (512000)</span>
                    <span class="font-semibold">{{ number_format($bilan['actif']['banque'], 2, ',', ' ') }} FCFA</span>
                </div>

                <hr class="my-3">

                <div class="flex justify-between items-center text-lg font-bold text-blue-600 border-t pt-2">
                    <span>TOTAL ACTIF</span>
                    <span>{{ number_format($bilan['actif']['total_actif'], 2, ',', ' ') }} FCFA</span>
                </div>
            </div>
        </div>

        <!-- PASSIF -->
        <div class="bg-white shadow rounded p-4">
            <h2 class="text-xl font-bold mb-4 text-red-600 border-b pb-2">PASSIF</h2>

            <div class="space-y-3">
                <div class="flex justify-between items-center">
                    <span>Dettes fournisseurs (401000)</span>
                    <span class="font-semibold">{{ number_format($bilan['passif']['fournisseurs'], 2, ',', ' ') }} FCFA</span>
                </div>

                <div class="flex justify-between items-center">
                    <span class="{{ $bilan['passif']['resultat'] >= 0 ? 'text-green-600' : 'text-red-600' }}">
                        Résultat de l'exercice
                        @if($bilan['passif']['resultat'] >= 0)
                            <small>(Bénéfice)</small>
                        @else
                            <small>(Perte)</small>
                        @endif
                    </span>
                    <span class="font-semibold {{ $bilan['passif']['resultat'] >= 0 ? 'text-green-600' : 'text-red-600' }}">
                        {{ number_format($bilan['passif']['resultat'], 2, ',', ' ') }} FCFA
                    </span>
                </div>

                <hr class="my-3">

                <div class="flex justify-between items-center text-lg font-bold text-red-600 border-t pt-2">
                    <span>TOTAL PASSIF</span>
                    <span>{{ number_format($bilan['passif']['total_passif'], 2, ',', ' ') }} FCFA</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Équilibre du bilan -->
    <div class="mt-6 p-4 {{ $bilan['actif']['total_actif'] == $bilan['passif']['total_passif'] ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }} rounded">
        <div class="text-center">
            <h3 class="font-bold text-lg">Vérification de l'équilibre</h3>
            @if($bilan['actif']['total_actif'] == $bilan['passif']['total_passif'])
                <p class="text-xl">✅ Bilan équilibré</p>
                <p>Total Actif = Total Passif = {{ number_format($bilan['actif']['total_actif'], 2, ',', ' ') }} FCFA</p>
            @else
                <p class="text-xl">❌ Bilan déséquilibré</p>
                <p>Écart: {{ number_format(abs($bilan['actif']['total_actif'] - $bilan['passif']['total_passif']), 2, ',', ' ') }} FCFA</p>
            @endif
        </div>
    </div>

    <!-- Aide à la lecture -->
    <div class="mt-6 bg-gray-100 p-4 rounded">
        <h3 class="font-bold mb-2">📊 Aide à la lecture</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
            <div>
                <strong>ACTIF</strong> (Ce que l'entreprise possède)
                <ul class="list-disc list-inside mt-1">
                    <li><strong>Créances clients:</strong> Argent dû par les clients</li>
                    <li><strong>Banque:</strong> Liquidités disponibles</li>
                </ul>
            </div>
            <div>
                <strong>PASSIF</strong> (Ce que l'entreprise doit)
                <ul class="list-disc list-inside mt-1">
                    <li><strong>Dettes fournisseurs:</strong> Argent dû aux fournisseurs</li>
                    <li><strong>Résultat:</strong> Bénéfice ou perte de l'exercice</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
