<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShipChandlerEntry extends Model
{
    use HasFactory;

    protected $fillable = [
        'numero_bon',
        'date_emission',
        'heure_emission',
        'type_entree',
        'navire_nom',
        'navire_pavillon',
        'navire_imo_mmsi',
        'port_origine',
        'date_arrivee_navire',
        'heure_arrivee_navire',
        'numero_manifeste_maritime',
        'numero_connaissement',
        'numero_conteneur',
        'transporteur',
        'agent_maritime',
        'magasin_destination',
        'receptionnaire_nom',
        'receptionnaire_fonction',
        'receptionnaire_signature',
        'statut',
        'user_id',
        // Informations logistiques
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
        'date_arrivee_navire' => 'date',
        'heure_arrivee_navire' => 'datetime:H:i',
        'heure_chargement' => 'datetime:H:i',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
