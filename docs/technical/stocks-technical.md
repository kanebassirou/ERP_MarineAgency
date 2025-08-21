# 🔧 Documentation Technique - Module Stocks

## 🏗️ **Architecture**

### MVC Pattern
```
Controller (Logique métier) 
    ↓
Model (Données)
    ↓  
View (Interface utilisateur)
```

### Contrôleurs principaux

#### StockController.php
```php
// Méthodes principales
index()              // Liste des stocks avec filtres
create()             // Formulaire création
store()              // Sauvegarde nouveau stock
show($id)            // Détail d'un stock
edit($id)            // Formulaire modification
update($id)          // Mise à jour stock
destroy($id)         // Suppression
updateQuantite($id)  // Mouvement de stock (AJAX)
```

#### Logique de valorisation
```php
private function calculateValorisationByEmplacement()
{
    return Stock::selectRaw('
        emplacement,
        COUNT(*) as articles,
        SUM(quantite_actuelle * prix_unitaire) as valeur
    ')
    ->groupBy('emplacement')
    ->get();
}
```

### Modèles et relations

#### Stock.php
```php
// Relations
public function mouvements()
{
    return $this->hasMany(Mouvement::class);
}

// Accesseurs
public function getValeurTotaleAttribute()
{
    return $this->quantite_actuelle * $this->prix_unitaire;
}

public function getStatutStockAttribute()
{
    if ($this->quantite_actuelle == 0) return 'rupture';
    if ($this->quantite_actuelle <= $this->quantite_min) return 'stock_faible';
    return 'normal';
}
```

#### Mouvement.php
```php
// Relations
public function stock()
{
    return $this->belongsTo(Stock::class);
}

public function user()
{
    return $this->belongsTo(User::class);
}

// Events
protected static function boot()
{
    parent::boot();
    
    static::creating(function ($mouvement) {
        $mouvement->quantite_avant = $mouvement->stock->quantite_actuelle;
        // Calcul quantité après...
    });
}
```

## 🎨 **Frontend - Blade Components**

### Structure des vues
```blade
@extends('layouts.app')

@push('styles')
    <!-- CSS spécifique -->
@endpush

@section('content')
    <!-- Contenu principal -->
@endsection

@push('scripts')
    <!-- JavaScript spécifique -->
@endpush
```

### Composants réutilisables
```blade
<!-- Modal mouvement -->
<x-mouvement-modal :stock="$stock" />

<!-- Statut badge -->
<x-status-badge :status="$stock->statut_stock" />

<!-- Filtre composant -->
<x-stock-filters :categories="$categories" />
```

## 📊 **Base de données**

### Migrations importantes

#### Stocks table
```php
Schema::create('stocks', function (Blueprint $table) {
    $table->id();
    $table->string('code')->unique();
    $table->string('nom_produit');
    $table->text('description')->nullable();
    $table->string('categorie');
    $table->integer('quantite_actuelle')->default(0);
    $table->integer('quantite_min')->default(0);
    $table->decimal('prix_unitaire', 10, 2);
    $table->string('unite')->default('pièce');
    $table->enum('emplacement', [
        'magasin-principal', 'magasin', 'annexe', 'magasin-casse'
    ])->default('magasin-principal');
    $table->timestamps();
    
    $table->index(['emplacement', 'categorie']);
    $table->index('quantite_actuelle');
});
```

#### Mouvements table
```php
Schema::create('mouvements', function (Blueprint $table) {
    $table->id();
    $table->foreignId('stock_id')->constrained()->onDelete('cascade');
    $table->foreignId('user_id')->constrained()->onDelete('cascade');
    $table->enum('type', ['entree', 'sortie']);
    $table->integer('quantite');
    $table->string('motif');
    $table->integer('quantite_avant');
    $table->integer('quantite_apres');
    $table->timestamps();
    
    $table->index(['stock_id', 'created_at']);
    $table->index('type');
});
```

### Seeders

