<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class CourrierSortant extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'courriers_sortants';

    protected $fillable = [
        'reference_number',
        'from',
        'on_behalf_of_receivers',
        'to_name',
        'to_vessel',
        'to_title',
        'recipient_email',
        'subject',
        'body',
        'place',
        'letter_date',
        'salutation',
        'signed_by',
        'signed_title',
        'signed_on_behalf_of',
        'status',
        'pdf_path',
        'attachments',
        'template_type',
        'template_data',
    ];

    protected $casts = [
        'letter_date' => 'date',
        'attachments' => 'array',
        'template_data' => 'array',
    ];

    /**
     * Générer un numéro de référence unique
     */
    public static function generateReferenceNumber(): string
    {
        $year = date('y');
        $prefix = 'CAE-LOP';

        // Récupérer le dernier numéro de l'année
        $lastCourrier = self::whereYear('created_at', date('Y'))
            ->orderBy('id', 'desc')
            ->first();

        if ($lastCourrier && preg_match('/(\d+)-' . $year . '/', $lastCourrier->reference_number, $matches)) {
            $nextNumber = intval($matches[1]) + 1;
        } else {
            $nextNumber = 1;
        }

        return sprintf('%s/%03d-%s/MIT', $prefix, $nextNumber, $year);
    }

    /**
     * Scope pour les courriers non archivés
     */
    public function scopeActive($query)
    {
        return $query->where('status', '!=', 'archived');
    }

    /**
     * Scope pour les brouillons
     */
    public function scopeDrafts($query)
    {
        return $query->where('status', 'draft');
    }

    /**
     * Scope pour les courriers envoyés
     */
    public function scopeSent($query)
    {
        return $query->where('status', 'sent');
    }

    /**
     * Formater la date pour l'affichage
     */
    public function getFormattedDateAttribute(): string
    {
        return $this->letter_date->format('d F Y');
    }
}
