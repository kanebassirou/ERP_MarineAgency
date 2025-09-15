<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EcritureComptable extends Model
{
    use HasFactory;

    protected $table = 'ecritures_comptables';

    protected $fillable = [
        'journal_id','date_ecriture',
        'compte_debit_id','compte_credit_id',
        'montant','reference','description','origin_type','origin_id','meta'
    ];

    protected $casts = ['meta' => 'array', 'date_ecriture' => 'date'];

    public function journal() { return $this->belongsTo(JournalComptable::class, 'journal_id'); }
    public function compteDebit() { return $this->belongsTo(CompteComptable::class, 'compte_debit_id'); }
    public function compteCredit() { return $this->belongsTo(CompteComptable::class, 'compte_credit_id'); }
    public function origin() { return $this->morphTo(); }
}
