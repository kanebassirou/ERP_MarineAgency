<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class FactureAchat extends Model
{
    use HasFactory;

    protected $table = 'facture_achat';

    protected $fillable = [
        'achat_id',
        'numero_facture',
        'numero_devis',
        'date_facture',
        'date_validation',
        'statut',
        'client_nom',
        'client_email',
        'client_telephone',
        'client_adresse',
        'montant_ht',
        'montant_tva',
        'montant_ttc',
        'devise',
        'notes',
        'conditions_paiement',
        'banque_nom',
        'banque_code',
        'banque_swift',
        'banque_guichet',
        'banque_compte',
        'banque_iban',
    ];

    protected $casts = [
        'date_facture' => 'date',
        'date_validation' => 'date',
        'montant_ht' => 'decimal:2',
        'montant_tva' => 'decimal:2',
        'montant_ttc' => 'decimal:2',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relations
    |--------------------------------------------------------------------------
    */
    public function achat()
    {
        return $this->belongsTo(Achat::class);
    }

    public function fournisseur()
    {
        return $this->hasOneThrough(Fournisseur::class, Achat::class, 'id', 'id', 'achat_id', 'fournisseur_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Accesseurs & Mutateurs
    |--------------------------------------------------------------------------
    */
    public function getMontantTotalEnLettresAttribute()
    {
        return $this->nombreEnLettres($this->montant_ttc) . ' FRANCS CFA';
    }

    /*
    |--------------------------------------------------------------------------
    | Méthodes utilitaires
    |--------------------------------------------------------------------------
    */
    public function generateNumeroFacture()
    {
        $year = date('Y');
        $month = date('m');
        $lastFacture = static::whereYear('created_at', $year)
                          ->whereMonth('created_at', $month)
                          ->latest('id')
                          ->first();
        
        $number = $lastFacture ? (int) substr($lastFacture->numero_facture, -3) + 1 : 1;
        
        return sprintf('FACT%s%s%03d', $year, $month, $number);
    }

    public function generateNumeroDevis()
    {
        $year = date('Y');
        $lastDevis = static::whereYear('created_at', $year)
                         ->latest('id')
                         ->first();
        
        $number = $lastDevis && $lastDevis->numero_devis 
                 ? (int) substr($lastDevis->numero_devis, -3) + 1 
                 : 1;
        
        return sprintf('DEV%03d', $number);
    }

    public function calculerTotaux()
    {
        $montantHT = 0;
        $montantTVA = 0;

        foreach ($this->achat->servicesAchat as $service) {
            $montantHT += $service->pivot->total_ht;
            $montantTVA += $service->pivot->tva;
        }

        $this->montant_ht = $montantHT;
        $this->montant_tva = $montantTVA;
        $this->montant_ttc = $montantHT + $montantTVA;
        
        return $this;
    }

    private function nombreEnLettres($nombre)
    {
        $unites = [
            0 => '', 1 => 'UN', 2 => 'DEUX', 3 => 'TROIS', 4 => 'QUATRE',
            5 => 'CINQ', 6 => 'SIX', 7 => 'SEPT', 8 => 'HUIT', 9 => 'NEUF',
            10 => 'DIX', 11 => 'ONZE', 12 => 'DOUZE', 13 => 'TREIZE',
            14 => 'QUATORZE', 15 => 'QUINZE', 16 => 'SEIZE', 17 => 'DIX-SEPT',
            18 => 'DIX-HUIT', 19 => 'DIX-NEUF'
        ];

        $dizaines = [
            2 => 'VINGT', 3 => 'TRENTE', 4 => 'QUARANTE', 5 => 'CINQUANTE',
            6 => 'SOIXANTE', 7 => 'SOIXANTE-DIX', 8 => 'QUATRE-VINGT', 9 => 'QUATRE-VINGT-DIX'
        ];

        $nombre = (int) $nombre;
        
        if ($nombre == 0) return 'ZERO';
        if ($nombre < 20) return $unites[$nombre];
        
        if ($nombre < 100) {
            $d = intval($nombre / 10);
            $u = $nombre % 10;
            return $dizaines[$d] . ($u > 0 ? ($d == 7 || $d == 9 ? '-' : '-') . $unites[$u] : '');
        }
        
        if ($nombre < 1000) {
            $c = intval($nombre / 100);
            $reste = $nombre % 100;
            $result = ($c > 1 ? $unites[$c] . ' ' : '') . 'CENT';
            if ($reste > 0) {
                $result .= ($c > 1 ? 'S' : '') . ' ' . $this->nombreEnLettres($reste);
            }
            return $result;
        }

        return 'NOMBRE TROP GRAND';
    }

    /*
    |--------------------------------------------------------------------------
    | Boot method
    |--------------------------------------------------------------------------
    */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($facture) {
            if (empty($facture->numero_facture)) {
                $facture->numero_facture = $facture->generateNumeroFacture();
            }
            if (empty($facture->numero_devis)) {
                $facture->numero_devis = $facture->generateNumeroDevis();
            }
            if (empty($facture->date_facture)) {
                $facture->date_facture = Carbon::now();
            }
            if (empty($facture->date_validation)) {
                $facture->date_validation = Carbon::now();
            }
        });
    }
}