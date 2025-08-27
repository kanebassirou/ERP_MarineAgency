<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContractType extends Model
{
    protected $fillable = ['nom', 'description', 'jours_conges_annuels'];

    public function contracts()
    {
        return $this->hasMany(Contract::class);
    }
}
