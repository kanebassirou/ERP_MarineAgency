<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BonSortie extends Model
{
    use HasFactory;

    protected $table = 'bons_sortie';

    protected $fillable = [
        'numero_bon',
        'date_emission',
        'heure_emission',
        'type_sortie',
        'destination_finale',
        'adresse_destination',
        'destinataire_nom',
        'reference_commande_client',
        'numero_facture_associee',
        'transporteur_externe',
        'chauffeur_nom',
        'plaque_immatriculation',
        'heure_depart',
        'statut',
        'type_emballage',
        'nombre_colis',
        'numeros_colis_scelles',
        'quai_chargement',
        'moyen_chargement',
        'heure_chargement',
    ];

    protected $casts = [
        'date_emission' => 'date',
        'heure_emission' => 'datetime:H:i',
        'heure_depart' => 'datetime:H:i',
        'heure_chargement' => 'datetime:H:i',
    ];

    public function items()
    {
        return $this->hasMany(BonSortieItem::class);
    }

    public function generateNumeroBon(): string
    {
        $year = date('Y');
        $month = date('m');
        $last = static::whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->latest('id')
            ->first();
        $seq = 1;
        if ($last && preg_match('/(\d{3})$/', (string) $last->numero_bon, $m)) {
            $seq = (int) $m[1] + 1;
        } elseif ($last) {
            $count = static::whereYear('created_at', $year)->whereMonth('created_at', $month)->count();
            $seq = $count + 1;
        }
        return sprintf('SCS%s%s%03d', $year, $month, $seq);
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function (BonSortie $bon) {
            if (empty($bon->numero_bon)) {
                $bon->numero_bon = $bon->generateNumeroBon();
            }
        });
    }
}
