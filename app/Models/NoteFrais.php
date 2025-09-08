<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class NoteFrais extends Model
{
    use HasFactory;

    protected $table = 'notes_frais';

    protected $fillable = [
        'numero',
        'employe_id',
        'date',
        'objet',
        'description',
        'statut',
        'date_soumission',
        'date_validation',
        'validee_par',
        'date_refus',
        'refusee_par',          
        'motif_refus',
        'date_remboursement',
        'remboursee_par',
        'justificatif',
    ];

    protected $casts = [
        'date' => 'date',
        'date_soumission' => 'datetime',
        'date_validation' => 'datetime',
        'date_refus' => 'datetime',
        'date_remboursement' => 'datetime',
        'montant_ht' => 'decimal:2',
        'montant_tva' => 'decimal:2',
        'montant_ttc' => 'decimal:2'
    ];

    // Constantes pour les statuts
    const STATUT_BROUILLON = 'brouillon';
    const STATUT_SOUMISE = 'soumise';
    const STATUT_VALIDEE = 'validee';
    const STATUT_REFUSEE = 'refusee';
    const STATUT_REMBOURSEE = 'remboursee';

    // Liste des statuts possibles
    public static function getStatuts()
    {
        return [
            self::STATUT_BROUILLON => 'Brouillon',
            self::STATUT_SOUMISE => 'Soumise',
            self::STATUT_VALIDEE => 'Validée',
            self::STATUT_REFUSEE => 'Refusée',
            self::STATUT_REMBOURSEE => 'Remboursée'
        ];
    }

    // Relations
    public function employe()
    {
        return $this->belongsTo(Employee::class, 'employe_id');
    }

    public function depenses()
    {
        return $this->hasMany(Depense::class, 'note_frais_id');
    }

     // ✅ Totaux dynamiques (pas stockés dans la table)
    public function getTotalHtAttribute()
    {
        return $this->depenses->sum('montant_ht');
    }

    public function getTotalTvaAttribute()
    {
        return $this->depenses->sum('montant_tva');
    }

    public function getTotalTtcAttribute()
    {
        return $this->depenses->sum('montant_ttc');
    }

    public function validateur()
    {
        return $this->belongsTo(User::class, 'validee_par');
    }

    public function refuseur()
    {
        return $this->belongsTo(User::class, 'refusee_par');
    }

    public function rembourseur()
    {
        return $this->belongsTo(User::class, 'remboursee_par');
    }

    // Accesseurs pour les badges de statut
    public function getStatutBadgeAttribute()
    {
        $badges = [
            self::STATUT_BROUILLON => 'bg-secondary',
            self::STATUT_SOUMISE => 'bg-warning',
            self::STATUT_VALIDEE => 'bg-success',
            self::STATUT_REFUSEE => 'bg-danger',
            self::STATUT_REMBOURSEE => 'bg-primary'
        ];

        return $badges[$this->statut] ?? 'bg-secondary';
    }

    public function getStatutLibelleAttribute()
    {
        $libelles = self::getStatuts();
        return $libelles[$this->statut] ?? 'Inconnu';
    }

    // Scopes pour filtrer par statut
    public function scopeBrouillon($query)
    {
        return $query->where('statut', self::STATUT_BROUILLON);
    }

    public function scopeSoumise($query)
    {
        return $query->where('statut', self::STATUT_SOUMISE);
    }

    public function scopeValidee($query)
    {
        return $query->where('statut', self::STATUT_VALIDEE);
    }

    public function scopeRefusee($query)
    {
        return $query->where('statut', self::STATUT_REFUSEE);
    }

    public function scopeRemboursee($query)
    {
        return $query->where('statut', self::STATUT_REMBOURSEE);
    }

    // Scopes pour les dates
    public function scopePourPeriode($query, $dateDebut, $dateFin)
    {
        return $query->whereBetween('date', [$dateDebut, $dateFin]);
    }

    public function scopePourMois($query, $annee, $mois)
    {
        return $query->whereYear('date', $annee)->whereMonth('date', $mois);
    }

    public function scopePourEmploye($query, $employeId)
    {
        return $query->where('employe_id', $employeId);
    }

    // Méthodes de vérification de statut
    public function estBrouillon()
    {
        return $this->statut === self::STATUT_BROUILLON;
    }

    public function estSoumise()
    {
        return $this->statut === self::STATUT_SOUMISE;
    }

    public function estValidee()
    {
        return $this->statut === self::STATUT_VALIDEE;
    }

    public function estRefusee()
    {
        return $this->statut === self::STATUT_REFUSEE;
    }

    public function estRemboursee()
    {
        return $this->statut === self::STATUT_REMBOURSEE;
    }

    // Méthodes pour les transitions de statut
    public function peutEtreModifiee()
    {
        return $this->estBrouillon();
    }

    public function peutEtreSoumise()
    {
        return $this->estBrouillon() && $this->depenses()->count() > 0;
    }

        public function peutEtreValidee()
    {
        return $this->estSoumise();
    }

    public function peutEtreRefusee()
    {
        return $this->estSoumise();
    }

    public function peutEtreRemboursee()
    {
        return $this->estValidee();
    }

    public function peutEtreSupprimee()
    {
        return $this->estBrouillon(); // Tu peux ajouter d'autres conditions selon tes règles métier
    }

    public function soumettre()
    {
        if (!$this->peutEtreSoumise()) {
            throw new \Exception("La note de frais ne peut pas être soumise.");
        }

        $this->update([
            'statut' => self::STATUT_SOUMISE,
            'date_soumission' => now(),
        ]);
    }

    public function valider($userId)
    {
        if (!$this->peutEtreValidee()) {
            throw new \Exception("La note de frais ne peut pas être validée.");
        }

        $this->update([
            'statut' => self::STATUT_VALIDEE,
            'date_validation' => now(),
            'validee_par' => $userId,
        ]);
    }

    public function refuser($userId, $motif)
    {
        if (!$this->peutEtreRefusee()) {
            throw new \Exception("La note de frais ne peut pas être refusée.");
        }

        $this->update([
            'statut' => self::STATUT_REFUSEE,
            'date_refus' => now(),
            'refusee_par' => $userId,
            'motif_refus' => $motif,
        ]);
    }

    public function rembourser($userId)
    {
        if (!$this->peutEtreRemboursee()) {
            throw new \Exception("La note de frais ne peut pas être remboursée.");
        }

        $this->update([
            'statut' => self::STATUT_REMBOURSEE,
            'date_remboursement' => now(),
            'remboursee_par' => $userId,
        ]);
    }
 }