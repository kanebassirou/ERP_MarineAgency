<?php

namespace App\Http\Controllers;

use App\Models\ShipChandlerEntry;
use App\Models\BonSortie;
use App\Models\ShipChandlerItem;
use App\Models\BonSortieItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ShipChandlerEntryController extends Controller
{
    public function index()
    {
        $entries = ShipChandlerEntry::orderByDesc('created_at')->paginate(20);
        $bonsSortie = BonSortie::orderByDesc('created_at')->paginate(20);

        // Ne compter comme "livrées/expédiées" que les marchandises dont le bon parent est Validé ou Clôturé
        $entryItems = ShipChandlerItem::with('entry')
            ->whereHas('entry', function ($q) {
                $q->whereIn('statut', ['valide', 'cloture']);
            })
            ->orderByDesc('created_at')
            ->paginate(20);

        $sortieItems = BonSortieItem::with('bonSortie')
            ->whereHas('bonSortie', function ($q) {
                $q->whereIn('statut', ['valide', 'cloture']);
            })
            ->orderByDesc('created_at')
            ->paginate(20);
        return view('ship-chandler.index', compact('entries', 'bonsSortie', 'entryItems', 'sortieItems'));
    }

    public function create()
    {
        return view('ship-chandler.create');
    }

    public function store(Request $request)
    {
        // Normalisation des dates au format d/m/Y -> Y-m-d si nécessaire
        $input = $request->all();
        foreach (['date_emission', 'date_arrivee_navire'] as $dateField) {
            if (!empty($input[$dateField]) && str_contains($input[$dateField], '/')) {
                try {
                    $input[$dateField] = Carbon::createFromFormat('d/m/Y', $input[$dateField])->format('Y-m-d');
                } catch (\Exception $e) {
                    // Laisser la validation échouer si non conforme
                }
            }
        }
        $request->replace($input);

        $validated = $request->validate([
            'date_emission' => 'required|date',
            'heure_emission' => 'required|date_format:H:i',
            'type_entree' => 'required|string|max:100',
            'navire_nom' => 'nullable|string|max:255',
            'navire_pavillon' => 'nullable|string|max:100',
            'navire_imo_mmsi' => 'nullable|string|max:100',
            'port_origine' => 'nullable|string|max:255',
            'date_arrivee_navire' => 'nullable|date',
            'heure_arrivee_navire' => 'nullable|date_format:H:i',
            'numero_manifeste_maritime' => 'nullable|string|max:255',
            'numero_connaissement' => 'nullable|string|max:255',
            'numero_conteneur' => 'nullable|string|max:255',
            'transporteur' => 'nullable|string|max:255',
            'agent_maritime' => 'nullable|string|max:255',
            'magasin_destination' => 'nullable|string|max:255',
            'receptionnaire_nom' => 'nullable|string|max:255',
            'statut' => 'required|in:brouillon,valide,cloture',
            // Infos logistiques
            'type_emballage' => 'nullable|string|max:100',
            'nombre_colis' => 'nullable|integer|min:0',
            'numeros_colis_scelles' => 'nullable|string',
            'quai_chargement' => 'nullable|string|max:100',
            'moyen_chargement' => 'nullable|string|max:100',
            'heure_chargement' => 'nullable|date_format:H:i',
            // Items
            'items' => 'required|array|min:1',
            'items.*.designation' => 'required|string|max:255',
            'items.*.unite' => 'nullable|string|max:50',
            'items.*.quantite' => 'required|integer|min:1',
        ]);

        $validated['user_id'] = Auth::id();

        $entry = ShipChandlerEntry::create($validated);

        foreach ($request->input('items', []) as $row) {
            ShipChandlerItem::create([
                'ship_chandler_entry_id' => $entry->id,
                'code_article' => $row['code_article'] ?? null,
                'designation' => $row['designation'],
                'unite' => $row['unite'] ?? null,
                'quantite' => (int) $row['quantite'],
            ]);
        }

        return redirect()->route('ship-chandler.index')->with('success', 'Bon d’entrée créé.');
    }

    public function show(ShipChandlerEntry $ship_chandler)
    {
        return view('ship-chandler.show', ['entry' => $ship_chandler]);
    }

    public function edit(ShipChandlerEntry $ship_chandler)
    {
        return view('ship-chandler.edit', ['entry' => $ship_chandler]);
    }

    public function update(Request $request, ShipChandlerEntry $ship_chandler)
    {
        // Normalisation des dates au format d/m/Y -> Y-m-d si l'utilisateur saisit manuellement
        $input = $request->all();
        foreach (['date_emission', 'date_arrivee_navire'] as $dateField) {
            if (!empty($input[$dateField]) && str_contains($input[$dateField], '/')) {
                try {
                    $input[$dateField] = Carbon::createFromFormat('d/m/Y', $input[$dateField])->format('Y-m-d');
                } catch (\Exception $e) {
                    // Laisser la validation échouer si non conforme
                }
            }
        }
        $request->replace($input);

        $validated = $request->validate([
            'date_emission' => 'required|date',
            'heure_emission' => 'required|date_format:H:i',
            'type_entree' => 'required|string|max:100',
            'navire_nom' => 'nullable|string|max:255',
            'navire_pavillon' => 'nullable|string|max:100',
            'navire_imo_mmsi' => 'nullable|string|max:100',
            'port_origine' => 'nullable|string|max:255',
            'date_arrivee_navire' => 'nullable|date',
            'heure_arrivee_navire' => 'nullable|date_format:H:i',
            'numero_manifeste_maritime' => 'nullable|string|max:255',
            'numero_connaissement' => 'nullable|string|max:255',
            'numero_conteneur' => 'nullable|string|max:255',
            'transporteur' => 'nullable|string|max:255',
            'agent_maritime' => 'nullable|string|max:255',
            'magasin_destination' => 'nullable|string|max:255',
            'receptionnaire_nom' => 'nullable|string|max:255',
            'statut' => 'required|in:brouillon,valide,cloture',
            // Infos logistiques
            'type_emballage' => 'nullable|string|max:100',
            'nombre_colis' => 'nullable|integer|min:0',
            'numeros_colis_scelles' => 'nullable|string',
            'quai_chargement' => 'nullable|string|max:100',
            'moyen_chargement' => 'nullable|string|max:100',
            'heure_chargement' => 'nullable|date_format:H:i',
        ]);

        // numéro du bon immuable
        $ship_chandler->update($validated);
        return redirect()->route('ship-chandler.index')->with('success', 'Bon d’entrée mis à jour.');
    }

    public function destroy(ShipChandlerEntry $ship_chandler)
    {
        $ship_chandler->delete();
        return redirect()->route('ship-chandler.index')->with('success', 'Bon d’entrée supprimé.');
    }
}
