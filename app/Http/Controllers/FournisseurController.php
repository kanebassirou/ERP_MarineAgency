<?php

namespace App\Http\Controllers;

use App\Models\Fournisseur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FournisseurController extends Controller
{
    /**
     * Afficher la liste des fournisseurs
     */
    public function index()
    {
        $fournisseurs = Fournisseur::orderBy('nom')->paginate(10);
        return view('fournisseurs.index', compact('fournisseurs'));
    }

    /**
     * Afficher le formulaire de création
     */
    public function create()
    {
        return view('fournisseurs.create');
    }

    /**
     * Enregistrer un nouveau fournisseur
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), Fournisseur::rules());

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Vérifier si l'email existe déjà
        if (Fournisseur::where('email', $request->email)->exists()) {
            return redirect()->back()
                ->withErrors(['email' => 'Cet email est déjà utilisé par un autre fournisseur.'])
                ->withInput();
        }

        Fournisseur::create($request->all());

        return redirect()->route('fournisseurs')
            ->with('success', 'Fournisseur ajouté avec succès.');
    }

    /**
     * Afficher un fournisseur
     */
    public function show(Fournisseur $fournisseur)
    {
        return view('fournisseurs.show', compact('fournisseur'));
    }

    /**
     * Afficher le formulaire de modification
     */
    public function edit(Fournisseur $fournisseur)
    {
        return view('fournisseurs.edit', compact('fournisseur'));
    }

    /**
     * Mettre à jour un fournisseur
     */
    public function update(Request $request, Fournisseur $fournisseur)
    {
        $validator = Validator::make($request->all(), Fournisseur::updateRules($fournisseur->id));

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Vérifier si l'email existe déjà (sauf pour ce fournisseur)
        if (Fournisseur::where('email', $request->email)
            ->where('id', '!=', $fournisseur->id)
            ->exists()) {
            return redirect()->back()
                ->withErrors(['email' => 'Cet email est déjà utilisé par un autre fournisseur.'])
                ->withInput();
        }

        $fournisseur->update($request->all());

        return redirect()->route('fournisseurs')
            ->with('success', 'Fournisseur mis à jour avec succès.');
    }

    /**
     * Supprimer un fournisseur
     */
    public function destroy(Fournisseur $fournisseur)
    {
        // Vérifier s'il y a des achats liés
        if ($fournisseur->achats()->count() > 0) {
            return redirect()->back()
                ->with('error', 'Impossible de supprimer ce fournisseur car il a des achats associés.');
        }

        $fournisseur->delete();

        return redirect()->route('fournisseurs')
            ->with('success', 'Fournisseur supprimé avec succès.');
    }

    /**
     * API pour récupérer les fournisseurs (pour les formulaires)
     */
    public function getFournisseurs()
    {
        $fournisseurs = Fournisseur::select('id', 'nom', 'email', 'telephone')
            ->orderBy('nom')
            ->get();
        
        return response()->json($fournisseurs);
    }

    /**
     * Exporter les fournisseurs au format CSV (UTF-8, séparateur ;)
     */
    public function export(): StreamedResponse
    {
        $fileName = 'fournisseurs_' . now()->format('Ymd_His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
        ];

        $columns = ['nom', 'email', 'telephone', 'adresse', 'ville', 'pays', 'code_postal'];

        return response()->stream(function () use ($columns) {
            $handle = fopen('php://output', 'w');

            // BOM UTF-8 pour Excel
            fwrite($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            // En-têtes
            fputcsv($handle, $columns, ';');

            Fournisseur::orderBy('nom')->chunk(500, function ($rows) use ($handle, $columns) {
                foreach ($rows as $row) {
                    $data = [];
                    foreach ($columns as $col) {
                        $data[] = $row->{$col};
                    }
                    fputcsv($handle, $data, ';');
                }
            });

            fclose($handle);
        }, 200, $headers);
    }

    /**
     * Télécharger un modèle CSV pour l'import
     */
    public function template(): StreamedResponse
    {
        $fileName = 'modele_fournisseurs.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
        ];

        $columns = ['nom', 'email', 'telephone', 'adresse', 'ville', 'pays', 'code_postal'];
        $example = ['Exemple SARL', 'contact@exemple.com', '770000000', '12 Rue Exemple', 'Dakar', 'Sénégal', 'BP 12345'];

        return response()->stream(function () use ($columns, $example) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($handle, $columns, ';');
            fputcsv($handle, $example, ';');
            fclose($handle);
        }, 200, $headers);
    }

    /**
     * Import CSV/Excel (CSV support natif; xlsx/xls attendus mais non requis ici)
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt'],
        ], [
            'file.mimes' => 'Veuillez fournir un fichier CSV. (xlsx/xls non pris en charge sans package Excel)'
        ]);

        $path = $request->file('file')->getRealPath();

        $handle = fopen($path, 'r');
        if ($handle === false) {
            return redirect()->back()->with('error', 'Impossible de lire le fichier fourni.');
        }

        // Détecter et ignorer BOM
        $firstLine = fgets($handle);
        if ($firstLine === false) {
            fclose($handle);
            return redirect()->back()->with('error', 'Fichier vide.');
        }
        $firstLine = preg_replace('/^\xEF\xBB\xBF/', '', $firstLine);
        $columns = str_getcsv(trim($firstLine), ';');
        if (count($columns) === 1) {
            // Peut-être séparateur virgule
            $columns = str_getcsv(trim($firstLine), ',');
            $delimiter = ',';
        } else {
            $delimiter = ';';
        }

        $expected = ['nom', 'email', 'telephone', 'adresse', 'ville', 'pays', 'code_postal'];
        $map = [];
        foreach ($columns as $idx => $col) {
            $normalized = strtolower(trim($col));
            $map[$normalized] = $idx;
        }

        foreach ($expected as $needed) {
            if (!array_key_exists($needed, $map)) {
                fclose($handle);
                return redirect()->back()->with('error', 'Colonnes manquantes. Colonnes requises: ' . implode(', ', $expected));
            }
        }

        $created = 0;
        $updated = 0;
        $skipped = 0;
        while (($line = fgetcsv($handle, 0, $delimiter)) !== false) {
            if (count(array_filter($line, fn($v) => $v !== null && $v !== '')) === 0) {
                continue; // ligne vide
            }

            $data = [];
            foreach ($expected as $key) {
                $index = $map[$key];
                $data[$key] = $line[$index] ?? null;
            }

            $validator = Validator::make($data, Fournisseur::rules());
            if ($validator->fails()) {
                $skipped++;
                continue;
            }

            $existing = Fournisseur::where('email', $data['email'])->first();
            if ($existing) {
                $existing->update($data);
                $updated++;
            } else {
                Fournisseur::create($data);
                $created++;
            }
        }

        fclose($handle);

        return redirect()->route('fournisseurs')
            ->with('success', "Import terminé. Ajoutés: {$created}, Mis à jour: {$updated}, Ignorés: {$skipped}.");
    }
}
