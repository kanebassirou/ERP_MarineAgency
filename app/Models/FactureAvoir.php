<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FactureAvoir extends Model
{
    use HasFactory;
    protected $table = 'facture_avoirs';
    protected $fillable = [
        'numero_avoir',
        'facture_id',
        'montant',
        'motif',
        'date_avoir',
        'user_id',
    ];
    public function facture()
    {
        return $this->belongsTo(Facture::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
