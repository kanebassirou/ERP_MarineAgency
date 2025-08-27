<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalaryAdvance extends Model
{
    protected $fillable = ['employee_id', 'montant', 'date_avance', 'motif', 'rembourse'];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
