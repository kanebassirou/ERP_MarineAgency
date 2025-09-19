<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Navire
 * 
 * @package App\Models
 * @property int $id
 * @property string $nom
 * @property string $type
 * @property string|null $port_immatriculation
 * @property string|null $pavillon
 * @property string|null $indicatif_appel
 * @property string|null $numero_omi
 * @property string|null $mmsi
 * @property string|null $numero_officiel
 * @property float|null $loa
 * @property string|null $nom_capitaine
 * @property string|null $email_capitaine
 * @property string|null $telephone_capitaine
 * @property float|null $soutes
 * @property float|null $fo
 * @property float|null $do
 * @property float|null $fw
 * @property float|null $drafts_av
 * @property float|null $drafts_aft
 * @property float|null $cargaison_totale
 * @property float|null $cargaison_decharger
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
class Navire extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'navires';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nom',
        'type',
        'port_immatriculation',
        'pavillon',
        'indicatif_appel',
        'numero_omi',
        'mmsi',
        'numero_officiel',
        'loa',
        'nom_capitaine',
        'email_capitaine',
        'telephone_capitaine',
        'soutes',
        'fo',
        'do',
        'fw',
        'drafts_av',
        'drafts_aft',
        'cargaison_totale',
        'cargaison_decharger',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'loa' => 'decimal:2',
        'soutes' => 'decimal:2',
        'fo' => 'decimal:2',
        'do' => 'decimal:2',
        'fw' => 'decimal:2',
        'drafts_av' => 'decimal:2',
        'drafts_aft' => 'decimal:2',
        'cargaison_totale' => 'decimal:2',
        'cargaison_decharger' => 'decimal:2',
    ];

    /**
     * Get the ship types available in the system.
     *
     * @return array<string>
     */
    public static function getShipTypes(): array
    {
        return [
            'Cargo',
            'Pétrolier',
            'Porte-conteneurs',
            'Vraquier',
            'Passagers',
            'Pêche',
            'Autres',
        ];
    }

    /**
     * Get the available flags (pavillons).
     *
     * @return array<string>
     */
    public static function getFlags(): array
    {
        return [
            'Sénégal',
            'Mauritanie',
            'Mali',
            'Guinée',
            'Côte d\'Ivoire',
            'Ghana',
            'Burkina Faso',
            'Niger',
        ];
    }

    /**
     * Get the ship's formatted display name.
     *
     * @return string
     */
    public function getDisplayNameAttribute(): string
    {
        return "{$this->nom} ({$this->type})";
    }

    /**
     * Check if the ship has complete captain information.
     *
     * @return bool
     */
    public function hasCompleteCaptainInfo(): bool
    {
        return !empty($this->nom_capitaine) && 
               !empty($this->email_capitaine) && 
               !empty($this->telephone_capitaine);
    }

    /**
     * Get the total fuel capacity.
     *
     * @return float
     */
    public function getTotalFuelCapacity(): float
    {
        return ($this->soutes ?? 0) + ($this->fo ?? 0) + ($this->do ?? 0);
    }

    /**
     * Scope query to filter by ship type.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $type
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope query to filter by flag.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $flag
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeWithFlag($query, string $flag)
    {
        return $query->where('pavillon', $flag);
    }

    /**
     * Relationship with horaires (schedules).
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function horaires()
    {
        return $this->hasMany(Horaire::class);
    }

    /**
     * Relationship with observations and operational remarks.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function observations()
    {
        return $this->hasMany(Observation::class);
    }

    /**
     * Relationship with daily status reports.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function dailyStatusReports()
    {
        return $this->hasMany(DailyStatusReport::class);
    }

    // public function dailyStatuses()
    // {
    //     return $this->hasMany(NavireDailyStatus::class);
    // }
}
