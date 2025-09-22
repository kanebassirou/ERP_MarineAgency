<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class CourrierEntrant extends Model
{
    use HasFactory;

    protected $table = 'courriers_entrants';

    protected $fillable = [
        'numero_reference',
        'date_reception',
        'nom_expediteur',
        'coordonnees_expediteur',
        'objet_courrier',
        'type_courrier',
        'mode_reception',
        'service_destinataire',
        'reference_expediteur',
        'pieces_jointes',
        'statut',
        'observations'
    ];

    protected $casts = [
        'date_reception' => 'date',
        'pieces_jointes' => 'array'
    ];

    // Constantes pour les énumérations
    const TYPE_COURRIER = [
        'lettre_simple' => 'Lettre simple',
        'recommande' => 'Recommandé',
        'email_imprime' => 'Email imprimé',
        'fax' => 'Fax',
        'courrier_express' => 'Courrier express',
        'autre' => 'Autre'
    ];

    const MODE_RECEPTION = [
        'poste' => 'Poste',
        'email' => 'Email',
        'depot_physique' => 'Dépôt physique',
        'coursier' => 'Coursier',
        'fax' => 'Fax',
        'autre' => 'Autre'
    ];

    const STATUT = [
        'nouveau' => 'Nouveau',
        'en_cours' => 'En cours de traitement',
        'traite' => 'Traité',
        'archive' => 'Archivé'
    ];

    /**
     * Générer automatiquement le numéro de référence
     */
    public static function generateNumeroReference()
    {
        $year = Carbon::now()->year;
        $lastCourrier = self::whereYear('created_at', $year)
            ->orderBy('id', 'desc')
            ->first();

        if ($lastCourrier) {
            $lastNumber = intval(substr($lastCourrier->numero_reference, -3));
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return 'CE-' . $year . '-' . str_pad($newNumber, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Scope pour filtrer par statut
     */
    public function scopeByStatut($query, $statut)
    {
        return $query->where('statut', $statut);
    }

    /**
     * Scope pour filtrer par période
     */
    public function scopeByPeriod($query, $dateDebut, $dateFin)
    {
        return $query->whereBetween('date_reception', [$dateDebut, $dateFin]);
    }

    /**
     * Accessor pour le type de courrier formaté
     */
    public function getTypeCourrierLabelAttribute()
    {
        return self::TYPE_COURRIER[$this->type_courrier] ?? $this->type_courrier;
    }

    /**
     * Accessor pour le mode de réception formaté
     */
    public function getModeReceptionLabelAttribute()
    {
        return self::MODE_RECEPTION[$this->mode_reception] ?? $this->mode_reception;
    }

    /**
     * Accessor pour le statut formaté
     */
    public function getStatutLabelAttribute()
    {
        return self::STATUT[$this->statut] ?? $this->statut;
    }

    /**
     * Accessor pour la classe CSS du statut
     */
    public function getStatutClassAttribute()
    {
        return match($this->statut) {
            'nouveau' => 'badge bg-primary',
            'en_cours' => 'badge bg-warning',
            'traite' => 'badge bg-success',
            'archive' => 'badge bg-secondary',
            default => 'badge bg-light'
        };
    }
}