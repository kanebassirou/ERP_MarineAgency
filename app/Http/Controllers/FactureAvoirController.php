<?php
namespace App\Http\Controllers;

use App\Models\FactureAvoir;
use App\Models\Facture;
use App\Exports\FactureAvoirsExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class FactureAvoirController extends Controller
{
    public function index()
    {
        $avoirs = FactureAvoir::with("facture", "user")->orderByDesc("created_at")->paginate(20);
        return view("facture_avoirs.index", compact("avoirs"));
    }

    public function create()
    {
        $factures = Facture::all();
        return view("facture_avoirs.create", compact("factures"));
    }

    public function store(Request $request)
    {
        $request->validate([
            "facture_id" => "required|exists:factures,id",
            "montant" => "required|numeric|min:0.01",
            "motif" => "nullable|string",
            "date_avoir" => "required|date",
        ]);
        $numero_avoir = $this->generateNumeroAvoir();
        $avoir = FactureAvoir::create([
            "numero_avoir" => $numero_avoir,
            "facture_id" => $request->facture_id,
            "montant" => $request->montant,
            "motif" => $request->motif,
            "date_avoir" => $request->date_avoir,
            "user_id" => Auth::id(),
        ]);
        return redirect()->route("facture_avoirs.index")->with("success", "Facture avoir créée avec succès.");
    }

    private function generateNumeroAvoir()
    {
        $prefix = "AV";
        $last = FactureAvoir::orderByDesc("id")->first();
        $num = $last ? ((int)str_replace($prefix, "", $last->numero_avoir) + 1) : 1;
        return $prefix . str_pad($num, 5, "0", STR_PAD_LEFT);
    }

    public function show(FactureAvoir $avoir)
    {
        return view("facture_avoirs.show", compact("avoir"));
    }

    public function edit(FactureAvoir $avoir)
    {
        $factures = Facture::all();
        return view("facture_avoirs.edit", compact("avoir", "factures"));
    }

    public function update(Request $request, FactureAvoir $avoir)
    {
        $request->validate([
            "facture_id" => "required|exists:factures,id",
            "montant" => "required|numeric|min:0.01",
            "motif" => "nullable|string",
            "date_avoir" => "required|date",
        ]);

        $avoir->update([
            "facture_id" => $request->facture_id,
            "montant" => $request->montant,
            "motif" => $request->motif,
            "date_avoir" => $request->date_avoir,
        ]);

        return redirect()->route("facture_avoirs.index")->with("success", "Facture avoir mise à jour avec succès.");
    }

    public function destroy(FactureAvoir $avoir)
    {
        $avoir->delete();
        return redirect()->route("facture_avoirs.index")->with("success", "Facture avoir supprimée avec succès.");
    }

    public function generatePdf(FactureAvoir $avoir)
    {
        // Logique pour générer le PDF de la facture avoir
        // À implémenter selon les besoins spécifiques

        // Exemple simple de retour de vue pour le moment
        return view("facture_avoirs.pdf", compact("avoir"));
    }

    /**
     * Exporter les factures avoir vers Excel
     */
    public function exportExcel(Request $request)
    {
        try {
            // Récupérer les factures avoir avec filtres si nécessaire
            $query = FactureAvoir::with(['facture', 'user'])->orderBy('created_at', 'desc');

            // Appliquer les filtres de recherche si présents
            if ($request->has('search') && !empty($request->search)) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('numero_avoir', 'LIKE', "%{$search}%")
                      ->orWhere('motif', 'LIKE', "%{$search}%")
                      ->orWhere('description', 'LIKE', "%{$search}%")
                      ->orWhereHas('facture', function($subq) use ($search) {
                          $subq->where('numero_facture', 'LIKE', "%{$search}%")
                               ->orWhere('client', 'LIKE', "%{$search}%");
                      });
                });
            }

            $avoirs = $query->get();

            // Créer l'export
            $export = new FactureAvoirsExport($avoirs);
            $filePath = $export->export();

            // Nom du fichier avec date
            $filename = 'factures_avoirs_' . date('Y-m-d_H-i-s') . '.xlsx';

            // Retourner le fichier en téléchargement
            return response()->download($filePath, $filename)->deleteFileAfterSend(true);

        } catch (\Exception $e) {
            return back()->with('error', 'Erreur lors de l\'export : ' . $e->getMessage());
        }
    }
}
