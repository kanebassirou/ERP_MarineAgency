<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Devis extends Model
{
    use HasFactory;

    protected $fillable = [
        'numero',
        'client',
        'montant', // Champ de base pour le montant HT
        'tva_taux',
        'tva_montant',
        'montant_ttc',
        'devise',
        'telephone',
        'email',
        'date',
        'date_validite',
        'statut',
        'description',
        'notes',
        'facture_id', // Lien vers la facture générée

     //Ajout des nouveaux champs pour la gestion des services dans le devis
        'service_id',
        'particulier_entreprise',
        'entreprise_site_url',
        'entreprise_reference',
        'entreprise_numero_tva',
        // Champs pour type de client = navire
        'navire_nom',
        'navire_imo',
        'navire_commandant',
        'navire_email',
        'navire_contact',
        'navire_agence_sc',
    ];

    protected $casts = [
        'date' => 'date',
        'date_validite' => 'date',
        'montant' => 'decimal:2',
        'tva_taux' => 'decimal:2',
        'tva_montant' => 'decimal:2',
        'montant_ttc' => 'decimal:2',
    ];

     public function service()
    {
        return $this->belongsTo(Service::class);
    }

    /**
     * Relation many-to-many vers les services attachés au devis
     */
    public function services(): BelongsToMany
    {
        return $this->belongsToMany(Service::class, 'devis_service')
                    ->withPivot(['quantite', 'prix'])
                    ->withTimestamps();
    }

    // Statuts possibles
    const STATUT_BROUILLON = 'brouillon';
    const STATUT_ENVOYE = 'envoye';
    const STATUT_VALIDE = 'valide';
    const STATUT_REFUSE = 'refuse';
    const STATUT_EXPIRE = 'expire';

    /**
     * Relation avec la facture générée
     */
    public function facture()
    {
        return $this->belongsTo(Facture::class);
    }

    /**
     * Accesseur pour montant_ht (compatibilité)
     */
    public function getMontantHtAttribute()
    {
        return $this->montant;
    }

    /**
     * Mutateur pour montant_ht (compatibilité)
     */
    public function setMontantHtAttribute($value)
    {
        $this->attributes['montant'] = $value;
    }

    /**
     * Vérifier si le devis a de la TVA
     */
    public function avecTva()
    {
        return $this->tva_taux > 0;
    }

    /**
     * Vérifier si le devis peut être facturé
     */
    public function peutEtreFacture()
    {
        return in_array($this->statut, [self::STATUT_ENVOYE, self::STATUT_VALIDE]) && !$this->facture_id;
    }

    // Générer un numéro de devis séquentiel
    public static function genererNumero()
    {
        // Récupérer le dernier devis
        $dernierDevis = self::orderBy('id', 'desc')->first();

        if (!$dernierDevis) {
            // Si aucun devis n'existe, commencer par DEV001
            return 'DEV001';
        }

        // Extraire le numéro du dernier devis
        $dernierNumero = $dernierDevis->numero;

        // Vérifier si le format est correct (DEV + nombre)
        if (preg_match('/^DEV(\d+)$/', $dernierNumero, $matches)) {
            $numeroSuivant = intval($matches[1]) + 1;
            return 'DEV' . str_pad($numeroSuivant, 3, '0', STR_PAD_LEFT);
        }

        // Si le format n'est pas correct, recommencer à DEV001
        return 'DEV001';
    }
}
