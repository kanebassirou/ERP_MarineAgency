<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourrierTemplate extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'nom',
        'description',
        'objet',
        'contenu',
        'variables',
        'actif',
        'utilisation_count'
    ];

    protected $casts = [
        'variables' => 'array',
        'actif' => 'boolean',
        'utilisation_count' => 'integer',
    ];

    public function category()
    {
        return $this->belongsTo(TemplateCategory::class, 'category_id');
    }

    public function courriers()
    {
        return $this->hasMany(CourrierNormal::class, 'template_id');
    }

    public function scopeActif($query)
    {
        return $query->where('actif', true);
    }

    public function scopePopulaire($query)
    {
        return $query->orderBy('utilisation_count', 'desc');
    }

    public function incrementUtilisation()
    {
        $this->increment('utilisation_count');
    }

    /**
     * Remplace les variables dans le contenu
     */
    public function replaceVariables(array $data)
    {
        $contenu = $this->contenu;
        $objet = $this->objet;

        foreach ($data as $key => $value) {
            $contenu = str_replace('{' . $key . '}', $value, $contenu);
            $objet = str_replace('{' . $key . '}', $value, $objet);
        }

        return [
            'objet' => $objet,
            'contenu' => $contenu
        ];
    }

    /**
     * Extrait les variables du template
     */
    public function extractVariables()
    {
        preg_match_all('/{([^}]+)}/', $this->contenu . ' ' . $this->objet, $matches);
        return array_unique($matches[1]);
    }
}