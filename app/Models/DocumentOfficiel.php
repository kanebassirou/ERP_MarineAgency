<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class DocumentOfficiel extends Model
{
    use HasFactory;

    protected $table = 'documents_officiels';

    protected $fillable = [
        'type',
        'numero_document',
        'objet',
        'employee_id',
        'nom_beneficiaire',
        'prenom_beneficiaire',
        'date_naissance_beneficiaire',
        'poste_beneficiaire',
        'matricule_beneficiaire',
        'contenu',
        'date_debut',
        'date_fin',
        'lieu',
        'responsable',
        'poste_responsable',
        'fichier',
        'created_by',
        'date_emission',
        'statut',
        'observations'
    ];

    protected $casts = [
        'date_naissance_beneficiaire' => 'date',
        'date_debut' => 'date',
        'date_fin' => 'date',
        'date_emission' => 'date',
    ];

    /**
     * Relations
     */
    public function employee()
    {
        // Changé pour pointer vers le modèle User au lieu d'Employee
        return $this->belongsTo(User::class, 'employee_id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Accesseurs
     */
    public function getNomCompletBeneficiaireAttribute()
    {
        return $this->prenom_beneficiaire . ' ' . $this->nom_beneficiaire;
    }

    public function getTypeFormatteAttribute()
    {
        return ucfirst($this->type);
    }

    public function getStatutFormatteAttribute()
    {
        $statuts = [
            'brouillon' => 'Brouillon',
            'finalise' => 'Finalisé',
            'envoye' => 'Envoyé'
        ];

        return $statuts[$this->statut] ?? $this->statut;
    }

    public function getDateEmissionFormatteeAttribute()
    {
        return $this->date_emission ? $this->date_emission->format('d/m/Y') : '';
    }

    /**
     * Scopes
     */
    public function scopeAttestations($query)
    {
        return $query->where('type', 'attestation');
    }

    public function scopeCertificats($query)
    {
        return $query->where('type', 'certificat');
    }

    public function scopeFinalises($query)
    {
        return $query->where('statut', 'finalise');
    }

    public function scopeBrouillons($query)
    {
        return $query->where('statut', 'brouillon');
    }

    /**
     * Méthodes utilitaires
     */
    public static function generateNumeroDocument($type = 'attestation')
    {
        $year = date('Y');
        $prefix = strtoupper($type) === 'ATTESTATION' ? 'ATT' : 'CERT';
        
        // Compter le nombre de documents du même type créés cette année
        $count = self::where('type', $type)
                    ->whereYear('created_at', $year)
                    ->count() + 1;
        
        return sprintf('%s-%s-%04d', $prefix, $year, $count);
    }

    public function estModifiable()
    {
        return $this->statut === 'brouillon';
    }

    public function estFinalise()
    {
        return $this->statut === 'finalise';
    }

    public function peutEtreEnvoye()
    {
        return $this->statut === 'finalise' && $this->fichier;
    }

    /**
     * Événements du modèle
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($document) {
            if (!$document->numero_document) {
                $document->numero_document = self::generateNumeroDocument($document->type);
            }
            
            if (!$document->date_emission) {
                $document->date_emission = now();
            }
        });

        static::deleting(function ($document) {
            // Supprimer le fichier PDF associé
            if ($document->fichier && file_exists(storage_path('app/public/' . $document->fichier))) {
                unlink(storage_path('app/public/' . $document->fichier));
            }
        });
    }
}