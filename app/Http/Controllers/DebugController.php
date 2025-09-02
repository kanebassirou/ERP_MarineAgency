<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DebugController extends Controller
{
    /**
     * Vérifier l'état des tables et colonnes nécessaires pour les rapports
     */
    public function verifierSchema()
    {
        $resultats = [];
        
        // Vérifier la table devis
        $resultats['tables']['devis'] = [
            'existe' => Schema::hasTable('devis'),
            'colonnes' => []
        ];
        
        if (Schema::hasTable('devis')) {
            $colonnesDevis = ['date', 'statut', 'montant_ttc', 'client', 'service_id'];
            foreach ($colonnesDevis as $colonne) {
                $resultats['tables']['devis']['colonnes'][$colonne] = Schema::hasColumn('devis', $colonne);
            }
        }
        
        // Vérifier la table services
        $resultats['tables']['services'] = [
            'existe' => Schema::hasTable('services'),
            'colonnes' => []
        ];
        
        if (Schema::hasTable('services')) {
            $colonnesServices = ['id', 'produit_service', 'prix_unitaire'];
            foreach ($colonnesServices as $colonne) {
                $resultats['tables']['services']['colonnes'][$colonne] = Schema::hasColumn('services', $colonne);
            }
        }
        
        // Vérifier la table factures
        $resultats['tables']['factures'] = [
            'existe' => Schema::hasTable('factures'),
            'colonnes' => []
        ];
        
        if (Schema::hasTable('factures')) {
            $colonnesFactures = ['date_facture', 'statut_paiement', 'montant_ttc'];
            foreach ($colonnesFactures as $colonne) {
                $resultats['tables']['factures']['colonnes'][$colonne] = Schema::hasColumn('factures', $colonne);
            }
        }
        
        // Vérifier la table facture_avoirs
        $resultats['tables']['facture_avoirs'] = [
            'existe' => Schema::hasTable('facture_avoirs'),
            'colonnes' => []
        ];
        
        if (Schema::hasTable('facture_avoirs')) {
            $colonnesAvoirs = ['date_avoir'];
            foreach ($colonnesAvoirs as $colonne) {
                $resultats['tables']['facture_avoirs']['colonnes'][$colonne] = Schema::hasColumn('facture_avoirs', $colonne);
            }
        }
        
        // Compter les enregistrements
        $resultats['donnees'] = [];
        try {
            $resultats['donnees']['devis'] = DB::table('devis')->count();
        } catch (\Exception $e) {
            $resultats['donnees']['devis'] = 'Erreur: ' . $e->getMessage();
        }
        
        try {
            $resultats['donnees']['services'] = DB::table('services')->count();
        } catch (\Exception $e) {
            $resultats['donnees']['services'] = 'Erreur: ' . $e->getMessage();
        }
        
        try {
            $resultats['donnees']['factures'] = DB::table('factures')->count();
        } catch (\Exception $e) {
            $resultats['donnees']['factures'] = 'Erreur: ' . $e->getMessage();
        }
        
        return response()->json($resultats, 200, [], JSON_PRETTY_PRINT);
    }
    
    /**
     * Tester une requête de rapport simple
     */
    public function testerRequete()
    {
        try {
            // Test simple de comptage des devis
            $totalDevis = DB::table('devis')->count();
            $devisValides = DB::table('devis')->where('statut', 'Validé')->count();
            
            // Test de jointure avec services
            $jointure = DB::table('devis')
                ->join('services', 'devis.service_id', '=', 'services.id')
                ->select('services.produit_service', DB::raw('COUNT(*) as nombre'))
                ->groupBy('services.id', 'services.produit_service')
                ->get();
            
            return response()->json([
                'success' => true,
                'total_devis' => $totalDevis,
                'devis_valides' => $devisValides,
                'jointure_services' => $jointure
            ], 200, [], JSON_PRETTY_PRINT);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'erreur' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ], 500, [], JSON_PRETTY_PRINT);
        }
    }
}
