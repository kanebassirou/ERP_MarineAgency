<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Depense extends Model
{
    use HasFactory;

    protected $table = 'depenses';

    protected $fillable = [
        'note_frais_id', 'type_depense_id', 'description', 'montant_ht',
        'avec_tva', 'taux_tva', 'montant_tva', 'montant_ttc',
        'moyen_paiement', 'justificatif', 'date_depense'
    ];

    protected $casts = [
        'date_depense' => 'date',
        'montant_ht' => 'decimal:2',
        'montant_tva' => 'decimal:2',
        'montant_ttc' => 'decimal:2',
        'taux_tva' => 'decimal:2',
        'avec_tva' => 'boolean',
    ];

    public function noteFrais()
    {
        return $this->belongsTo(NoteFrais::class, 'note_frais_id');
    }

    public function typeDepense()
    {
        return $this->belongsTo(TypeDepense::class, 'type_depense_id');
    }
}
