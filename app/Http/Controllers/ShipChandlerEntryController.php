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
        $bonsEntreesValides = ShipChandlerEntry::whereIn('statut', ['valide','cloture'])
            ->latest()->limit(30)->get(['id','numero_bon']);
        $bonsSortiesValides = BonSortie::whereIn('statut', ['valide','cloture'])
            ->latest()->limit(30)->get(['id','numero_bon']);
        return view('ship-chandler.index', compact('entries', 'bonsSortie', 'entryItems', 'sortieItems', 'bonsEntreesValides', 'bonsSortiesValides'));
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
        // Pagination des items liés
        $items = ShipChandlerItem::where('ship_chandler_entry_id', $ship_chandler->id)
            ->orderByDesc('created_at')
            ->paginate(15);
        $totalQuantite = ShipChandlerItem::where('ship_chandler_entry_id', $ship_chandler->id)->sum('quantite');
        return view('ship-chandler.show', [
            'entry' => $ship_chandler,
            'items' => $items,
            'totalQuantite' => $totalQuantite,
        ]);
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

    /**
     * Ajout rapide d'une marchandise (entrée ou sortie) depuis l'onglet Marchandises.
     * Requiert: type=item_type (entree|sortie), bon_id, designation, quantite, unite (optionnel)
     */
    public function storeItem(Request $request)
    {
        $data = $request->validate([
            'type' => 'required|in:entree,sortie',
            'bon_ref' => 'required|string|max:50', // peut être ID numérique ou numero_bon
            'designation' => 'required|string|max:255',
            'unite' => 'nullable|string|max:50',
            'quantite' => 'required|integer|min:1',
        ]);

        $fragment = '#sc-marchandises';

        // Normalisation de la référence (trim + uppercase sans espaces internes superflus)
        $ref = strtoupper(trim($data['bon_ref']));
        $data['bon_ref'] = $ref;

        if ($data['type'] === 'entree') {
            $entryQuery = ShipChandlerEntry::whereIn('statut', ['valide','cloture']);
            $entry = ctype_digit($ref)
                ? $entryQuery->find($ref)
                : $entryQuery->whereRaw('UPPER(numero_bon) = ?', [$ref])->first();
            if (!$entry) {
                return redirect()->to(route('ship-chandler.index') . $fragment)
                    ->with('error', "Bon d'entrée introuvable (ID ou numéro) ou statut non autorisé");
            }
            ShipChandlerItem::create([
                'ship_chandler_entry_id' => $entry->id,
                'designation' => $data['designation'],
                'unite' => $data['unite'] ?? null,
                'quantite' => $data['quantite'],
            ]);
        } else {
            $sortieQuery = BonSortie::whereIn('statut', ['valide','cloture']);
            $bon = ctype_digit($ref)
                ? $sortieQuery->find($ref)
                : $sortieQuery->whereRaw('UPPER(numero_bon) = ?', [$ref])->first();
            if (!$bon) {
                return redirect()->to(route('ship-chandler.index') . $fragment)
                    ->with('error', 'Bon de sortie introuvable (ID ou numéro) ou statut non autorisé');
            }
            BonSortieItem::create([
                'bon_sortie_id' => $bon->id,
                'designation' => $data['designation'],
                'unite' => $data['unite'] ?? null,
                'quantite' => $data['quantite'],
            ]);
        }

        return redirect()->to(route('ship-chandler.index') . $fragment)
            ->with('success', 'Marchandise ajoutée.');
    }

    /**
     * Mise à jour d'un item (entrée ou sortie)
     */
    public function updateItem(Request $request, string $type, int $id)
    {
        $validated = $request->validate([
            'designation' => 'required|string|max:255',
            'unite' => 'nullable|string|max:50',
            'quantite' => 'required|integer|min:1',
        ]);
        $fragment = '#sc-items';
        if ($type === 'entree') {
            $item = ShipChandlerItem::findOrFail($id);
            $item->update($validated);
            $redirect = route('ship-chandler.show', $item->ship_chandler_entry_id) . $fragment;
        } else {
            $item = BonSortieItem::findOrFail($id);
            $item->update($validated);
            $redirect = route('bons-de-sortie.show', $item->bon_sortie_id) . '#sc-items-sortie';
        }
        return redirect($redirect)->with('success', 'Marchandise mise à jour.');
    }

    /**
     * Suppression d'un item.
     */
    public function destroyItem(string $type, int $id)
    {
        if ($type === 'entree') {
            $item = ShipChandlerItem::findOrFail($id);
            $entryId = $item->ship_chandler_entry_id;
            $item->delete();
            return redirect(route('ship-chandler.show', $entryId) . '#sc-items')
                ->with('success', 'Marchandise supprimée.');
        }
        $item = BonSortieItem::findOrFail($id);
        $bonId = $item->bon_sortie_id;
        $item->delete();
        return redirect(route('bons-de-sortie.show', $bonId) . '#sc-items-sortie')
            ->with('success', 'Marchandise supprimée.');
    }

    /**
     * Export CSV des items pour un bon (entrée ou sortie)
     */
    public function exportItems(string $type, int $bonId)
    {
        if ($type === 'entree') {
            $entry = ShipChandlerEntry::findOrFail($bonId);
            $items = ShipChandlerItem::where('ship_chandler_entry_id', $entry->id)->orderBy('id')->get();
            $filename = 'items_entree_' . $entry->numero_bon . '.csv';
        } else {
            $bon = BonSortie::findOrFail($bonId);
            $items = BonSortieItem::where('bon_sortie_id', $bon->id)->orderBy('id')->get();
            $filename = 'items_sortie_' . $bon->numero_bon . '.csv';
        }

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0'
        ];

        $callback = function () use ($items) {
            $output = fopen('php://output', 'w');
            // BOM UTF-8
            fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($output, ['Designation', 'Unite', 'Quantite', 'Date ajout'], ';');
            foreach ($items as $it) {
                fputcsv($output, [
                    $it->designation,
                    $it->unite ?? '',
                    $it->quantite,
                    optional($it->created_at)->format('d/m/Y H:i'),
                ], ';');
            }
            fclose($output);
        };

        return response()->streamDownload($callback, $filename, $headers);
    }
}
