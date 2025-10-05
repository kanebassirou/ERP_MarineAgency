<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class NotificationNoteFrais extends Model
{
    use HasFactory;

    protected $table = 'notifications_notes_frais';

    protected $fillable = [
        'note_frais_id',
        'utilisateur_id',
        'type',
        'titre',
        'message',
        'lue',
        'date_lecture'
    ];

    protected $casts = [
        'lue' => 'boolean',
        'date_lecture' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // Relations
    public function noteFrais()
    {
        return $this->belongsTo(NoteFrais::class, 'note_frais_id');
    }

    public function utilisateur()
    {
        return $this->belongsTo(User::class, 'utilisateur_id');
    }

    // Scopes
    public function scopeNonLues($query)
    {
        return $query->where('lue', false);
    }

    public function scopeLues($query)
    {
        return $query->where('lue', true);
    }

    public function scopePourUtilisateur($query, $userId)
    {
        return $query->where('utilisateur_id', $userId);
    }

    public function scopeParType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeRecentes($query, $jours = 30)
    {
        return $query->where('created_at', '>=', Carbon::now()->subDays($jours));
    }

    // Méthodes
    public function marquerCommeLue()
    {
        $this->update([
            'lue' => true,
            'date_lecture' => now()
        ]);
    }

    public function estLue()
    {
        return $this->lue;
    }

    // Méthodes statiques utiles
    public static function creerNotification($noteFraisId, $userId, $type, $titre, $message)
    {
        return self::create([
            'note_frais_id' => $noteFraisId,
            'utilisateur_id' => $userId,
            'type' => $type,
            'titre' => $titre,
            'message' => $message,
            'lue' => false
        ]);
    }

    public static function marquerToutesCommeLues($userId)
    {
        return self::where('utilisateur_id', $userId)
            ->where('lue', false)
            ->update([
                'lue' => true,
                'date_lecture' => now()
            ]);
    }

    public static function compterNonLues($userId)
    {
        return self::where('utilisateur_id', $userId)
            ->where('lue', false)
            ->count();
    }

    public static function getRecentes($userId, $limite = 10)
    {
        return self::with(['noteFrais', 'noteFrais.employe'])
            ->where('utilisateur_id', $userId)
            ->orderBy('created_at', 'desc')
            ->limit($limite)
            ->get();
    }
}