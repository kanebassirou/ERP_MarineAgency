@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
    <h1 class="text-2xl font-bold mb-4">
        <i class="bi bi-journal me-2"></i>Journal Général
    </h1>

    <!-- Filtres modernes -->
    <form method="get" class="bg-white/80 backdrop-blur border rounded-lg p-3 mb-6 shadow-sm" aria-label="Filtres journal général">
        <div class="grid grid-cols-1 md:grid-cols-5 gap-3">
            <div class="md:col-span-2">
                <label for="journal_id" class="block text-xs font-semibold text-gray-600 mb-1">Journal</label>
                <select id="journal_id" name="journal_id" class="w-full border rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Tous les journaux</option>
                    @foreach($journaux as $j)
                        <option value="{{ $j->id }}" @selected(request('journal_id')==$j->id)>{{ $j->code }} - {{ $j->intitule }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="du" class="block text-xs font-semibold text-gray-600 mb-1">Du</label>
                <input id="du" type="date" name="du" value="{{ request('du') }}" class="w-full border rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500" />
            </div>
            <div>
                <label for="au" class="block text-xs font-semibold text-gray-600 mb-1">Au</label>
                <input id="au" type="date" name="au" value="{{ request('au') }}" class="w-full border rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500" />
            </div>
            <div class="flex md:items-end">
                <div class="flex w-full gap-2">
                    <a href="{{ route('comptabilite.journal-general') }}" class="inline-flex justify-center items-center gap-2 px-4 py-2 rounded-md text-sm font-medium bg-gray-100 text-gray-700 hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-offset-1 focus:ring-gray-400 transition" aria-label="Réinitialiser filtres">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                    <a href="{{ route('comptabilite.export.journal-excel', request()->query()) }}" class="inline-flex justify-center items-center gap-2 px-4 py-2 rounded-md text-sm font-medium bg-green-600 text-white hover:bg-green-500 focus:outline-none focus:ring-2 focus:ring-offset-1 focus:ring-green-500 transition" aria-label="Exporter en Excel">
                        <i class="bi bi-file-earmark-excel"></i>
                    </a>
                    <button class="group flex-1 inline-flex justify-center items-center gap-2 px-4 py-2 rounded-md text-sm font-semibold bg-gradient-to-r from-blue-600 to-indigo-600 text-white shadow-md shadow-blue-600/30 hover:from-blue-500 hover:to-indigo-500 focus:outline-none focus:ring-2 focus:ring-offset-1 focus:ring-blue-500 transition active:scale-[.98]" aria-label="Filtrer les écritures">
                        <i class="bi bi-search"></i>
                        <span>Filtrer</span>
                    </button>
                </div>
            </div>
        </div>
    </form>

    <!-- Tableau des écritures -->
    <div class="overflow-x-auto bg-white shadow rounded ring-1 ring-black/5">
        <table class="min-w-full text-sm">
            <thead class="sticky top-0 z-10">
                <tr class="bg-gradient-to-r from-slate-100 to-slate-50 text-left">
                    <th class="p-2 font-semibold text-gray-700">Date</th>
                    <th class="p-2 font-semibold text-gray-700">Journal</th>
                    <th class="p-2 font-semibold text-gray-700">Référence</th>
                    <th class="p-2 font-semibold text-gray-700">Compte Débit</th>
                    <th class="p-2 font-semibold text-gray-700">Compte Crédit</th>
                    <th class="p-2 text-right font-semibold text-gray-700">Montant</th>
                    <th class="p-2 font-semibold text-gray-700">Libellé</th>
                </tr>
            </thead>
            <tbody>
            @php $total = 0; @endphp
            @forelse($ecritures as $e)
                @php $total += $e->montant; @endphp
                <tr class="border-t hover:bg-blue-50/60 transition">
                    <td class="p-2">{{ $e->date_ecriture?->format('d/m/Y') }}</td>
                    <td class="p-2">
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-slate-200 text-slate-700">{{ $e->journal?->code }}</span>
                    </td>
                    <td class="p-2">{{ $e->reference }}</td>
                    <td class="p-2">
                        <div class="text-blue-600">
                            {{ $e->compteDebit?->code }} - {{ $e->compteDebit?->intitule }}
                        </div>
                    </td>
                    <td class="p-2">
                        <div class="text-red-600">
                            {{ $e->compteCredit?->code }} - {{ $e->compteCredit?->intitule }}
                        </div>
                    </td>
                    <td class="p-2 text-right font-semibold">
                        {{ number_format($e->montant, 2, ',', ' ') }} FCFA
                    </td>
                    <td class="p-2">{{ $e->description }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="p-4 text-center text-gray-500">Aucune écriture</td></tr>
            @endforelse
            </tbody>
            @if($ecritures->count() > 0)
            <tfoot>
                <tr class="bg-slate-100 font-semibold border-t-2">
                    <td colspan="5" class="p-2 text-gray-700">TOTAL PAGE</td>
                    <td class="p-2 text-right text-gray-900">{{ number_format($total, 2, ',', ' ') }} FCFA</td>
                    <td class="p-2"></td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">{{ $ecritures->links('custom.pagination') }}</div>

    <!-- Statistiques -->
    @if(isset($totaux))
    <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="bg-blue-100 p-4 rounded">
            <h3 class="font-semibold text-blue-800">Mouvements Débit</h3>
            <p class="text-2xl font-bold text-blue-600">{{ number_format($totaux['debit'], 2, ',', ' ') }} FCFA</p>
        </div>
        <div class="bg-red-100 p-4 rounded">
            <h3 class="font-semibold text-red-800">Mouvements Crédit</h3>
            <p class="text-2xl font-bold text-red-600">{{ number_format($totaux['credit'], 2, ',', ' ') }} FCFA</p>
        </div>
    </div>
    @endif
</div>
@endsection
