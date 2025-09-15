<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompteComptable extends Model
{
    use HasFactory;

    protected $table = 'comptes_comptables';

    protected $fillable = ['code','intitule','type','actif'];

    // Relations
    public function ecrituresDebit() { return $this->hasMany(EcritureComptable::class, 'compte_debit_id'); }
    public function ecrituresCredit() { return $this->hasMany(EcritureComptable::class, 'compte_credit_id'); }

    // Calculs comptables
    public function getSoldeAttribute()
    {
        $debit = $this->ecrituresDebit()->sum('montant');
        $credit = $this->ecrituresCredit()->sum('montant');
        return $debit - $credit;
    }

    public function getSoldeDebitAttribute()
    {
        return max(0, $this->solde);
    }

    public function getSoldeCreditAttribute()
    {
        return max(0, -$this->solde);
    }
}