#### StockSeeder.php
```php
public function run()
{
    $emplacements = ['magasin-principal', 'annexe', 'magasin-casse'];
    $categories = ['Electronique', 'Informatique', 'Mobilier'];
    
    foreach (range(1, 50) as $i) {
        Stock::create([
            'code' => 'PRD' . str_pad($i, 4, '0', STR_PAD_LEFT),
            'nom_produit' => "Produit {$i}",
            'categorie' => fake()->randomElement($categories),
            'quantite_actuelle' => fake()->numberBetween(0, 100),
            'quantite_min' => fake()->numberBetween(5, 15),
            'prix_unitaire' => fake()->numberBetween(1000, 50000),
            'emplacement' => fake()->randomElement($emplacements),
        ]);
    }
}
```

## 🌐 **JavaScript et interactions**

### Modal de mouvement
```javascript
document.addEventListener('DOMContentLoaded', function() {
    const mouvementModal = document.getElementById('mouvementModal');
    
    mouvementModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        
        // Récupération des données
        const stockId = button.getAttribute('data-stock-id');
        const stockName = button.getAttribute('data-stock-name');
        
        // Mise à jour du modal
        updateModalContent(stockId, stockName);
    });
});
```

### Sélecteur d'emplacement
```javascript
const emplacementItems = document.querySelectorAll('[data-emplacement]');

emplacementItems.forEach(item => {
    item.addEventListener('click', function(e) {
        e.preventDefault();
        updateEmplacementSelection(this);
        filterStocksByEmplacement(this.dataset.emplacement);
    });
});
```

## 🔐 **Sécurité et validation**

### Validation des requêtes
```php
// StoreStockRequest.php
public function rules()
{
    return [
        'nom_produit' => 'required|string|max:255',
        'code' => 'required|string|unique:stocks,code',
        'quantite_actuelle' => 'required|integer|min:0',
        'prix_unitaire' => 'required|numeric|min:0',
        'emplacement' => 'required|in:magasin-principal,magasin,annexe,magasin-casse'
    ];
}
```

### Middleware et permissions
```php
// Dans les routes
Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('stocks', StockController::class);
});
```

## 📈 **Performance et optimisation**

### Requêtes optimisées
```php
// Éviter N+1 queries
$stocks = Stock::with(['mouvements.user'])
    ->select(['id', 'code', 'nom_produit', 'quantite_actuelle'])
    ->paginate(15);

// Index database
$table->index(['emplacement', 'categorie']);
$table->index('quantite_actuelle');
```

### Cache des statistiques
```php
// Cache des données de valorisation
$valorisation = Cache::remember('valorisation_stocks', 3600, function () {
    return $this->calculateValorisationByEmplacement();
});
```

## 🧪 **Tests unitaires**

### StockTest.php
```php
/** @test */
public function it_can_create_a_stock()
{
    $stockData = [
        'nom_produit' => 'Test Product',
        'code' => 'TEST001',
        'quantite_actuelle' => 10,
        'prix_unitaire' => 1000
    ];
    
    $stock = Stock::create($stockData);
    
    $this->assertDatabaseHas('stocks', $stockData);
}

/** @test */
public function it_calculates_stock_status_correctly()
{
    $stock = Stock::factory()->create([
        'quantite_actuelle' => 0
    ]);
    
    $this->assertEquals('rupture', $stock->statut_stock);
}
```

### MouvementTest.php
```php
/** @test */
public function it_updates_stock_quantity_on_movement()
{
    $stock = Stock::factory()->create(['quantite_actuelle' => 50]);
    
    Mouvement::create([
        'stock_id' => $stock->id,
        'type' => 'sortie',
        'quantite' => 10,
        'motif' => 'Test'
    ]);
    
    $this->assertEquals(40, $stock->fresh()->quantite_actuelle);
}
```

## 🚀 **Déploiement**

### Checklist pré-déploiement
- [ ] Tests unitaires passent
- [ ] Migrations à jour
- [ ] Seeders fonctionnels
- [ ] Assets compilés (`npm run prod`)
- [ ] Cache clear (`php artisan cache:clear`)
- [ ] Config optimisée (`php artisan config:cache`)

### Variables d'environnement production
```env
APP_ENV=production
APP_DEBUG=false
CACHE_DRIVER=redis
SESSION_DRIVER=redis
QUEUE_CONNECTION=redis
```
