<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JournalComptable extends Model
{
    use HasFactory;

    protected $table = 'journaux_comptables';

    protected $fillable = ['code','intitule'];
}
