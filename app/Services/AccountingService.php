<?php

namespace App\Services;

use App\Models\{Facture, Achat, EcritureComptable, JournalComptable, CompteComptable};
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AccountingService
{
    public function enregistrerFacture(Facture $facture): void
    {
        $compteClients = $this->getCompte('411000');
        $compteVentes  = $this->getCompte('706000');
        $compteTVACol  = $this->getCompte('445700');

        DB::transaction(function () use ($facture, $compteClients, $compteVentes, $compteTVACol) {
            $journal = $this->getJournal('VTE');

            // Nettoyage: supprimer anciennes écritures liées à cette facture (si régénération)
            EcritureComptable::where('origin_type', Facture::class)
                ->where('origin_id', $facture->id)
                ->delete();

            // Ligne HT
            EcritureComptable::create([
                'journal_id' => $journal->id,
                'date_ecriture' => $facture->date_facture ?? now()->toDateString(),
                'compte_debit_id' => $compteClients->id,
                'compte_credit_id' => $compteVentes->id,
                'montant' => (float) $facture->montant_ht,
                'reference' => $facture->numero_facture ?? (string) $facture->id,
                'description' => 'Facture client HT',
                'origin_type' => Facture::class,
                'origin_id' => $facture->id,
            ]);

            if ((float) $facture->tva_montant > 0) {
                EcritureComptable::create([
                    'journal_id' => $journal->id,
                    'date_ecriture' => $facture->date_facture ?? now()->toDateString(),
                    'compte_debit_id' => $compteClients->id,
                    'compte_credit_id' => $compteTVACol->id,
                    'montant' => (float) $facture->tva_montant,
                    'reference' => $facture->numero_facture ?? (string) $facture->id,
                    'description' => 'TVA collectée',
                    'origin_type' => Facture::class,
                    'origin_id' => $facture->id,
                ]);
            }
        });
    }

    public function enregistrerPaiementFacture(Facture $facture, float $montant, string $methode = 'Virement'): void
    {
        $compteClients = $this->getCompte('411000');
        $compteBanque  = $this->getCompte('512000');
        $journal = $this->getJournal('BNK');

        EcritureComptable::create([
            'journal_id' => $journal->id,
            'date_ecriture' => now()->toDateString(),
            'compte_debit_id' => $compteBanque->id,
            'compte_credit_id' => $compteClients->id,
            'montant' => (float) $montant,
            'reference' => $facture->numero_facture ?? (string) $facture->id,
            'description' => "Paiement facture ({$methode})",
            'origin_type' => Facture::class,
            'origin_id' => $facture->id,
            'meta' => ['methode' => $methode]
        ]);
    }

    public function enregistrerAchat(Achat $achat): void
    {
        $compteCharges = $this->getCompte('606000'); // Achats/Charges
        $compteFourn   = $this->getCompte('401000');
        $compteTVADed  = $this->getCompte('445620');
        $journal = $this->getJournal('ACH');

        $achat->loadMissing('servicesAchat');

        $totalHT = 0.0; $totalTVA = 0.0; $totalTTC = 0.0;
        foreach ($achat->servicesAchat as $srv) {
            $totalHT += (float) ($srv->pivot->total_ht ?? 0);
            $totalTVA += (float) ($srv->pivot->tva ?? 0);
            $totalTTC += (float) ($srv->pivot->total_ttc ?? 0);
        }

        DB::transaction(function () use ($achat, $journal, $compteCharges, $compteTVADed, $compteFourn, $totalHT, $totalTVA, $totalTTC) {
            // Nettoyage: supprimer anciennes écritures liées à cet achat (si régénération)
            EcritureComptable::where('origin_type', Achat::class)
                ->where('origin_id', $achat->id)
                ->delete();
            // HT
            EcritureComptable::create([
                'journal_id' => $journal->id,
                'date_ecriture' => $achat->created_at?->toDateString() ?? now()->toDateString(),
                'compte_debit_id' => $compteCharges->id,
                'compte_credit_id' => $compteFourn->id,
                'montant' => (float) $totalHT,
                'reference' => $achat->numero,
                'description' => 'Achat HT',
                'origin_type' => Achat::class,
                'origin_id' => $achat->id,
            ]);

            if ($totalTVA > 0) {
                EcritureComptable::create([
                    'journal_id' => $journal->id,
                    'date_ecriture' => $achat->created_at?->toDateString() ?? now()->toDateString(),
                    'compte_debit_id' => $compteTVADed->id,
                    'compte_credit_id' => $compteFourn->id,
                    'montant' => (float) $totalTVA,
                    'reference' => $achat->numero,
                    'description' => 'TVA déductible',
                    'origin_type' => Achat::class,
                    'origin_id' => $achat->id,
                ]);
            }
        });
    }

    protected function getJournal(string $code): JournalComptable
    {
        return JournalComptable::firstOrCreate(['code' => $code], ['intitule' => $code]);
    }

    protected function getCompte(string $code): CompteComptable
    {
        return CompteComptable::firstOrCreate(['code' => $code], ['intitule' => $code]);
    }

    /**
     * Enregistrer l'écriture d'un avoir (annulation de facture)
     */
    public function enregistrerAvoir($avoir, $factureOriginale)
    {
        try {
            $journal = JournalComptable::where('code', 'VTE')->first();
            if (!$journal) {
                Log::warning('Journal VTE introuvable pour avoir');
                return false;
            }

            // Annulation de l'écriture originale par contre-passation
            EcritureComptable::create([
                'journal_id' => $journal->id,
                'date_ecriture' => $avoir->date_avoir ?? now(),
                'compte_debit_id' => CompteComptable::where('code', '706000')->first()?->id, // Ventes (annulation)
                'compte_credit_id' => CompteComptable::where('code', '411000')->first()?->id, // Clients (annulation)
                'montant' => abs($avoir->montant_ht ?? $avoir->montant ?? 0),
                'reference' => "AVOIR-{$avoir->numero}",
                'description' => "Avoir sur facture " . $factureOriginale->numero . " - " . ($avoir->motif ?? 'Annulation'),
                'origin_type' => get_class($avoir),
                'origin_id' => $avoir->id,
            ]);

            // Si TVA
            if (isset($avoir->montant_tva) && $avoir->montant_tva > 0) {
                EcritureComptable::create([
                    'journal_id' => $journal->id,
                    'date_ecriture' => $avoir->date_avoir ?? now(),
                    'compte_debit_id' => CompteComptable::where('code', '445700')->first()?->id, // TVA collectée (annulation)
                    'compte_credit_id' => CompteComptable::where('code', '411000')->first()?->id, // Clients
                    'montant' => abs($avoir->montant_tva),
                    'reference' => "AVOIR-{$avoir->numero}-TVA",
                    'description' => "TVA sur avoir {$avoir->numero}",
                    'origin_type' => get_class($avoir),
                    'origin_id' => $avoir->id,
                ]);
            }

            return true;
        } catch (\Exception $e) {
            Log::error("Erreur enregistrement avoir : " . $e->getMessage());
            return false;
        }
    }
}
