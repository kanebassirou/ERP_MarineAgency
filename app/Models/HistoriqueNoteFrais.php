<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HistoriqueNoteFrais extends Model
{
    use HasFactory;

    protected $table = 'historique_notes_frais';

    protected $fillable = [
        'note_frais_id', 'action', 'statut_precedent', 'nouveau_statut',
        'commentaire', 'utilisateur_id'
    ];

    public function noteFrais()
    {
        return $this->belongsTo(NoteFrais::class, 'note_frais_id');
    }

    public function utilisateur()
    {
        return $this->belongsTo(User::class, 'utilisateur_id');
    }
}