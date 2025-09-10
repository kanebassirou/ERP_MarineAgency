@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
    <h1 class="text-2xl font-bold mb-4">
        <i class="bi bi-journal me-2"></i>Journal Général
    </h1>

    <!-- Filtres -->
    <form method="get" class="grid grid-cols-1 md:grid-cols-4 gap-2 mb-4">
        <select name="journal_id" class="border rounded p-2">
            <option value="">Tous les journaux</option>
            @foreach($journaux as $j)
                <option value="{{ $j->id }}" @selected(request('journal_id')==$j->id)>{{ $j->code }} - {{ $j->intitule }}</option>
            @endforeach
        </select>
        <input type="date" name="du" value="{{ request('du') }}" class="border rounded p-2" placeholder="Du" />
        <input type="date" name="au" value="{{ request('au') }}" class="border rounded p-2" placeholder="Au" />
        <button class="bg-blue-600 text-white rounded p-2">
            <i class="bi bi-search me-1"></i>Filtrer
        </button>
    </form>

    <!-- Tableau des écritures -->
    <div class="overflow-x-auto bg-white shadow rounded">
        <table class="min-w-full text-sm">
            <thead>
                <tr class="bg-gray-100 text-left">
                    <th class="p-2">Date</th>
                    <th class="p-2">Journal</th>
                    <th class="p-2">Référence</th>
                    <th class="p-2">Compte Débit</th>
                    <th class="p-2">Compte Crédit</th>
                    <th class="p-2 text-right">Montant</th>
                    <th class="p-2">Libellé</th>
                </tr>
            </thead>
            <tbody>
            @php $total = 0; @endphp
            @forelse($ecritures as $e)
                @php $total += $e->montant; @endphp
                <tr class="border-t">
                    <td class="p-2">{{ $e->date_ecriture?->format('d/m/Y') }}</td>
                    <td class="p-2">
                        <span class="badge bg-secondary">{{ $e->journal?->code }}</span>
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
                        {{ number_format($e->montant, 2, ',', ' ') }} €
                    </td>
                    <td class="p-2">{{ $e->description }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="p-4 text-center text-gray-500">Aucune écriture</td></tr>
            @endforelse
            </tbody>
            @if($ecritures->count() > 0)
            <tfoot>
                <tr class="bg-gray-100 font-semibold border-t-2">
                    <td colspan="5" class="p-2">TOTAL DE LA PAGE</td>
                    <td class="p-2 text-right">{{ number_format($total, 2, ',', ' ') }} €</td>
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
            <p class="text-2xl font-bold text-blue-600">{{ number_format($totaux['debit'], 2, ',', ' ') }} €</p>
        </div>
        <div class="bg-red-100 p-4 rounded">
            <h3 class="font-semibold text-red-800">Mouvements Crédit</h3>
            <p class="text-2xl font-bold text-red-600">{{ number_format($totaux['credit'], 2, ',', ' ') }} €</p>
        </div>
    </div>
    @endif
</div>
@endsection
