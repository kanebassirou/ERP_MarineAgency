<?php
namespace App\Http\Controllers;

use App\Models\FactureAvoir;
use App\Models\Facture;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class FactureAvoirController extends Controller
{
    public function index()
    {
        $avoirs = FactureAvoir::with('facture', 'user')->orderByDesc('created_at')->paginate(20);
        return view('facture_avoirs.index', compact('avoirs'));
    }

    public function create()
    {
        $factures = Facture::all();
        return view('facture_avoirs.create', compact('factures'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'facture_id' => 'required|exists:factures,id',
            'montant' => 'required|numeric|min:0.01',
            'motif' => 'nullable|string',
            'date_avoir' => 'required|date',
        ]);
        $numero_avoir = $this->generateNumeroAvoir();
        $avoir = FactureAvoir::create([
            'numero_avoir' => $numero_avoir,
            'facture_id' => $request->facture_id,
            'montant' => $request->montant,
            'motif' => $request->motif,
            'date_avoir' => $request->date_avoir,
            'user_id' => Auth::id(),
        ]);
        return redirect()->route('facture_avoirs.index')->with('success', 'Facture avoir créée avec succès.');
    }

    private function generateNumeroAvoir()
    {
        $prefix = 'AV';
        $last = FactureAvoir::orderByDesc('id')->first();
        $num = $last ? ((int)str_replace($prefix, '', $last->numero_avoir) + 1) : 1;
        return $prefix . str_pad($num, 5, '0', STR_PAD_LEFT);
    }
}
