@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Comptabilité</h1>

        <!-- Menu des états comptables -->
        <div class="flex gap-2">
            <a href="{{ route('comptabilite.grand-livre') }}" class="bg-blue-100 text-blue-600 px-3 py-1 rounded text-sm hover:bg-blue-200">
                <i class="bi bi-book me-1"></i>Grand Livre
            </a>
            <a href="{{ route('comptabilite.balance') }}" class="bg-green-100 text-green-600 px-3 py-1 rounded text-sm hover:bg-green-200">
                <i class="bi bi-scale me-1"></i>Balance
            </a>
            <a href="{{ route('comptabilite.journal-general') }}" class="bg-purple-100 text-purple-600 px-3 py-1 rounded text-sm hover:bg-purple-200">
                <i class="bi bi-journal me-1"></i>Journal
            </a>
            <a href="{{ route('comptabilite.bilan') }}" class="bg-orange-100 text-orange-600 px-3 py-1 rounded text-sm hover:bg-orange-200">
                <i class="bi bi-pie-chart me-1"></i>Bilan
            </a>
            <a href="{{ route('comptabilite.compte-resultat') }}" class="bg-red-100 text-red-600 px-3 py-1 rounded text-sm hover:bg-red-200">
                <i class="bi bi-graph-up me-1"></i>Résultat
            </a>
        </div>
    </div>

    <!-- Tableau de bord comptable -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-blue-100 p-4 rounded">
            <h3 class="font-semibold text-blue-800">Écritures ce mois</h3>
            <p class="text-2xl font-bold text-blue-600">{{ App\Models\EcritureComptable::whereMonth('date_ecriture', now()->month)->count() }}</p>
        </div>
        <div class="bg-green-100 p-4 rounded">
            <h3 class="font-semibold text-green-800">CA du mois</h3>
            <p class="text-2xl font-bold text-green-600">
                {{ number_format(App\Models\EcritureComptable::whereMonth('date_ecriture', now()->month)
                    ->where('compte_credit_id', App\Models\CompteComptable::where('code', '706000')->first()?->id)
                    ->sum('montant'), 0, ',', ' ') }} FCFA
            </p>
        </div>
        <div class="bg-orange-100 p-4 rounded">
            <h3 class="font-semibold text-orange-800">Charges du mois</h3>
            <p class="text-2xl font-bold text-orange-600">
                {{ number_format(App\Models\EcritureComptable::whereMonth('date_ecriture', now()->month)
                    ->where('compte_debit_id', App\Models\CompteComptable::where('code', '606000')->first()?->id)
                    ->sum('montant'), 0, ',', ' ') }} FCFA
            </p>
        </div>
        <div class="bg-purple-100 p-4 rounded">
            <h3 class="font-semibold text-purple-800">Trésorerie</h3>
            <p class="text-2xl font-bold text-purple-600">
                {{ number_format(App\Models\EcritureComptable::where('compte_debit_id', App\Models\CompteComptable::where('code', '512000')->first()?->id)->sum('montant') -
                    App\Models\EcritureComptable::where('compte_credit_id', App\Models\CompteComptable::where('code', '512000')->first()?->id)->sum('montant'), 0, ',', ' ') }} FCFA
            </p>
        </div>
    </div>

    <h2 class="text-xl font-semibold mb-4">Écritures comptables récentes</h2>

    <form method="get" class="grid grid-cols-1 md:grid-cols-5 gap-2 mb-4">
        <select name="journal" class="border rounded p-2">
            <option value="">Tous journaux</option>
            @foreach($journaux as $j)
                <option value="{{ $j->code }}" @selected(request('journal')===$j->code)>{{ $j->code }} - {{ $j->intitule }}</option>
            @endforeach
        </select>
        <input type="date" name="du" value="{{ request('du') }}" class="border rounded p-2" />
        <input type="date" name="au" value="{{ request('au') }}" class="border rounded p-2" />
        <input type="text" name="reference" placeholder="Référence" value="{{ request('reference') }}" class="border rounded p-2" />
        <button class="bg-blue-600 text-white rounded p-2">Filtrer</button>
    </form>

    <div class="overflow-x-auto bg-white shadow rounded">
        <table class="min-w-full text-sm">
            <thead>
                <tr class="bg-gray-100 text-left">
                    <th class="p-2">Date</th>
                    <th class="p-2">Journal</th>
                    <th class="p-2">Référence</th>
                    <th class="p-2">Débit</th>
                    <th class="p-2">Crédit</th>
                    <th class="p-2">Montant</th>
                    <th class="p-2">Libellé</th>
                </tr>
            </thead>
            <tbody>
            @forelse($ecritures as $e)
                <tr class="border-t">
                    <td class="p-2">{{ $e->date_ecriture?->format('d/m/Y') }}</td>
                    <td class="p-2">{{ $e->journal?->code }}</td>
                    <td class="p-2">{{ $e->reference }}</td>
                    <td class="p-2">{{ $e->compteDebit?->code }} - {{ $e->compteDebit?->intitule }}</td>
                    <td class="p-2">{{ $e->compteCredit?->code }} - {{ $e->compteCredit?->intitule }}</td>
                    <td class="p-2">{{ number_format($e->montant, 2, ',', ' ') }}</td>
                    <td class="p-2">{{ $e->description }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="p-4 text-center text-gray-500">Aucune écriture</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $ecritures->links('custom.pagination') }}</div>
</div>
@endsection
