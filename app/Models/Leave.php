<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Leave extends Model
{
    protected $fillable = ['employee_id', 'date_debut', 'date_fin', 'motif', 'statut'];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}

