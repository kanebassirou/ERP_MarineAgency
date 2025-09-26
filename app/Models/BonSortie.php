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
}
