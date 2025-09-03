<?php

namespace App\Http\Controllers;

use App\Models\Facture;
use App\Models\Pourboire;
use Illuminate\Http\Request;

class PourboireController extends Controller
{
    public function index(Request $request)
    {
        $q = Pourboire::query()->with('facture');

        if ($request->filled('categorie')) $q->where('categorie', $request->categorie);
        if ($request->filled('beneficiaire')) $q->where('personne', 'like', "%{$request->beneficiaire}%");
        if ($request->filled('facture_id')) $q->where('facture_id', $request->facture_id);
        if ($request->filled('from')) $q->whereDate('created_at', '>=', $request->from);
        if ($request->filled('to')) $q->whereDate('created_at', '<=', $request->to);

        $pourboires = $q->latest()->paginate(20);

        // Pour filtres
        $categories = Pourboire::select('categorie')->whereNotNull('categorie')->distinct()->orderBy('categorie')->pluck('categorie');

        return view('pourboires.index', compact('pourboires','categories'));
    }

    public function create(Request $request)
    {
        $facture = null;
        if ($request->has('facture_id')) {
            $facture = Facture::find($request->facture_id);
        }
        // Charger une liste courte de factures récentes pour la sélection
        $factures = Facture::select('id','numero_facture','client','montant_ttc','type')
            ->orderBy('created_at','desc')
            ->limit(100)
            ->get();
        return view('pourboires.create', compact('facture','factures'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'intitule' => 'nullable|string|max:255',
            'facture_id' => 'nullable|integer|exists:factures,id',
            'client_id' => 'nullable|integer|exists:users,id',
            'client' => 'nullable|string|max:255',
            'personne' => 'nullable|string|max:255',
            'type' => 'required|in:fixed,percent',
            'valeur' => 'required|numeric|min:0',
            'devise' => 'nullable|string|max:10',
            'categorie' => 'nullable|string|max:100',
            'statut' => 'nullable|string|max:50',
        ]);

        $montant = $data['valeur'];
        $facture = null;
        if (!empty($data['facture_id'])) {
            $facture = Facture::find($data['facture_id']);
        }
        if (($data['type'] ?? 'fixed') === 'percent') {
            $base = 0;
            if ($facture) {
                $base = $facture->montant_ttc ?? $facture->montant ?? 0;
            }
            $montant = $base * (($data['valeur'] ?? 0) / 100);
        }
        $data['montant'] = round($montant, 2);
        $data['devise'] = $data['devise'] ?? 'FCFA';
        if ($facture) {
            // Remplir automatiquement le nom du client si présent sur la facture
            $data['client'] = $data['client'] ?? $facture->client;
        }

        Pourboire::create($data);

        return redirect()->route('pourboires.index')->with('success', 'Pourboire enregistré.');
    }

    public function show(Pourboire $pourboire)
    {
        return view('pourboires.show', compact('pourboire'));
    }

    public function destroy(Pourboire $pourboire)
    {
        $pourboire->delete();
        return back()->with('success', 'Pourboire supprimé.');
    }
}
