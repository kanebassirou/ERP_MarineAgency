<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShipChandlerItem extends Model
{
	use HasFactory;

	protected $fillable = [
		'ship_chandler_entry_id',
		'code_article',
		'designation',
		'description',
		'code_douanier',
		'unite',
		'quantite',
		'prix_unitaire',
		'valeur_totale',
		'numero_lot',
		'numero_serie',
		'date_fabrication',
		'date_expiration',
	];

	protected $casts = [
		'date_fabrication' => 'date',
		'date_expiration' => 'date',
		'prix_unitaire' => 'decimal:2',
		'valeur_totale' => 'decimal:2',
	];

	public function entry()
	{
		return $this->belongsTo(ShipChandlerEntry::class, 'ship_chandler_entry_id');
	}
}
