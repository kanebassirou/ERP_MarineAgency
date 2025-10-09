<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TemplateCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'description',
        'icone',
        'couleur',
        'actif',
        'ordre'
    ];

    protected $casts = [
        'actif' => 'boolean',
    ];

    public function templates()
    {
        return $this->hasMany(CourrierTemplate::class, 'category_id');
    }

    public function templatesActifs()
    {
        return $this->hasMany(CourrierTemplate::class, 'category_id')->where('actif', true);
    }
}