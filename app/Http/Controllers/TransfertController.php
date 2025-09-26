<?php

namespace App\Http\Controllers;

use App\Models\Transfert;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class TransfertController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->input('date');
        $start = $request->input('start');
        $end = $request->input('end');

        if (!$date && !$start && !$end) {
            $date = Carbon::today()->toDateString();
        }

        $query = Transfert::query();
        if ($start && $end) {
            $query->between($start, $end);
        } elseif ($date) {
            $query->forDay($date);
        }
        $query->orderBy('id', 'desc');
    $transferts = $query->paginate(25)->appends($request->query());

        $statsQuery = Transfert::selectRaw(
            "type, SUM(montant) as total_montant, SUM(commission) as total_commission"
        );
        if ($start && $end) {
            $statsQuery->between($start, $end);
        } elseif ($date) {
            $statsQuery->forDay($date);
        }
        $stats = $statsQuery->groupBy('type')->get()->keyBy('type');

        $totalCommissionQuery = Transfert::query();
        $totalMontantQuery = Transfert::query();
        if ($start && $end) {
            $totalCommissionQuery->between($start, $end);
            $totalMontantQuery->between($start, $end);
        } elseif ($date) {
            $totalCommissionQuery->forDay($date);
            $totalMontantQuery->forDay($date);
        }

        $totalCommission = $totalCommissionQuery->sum('commission');
        $totalMontant = $totalMontantQuery->sum('montant');

        return view('transferts.index', [
            'date' => $date,
            'start' => $start,
            'end' => $end,
            'transferts' => $transferts,
            'stats' => $stats,
            'totalCommission' => $totalCommission,
            'totalMontant' => $totalMontant,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'date' => ['required', 'date'],
            'type' => ['required', 'in:envoie,retrait,apport'],
            'categorie' => ['required', 'in:flooz,tmoney,credit'],
            'montant' => ['required', 'numeric', 'min:0'],
            'commission' => ['nullable', 'numeric', 'min:0'],
            'numero' => ['nullable', 'string', 'max:50'],
            'solde' => ['nullable', 'numeric'],
            'notes' => ['nullable', 'string'],
        ]);

        $validated['commission'] = $validated['commission'] ?? 0;

        Transfert::create($validated);

        return back()->with('success', 'Transfert enregistré.');
    }

    public function update(Request $request, Transfert $transfert)
    {
        $validated = $request->validate([
            'date' => ['required', 'date'],
            'type' => ['required', 'in:envoie,retrait,apport'],
            'categorie' => ['required', 'in:flooz,tmoney,credit'],
            'montant' => ['required', 'numeric', 'min:0'],
            'commission' => ['nullable', 'numeric', 'min:0'],
            'numero' => ['nullable', 'string', 'max:50'],
            'solde' => ['nullable', 'numeric'],
            'notes' => ['nullable', 'string'],
        ]);

        $validated['commission'] = $validated['commission'] ?? 0;

        $transfert->update($validated);

        return back()->with('success', 'Transfert mis à jour.');
    }

    public function destroy(Transfert $transfert)
    {
        $transfert->delete();
        return back()->with('success', 'Transfert supprimé.');
    }

    public function print(Request $request)
    {
        $date = $request->input('date');
        $start = $request->input('start');
        $end = $request->input('end');

        $listQuery = Transfert::query();
        $aggQuery = Transfert::selectRaw("type, SUM(montant) as total_montant, SUM(commission) as total_commission");
        $sumCommission = Transfert::query();
        $sumMontant = Transfert::query();

        if ($start && $end) {
            $listQuery->between($start, $end);
            $aggQuery->between($start, $end);
            $sumCommission->between($start, $end);
            $sumMontant->between($start, $end);
        } else {
            $date = $date ?: Carbon::today()->toDateString();
            $listQuery->forDay($date);
            $aggQuery->forDay($date);
            $sumCommission->forDay($date);
            $sumMontant->forDay($date);
        }

        $transferts = $listQuery->orderBy('id')->get();
        $stats = $aggQuery->groupBy('type')->get()->keyBy('type');
        $totalCommission = $sumCommission->sum('commission');
        $totalMontant = $sumMontant->sum('montant');

        return view('transferts.print', compact('date', 'start', 'end', 'transferts', 'stats', 'totalCommission', 'totalMontant'));
    }

    public function pdf(Request $request)
    {
        $date = $request->input('date');
        $start = $request->input('start');
        $end = $request->input('end');

        $listQuery = Transfert::query();
        $aggQuery = Transfert::selectRaw("type, SUM(montant) as total_montant, SUM(commission) as total_commission");
        $sumCommission = Transfert::query();
        $sumMontant = Transfert::query();

        if ($start && $end) {
            $listQuery->between($start, $end);
            $aggQuery->between($start, $end);
            $sumCommission->between($start, $end);
            $sumMontant->between($start, $end);
        } else {
            $date = $date ?: Carbon::today()->toDateString();
            $listQuery->forDay($date);
            $aggQuery->forDay($date);
            $sumCommission->forDay($date);
            $sumMontant->forDay($date);
        }

        $transferts = $listQuery->orderBy('id')->get();
        $stats = $aggQuery->groupBy('type')->get()->keyBy('type');
        $totalCommission = $sumCommission->sum('commission');
        $totalMontant = $sumMontant->sum('montant');

        $pdf = Pdf::loadView('transferts.pdf', [
            'date' => $date,
            'start' => $start,
            'end' => $end,
            'transferts' => $transferts,
            'stats' => $stats,
            'totalCommission' => $totalCommission,
            'totalMontant' => $totalMontant,
        ])->setPaper('a4', 'portrait');

        $filename = $start && $end
            ? sprintf('transferts_%s_%s.pdf', $start, $end)
            : sprintf('transferts_%s.pdf', $date);

        return $pdf->download($filename);
    }
}
