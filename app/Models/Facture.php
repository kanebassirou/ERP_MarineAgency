<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class Facture extends Model
{
    use HasFactory;

    protected $fillable = [
        'numero_facture',
        'devis_id',
        'achat_id',
        'fournisseur_id',
        'client',
        'type', // 'Pro Forma', 'Avec TVA', 'Sans TVA'
        'date_facture',
        'date_echeance',
        'due_date', // Date d'Ã©chÃ©ance pour calcul automatique "en retard"
        'montant_ht',
        'tva', // Champ existant dans la table
        'tva_taux', // Nouveau champ
        'tva_montant', // Nouveau champ
        'montant_ttc',
        'montant_paye', // Montant dÃ©jÃ  payÃ©
        'solde_restant', // Solde restant Ã  payer
        'statut_paiement',
        'statut_facture',
        'statut_version', // Version du statut pour l'historique
        'description',
        'notes',
        'fichier_facture',
        'facture_originale_id', // Pour les avoirs, référence à la facture d'origine
        'motif_avoir', // Motif de l'avoir
        'montant' // Montant de l'avoir
    ];

    protected $casts = [
        'date_facture' => 'date',
        'date_echeance' => 'date',
        'due_date' => 'date',
        'montant_ht' => 'decimal:2',
        'tva' => 'decimal:2', // Champ existant
        'tva_taux' => 'decimal:2',
        'tva_montant' => 'decimal:2',
        'montant_ttc' => 'decimal:2',
        'montant_paye' => 'decimal:2',
        'solde_restant' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Types de factures
    const TYPE_PRO_FORMA = 'Pro Forma';
    const TYPE_AVEC_TVA = 'Avec TVA';
    const TYPE_SANS_TVA = 'Sans TVA';
    const TYPE_AVOIR = 'Avoir';

    // Statuts de facture
    const STATUT_BROUILLON = 'Brouillon';
    const STATUT_PRETE = 'PrÃªte';
    const STATUT_ENVOYEE = 'EnvoyÃ©e';
    const STATUT_PAYEE = 'PayÃ©e';
    const STATUT_PARTIELLEMENT_PAYEE = 'Partiellement payÃ©e';
    const STATUT_EN_RETARD = 'En retard';
    const STATUT_ANNULEE = 'AnnulÃ©e';

    // Statuts spÃ©cifiques aux factures Pro Forma
    const STATUT_PRO_FORMA_ACCEPTEE = 'AcceptÃ©e';
    const STATUT_PRO_FORMA_CONVERTIE = 'Convertie';

    // Matrice des transitions autorisÃ©es pour factures normales
    const TRANSITIONS_AUTORISEES = [
        self::STATUT_BROUILLON => [self::STATUT_PRETE, self::STATUT_ENVOYEE, self::STATUT_PAYEE, self::STATUT_EN_RETARD, self::STATUT_ANNULEE],
        self::STATUT_PRETE => [self::STATUT_ENVOYEE, self::STATUT_ANNULEE],
        self::STATUT_ENVOYEE => [self::STATUT_PAYEE, self::STATUT_PARTIELLEMENT_PAYEE, self::STATUT_EN_RETARD, self::STATUT_ANNULEE],
        self::STATUT_PARTIELLEMENT_PAYEE => [self::STATUT_PAYEE, self::STATUT_EN_RETARD, self::STATUT_ANNULEE],
        self::STATUT_EN_RETARD => [self::STATUT_PAYEE, self::STATUT_PARTIELLEMENT_PAYEE, self::STATUT_ANNULEE],
        self::STATUT_PAYEE => [self::STATUT_ANNULEE], // PossibilitÃ© d'annuler une facture payÃ©e (avoir)
        self::STATUT_ANNULEE => [], // Statut final
    ];

    // Matrice des transitions autorisÃ©es pour factures Pro Forma (workflow simplifiÃ©)
    const TRANSITIONS_PRO_FORMA = [
        self::STATUT_BROUILLON => [self::STATUT_ENVOYEE, self::STATUT_ANNULEE],
        self::STATUT_ENVOYEE => [self::STATUT_BROUILLON, self::STATUT_ANNULEE], // PossibilitÃ© de revenir en brouillon pour modification
        self::STATUT_ANNULEE => [], // Statut final
    ];

    /**
     * Relation avec le devis
     */
    public function devis(): BelongsTo
    {
        return $this->belongsTo(Devis::class);
    }

    /**
     * Relation avec l'achat
     */
    public function achat(): BelongsTo
    {
        return $this->belongsTo(Achat::class);
    }

    /**
     * Relation avec le fournisseur
     */
    public function fournisseur(): BelongsTo
    {
        return $this->belongsTo(Fournisseur::class);
    }

    /**
     * Relation avec l'historique des statuts
     */
    public function factureStatusHistory()
    {
        return $this->hasMany(FactureStatusHistory::class);
    }

    /**
     * Relation avec la facture originale (pour les avoirs)
     */
    public function factureOriginale()
    {
        return $this->belongsTo(Facture::class, 'facture_originale_id');
    }

    /**
     * Relation avec les avoirs liés à cette facture
     */
    public function avoirs()
    {
        return $this->hasMany(Facture::class, 'facture_originale_id');
    }

    /**
     * Pourboires liés à cette facture
     */
    public function pourboires()
    {
        return $this->hasMany(Pourboire::class);
    }

    /**
     * Obtenir l'historique des statuts ordonnÃ© par date
     */
    public function getHistoriqueStatuts()
    {
    return $this->factureStatusHistory()
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * VÃ©rifier si une transition de statut est autorisÃ©e
     */
    public function transitionAutorisee(string $nouveauStatut): bool
    {
        $statutActuel = $this->statut_facture ?? self::STATUT_BROUILLON;

        if (!isset(self::TRANSITIONS_AUTORISEES[$statutActuel])) {
            return false;
        }

        return in_array($nouveauStatut, self::TRANSITIONS_AUTORISEES[$statutActuel]);
    }

    /**
     * Mettre Ã  jour le statut avec validation et journalisation
     */
    public function updateStatus(string $nouveauStatut, ?string $commentaire = null, ?int $userId = null): bool
    {
        $ancienStatut = $this->statut_facture ?? self::STATUT_BROUILLON;

        // VÃ©rifier si la transition est autorisÃ©e
        if (!$this->transitionAutorisee($nouveauStatut)) {
            throw new \InvalidArgumentException(
                "Transition non autorisÃ©e de '{$ancienStatut}' vers '{$nouveauStatut}'"
            );
        }

        // Calculer le solde restant
        $this->calculerSoldeRestant();

        // Mettre Ã  jour le statut
        $this->update([
            'statut_facture' => $nouveauStatut,
            'statut_version' => $this->statut_version + 1,
            'due_date' => $this->due_date ?? $this->date_echeance,
        ]);

        // Enregistrer dans l'historique
        FactureStatusHistory::enregistrer(
            $this,
            $ancienStatut,
            $nouveauStatut,
            $userId,
            $commentaire
        );

        return true;
    }

    /**
     * Enregistrer un paiement et mettre Ã  jour le statut
     */
    public function recordPayment(
        float $montant,
        string $methodePaiement = 'Virement',
        ?string $commentaire = null,
        ?int $userId = null
    ): bool {
        if ($montant <= 0) {
            throw new \InvalidArgumentException('Le montant du paiement doit Ãªtre positif');
        }

        $ancienStatut = $this->statut_facture ?? self::STATUT_BROUILLON;
        $nouveauMontantPaye = $this->montant_paye + $montant;

        // Ne pas accepter un paiement supÃ©rieur au montant dÃ»
        if ($nouveauMontantPaye > $this->montant_ttc) {
            throw new \InvalidArgumentException('Le montant du paiement dÃ©passe le montant dÃ»');
        }

        // Calculer le nouveau statut
        $nouveauStatut = $this->determinerStatutApresPayment($nouveauMontantPaye);

        // Mettre Ã  jour les montants
        $this->update([
            'montant_paye' => $nouveauMontantPaye,
            'solde_restant' => $this->montant_ttc - $nouveauMontantPaye,
            'statut_facture' => $nouveauStatut,
            'statut_version' => $this->statut_version + 1,
        ]);

        // Enregistrer le paiement dans l'historique
        FactureStatusHistory::enregistrer(
            $this,
            $ancienStatut,
            $nouveauStatut,
            $userId,
            $commentaire ?? "Paiement de {$montant} â‚¬ par {$methodePaiement}",
            $montant,
            $methodePaiement
        );

        // Comptabilité: enregistrer l'écriture de paiement (non bloquant)
        try {
            app(\App\Services\AccountingService::class)
                ->enregistrerPaiementFacture($this, $montant, $methodePaiement);
        } catch (\Throwable $e) {
            Log::warning('Écriture comptable paiement échouée: ' . $e->getMessage());
        }

        return true;
    }

    /**
     * Calculer le solde restant
     */
    public function calculerSoldeRestant(): void
    {
        $this->solde_restant = $this->montant_ttc - $this->montant_paye;
    }

    /**
     * DÃ©terminer le statut aprÃ¨s paiement
     */
    private function determinerStatutApresPayment(float $nouveauMontantPaye): string
    {
        if ($nouveauMontantPaye >= $this->montant_ttc) {
            return self::STATUT_PAYEE;
        } elseif ($nouveauMontantPaye > 0) {
            return self::STATUT_PARTIELLEMENT_PAYEE;
        } else {
            return $this->statut_facture ?? self::STATUT_BROUILLON;
        }
    }

    /**
     * VÃ©rifier si la facture est en retard
     */
    public function estEnRetard(): bool
    {
        $dateEcheance = $this->due_date ?? $this->date_echeance;
        return $dateEcheance &&
               $dateEcheance->isPast() &&
               in_array($this->statut_facture, [self::STATUT_ENVOYEE, self::STATUT_PARTIELLEMENT_PAYEE]);
    }

    /**
     * Calculer le solde disponible après déduction des avoirs existants
     *
     * @return float Le montant maximum disponible pour un nouvel avoir
     */
    public function calculerSoldeApresAvoirs(): float
    {
        // Charger les avoirs si ce n'est pas déjà fait
        if (!$this->relationLoaded('avoirs')) {
            $this->load('avoirs');
        }

        // Calculer le montant total des avoirs existants
        $montantAvoirsExistants = $this->avoirs->sum('montant') ?? 0;

        // Retourner le montant disponible pour un nouvel avoir
        return max(0, $this->montant_ttc - $montantAvoirsExistants);
    }

    /**
     * Marquer automatiquement en retard si nÃ©cessaire
     */
    public function verifierEtMarquerRetard(?int $userId = null): bool
    {
        if ($this->estEnRetard() && $this->statut_facture !== self::STATUT_EN_RETARD) {
            return $this->updateStatus(
                self::STATUT_EN_RETARD,
                'Facture automatiquement marquÃ©e en retard (Ã©chÃ©ance dÃ©passÃ©e)',
                $userId
            );
        }
        return false;
    }

    /**
     * Obtenir tous les statuts possibles
     */
    public static function getTousLesStatuts(): array
    {
        return [
            self::STATUT_BROUILLON,
            self::STATUT_ENVOYEE,
            self::STATUT_PAYEE,
            self::STATUT_PARTIELLEMENT_PAYEE,
            self::STATUT_EN_RETARD,
            self::STATUT_ANNULEE,
        ];
    }

    /**
     * Obtenir les statuts possibles depuis le statut actuel selon le type de facture
     */
    public function getStatutsPossibles(): array
    {
        $statutActuel = $this->statut_facture ?? self::STATUT_BROUILLON;

        // Utiliser la matrice appropriÃ©e selon le type de facture
        if ($this->isProForma()) {
            return self::TRANSITIONS_PRO_FORMA[$statutActuel] ?? [];
        } else {
            return self::TRANSITIONS_AUTORISEES[$statutActuel] ?? [];
        }
    }

    /**
     * VÃ©rifier si c'est une facture Pro Forma
     */
    public function isProForma(): bool
    {
        return $this->type === 'Pro Forma' || $this->type === self::TYPE_PRO_FORMA;
    }

    /**
     * VÃ©rifier si c'est une facture d'avoir
     */
    public function isAvoir(): bool
    {
        return $this->type === self::TYPE_AVOIR;
    }

    /**
     * VÃ©rifier si une transition de statut est autorisÃ©e selon le type de facture
     */
    public function peutChangerStatut(string $nouveauStatut): bool
    {
        $statutActuel = $this->statut_facture ?? self::STATUT_BROUILLON;

        if ($this->isProForma()) {
            $transitions = self::TRANSITIONS_PRO_FORMA;
        } else {
            $transitions = self::TRANSITIONS_AUTORISEES;
        }

        if (!isset($transitions[$statutActuel])) {
            return false;
        }

        return in_array($nouveauStatut, $transitions[$statutActuel]);
    }

    /**
     * RÃ¨gles de validation
     */
    public static function rules(): array
    {
        return [
            'achat_id' => 'required|exists:achats,id',
            'fournisseur_id' => 'required|exists:fournisseurs,id',
            'date_facture' => 'required|date',
            'date_echeance' => 'required|date|after:date_facture',
            'montant_ht' => 'required|numeric|min:0',
            'tva' => 'required|numeric|min:0|max:100',
            'montant_ttc' => 'required|numeric|min:0',
            'statut_paiement' => 'required|string|in:En attente,PayÃ©,En retard',
            'notes' => 'nullable|string',
        ];
    }

    /**
     * GÃ©nÃ©rer automatiquement le numÃ©ro de facture selon le type
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($facture) {
            if (empty($facture->numero_facture)) {
                // Génération du numéro au format: INV-{codeType}-{MMM}-{YYY}/MIT-{YYYY}
                // Exemple: INV-N-047-160/MIT-2025
                $typeCode = match($facture->type) {
                    self::TYPE_PRO_FORMA => 'P',    // Pro Forma
                    self::TYPE_AVEC_TVA => 'N',     // Normal (Avec TVA)
                    self::TYPE_SANS_TVA => 'S',     // Sans TVA
                    self::TYPE_AVOIR => 'A',        // Avoir
                    default => 'N'
                };

                $now = now();
                $year = (int) $now->year;
                $month = (int) $now->month;

                $numero = DB::transaction(function () use ($facture, $typeCode, $year, $month) {
                    // Verrouiller les lignes pertinentes pour éviter les collisions
                    // Compteur mensuel (par type et mois)
                    $lastMonthly = DB::table('factures')
                        ->where('type', $facture->type)
                        ->whereYear('created_at', $year)
                        ->whereMonth('created_at', $month)
                        ->orderByDesc('id')
                        ->lockForUpdate()
                        ->first();

                    $monthlySeq = 0;
                    if ($lastMonthly && !empty($lastMonthly->numero_facture)) {
                        // Essayer d'extraire la première séquence (MMM)
                        if (preg_match('/^INV-[A-Z] ?-(\d{3})-\d{3}\/MIT-\d{4}$/', (string) $lastMonthly->numero_facture, $m)) {
                            $monthlySeq = (int) $m[1];
                        }
                    }

                    // Compteur annuel (par type et année)
                    $lastYearly = DB::table('factures')
                        ->where('type', $facture->type)
                        ->whereYear('created_at', $year)
                        ->orderByDesc('id')
                        ->lockForUpdate()
                        ->first();

                    $yearlySeq = 0;
                    if ($lastYearly && !empty($lastYearly->numero_facture)) {
                        if (preg_match('/^INV-[A-Z] ?-\d{3}-(\d{3})\/MIT-\d{4}$/', (string) $lastYearly->numero_facture, $m2)) {
                            $yearlySeq = (int) $m2[1];
                        }
                    }

                    $monthlySeq++;
                    $yearlySeq++;

                    $num = sprintf('INV-%s-%03d-%03d/MIT-%d', $typeCode, $monthlySeq, $yearlySeq, $year);
                    return $num;
                });

                $facture->numero_facture = $numero;
            }

            // Calculer automatiquement les montants
            if ($facture->tva_taux > 0) {
                $facture->tva_montant = $facture->montant_ht * ($facture->tva_taux / 100);
                $facture->montant_ttc = $facture->montant_ht + $facture->tva_montant;
            } else {
                $facture->tva_montant = 0;
                $facture->montant_ttc = $facture->montant_ht;
            }

            // Initialiser les champs du workflow
            $facture->montant_paye = $facture->montant_paye ?? 0;
            $facture->solde_restant = $facture->montant_ttc - $facture->montant_paye;
            $facture->statut_version = $facture->statut_version ?? 1;
            $facture->due_date = $facture->due_date ?? $facture->date_echeance;
            $facture->statut_facture = $facture->statut_facture ?? self::STATUT_BROUILLON;
        });

        static::updating(function ($facture) {
            // Recalculer le solde restant lors des mises Ã  jour
            if ($facture->isDirty(['montant_ttc', 'montant_paye'])) {
                $facture->solde_restant = $facture->montant_ttc - $facture->montant_paye;
            }
        });
    }

    /**
     * CrÃ©er une facture Ã  partir d'un devis
     */
    public static function creerDepuisDevis(Devis $devis)
    {
        // DÃ©terminer le type de facture
        $type = $devis->avecTva() ? self::TYPE_AVEC_TVA : self::TYPE_SANS_TVA;

        $facture = new static([
            'devis_id' => $devis->id,
            'client' => $devis->client,
            'type' => $type,
            'date_facture' => now(),
            'date_echeance' => now()->addDays(30),
            'montant_ht' => $devis->montant_ht,
            'tva_taux' => $devis->tva_taux ?? 0,
            'tva_montant' => $devis->tva_montant ?? 0,
            'montant_ttc' => $devis->montant_ttc,
            'statut_facture' => self::STATUT_BROUILLON,
            'description' => $devis->description,
            'notes' => "Facture gÃ©nÃ©rÃ©e automatiquement depuis le devis {$devis->numero}"
        ]);

        $facture->save();

        // Comptabilité: enregistrer l'écriture de vente (non bloquant)
        try {
            app(\App\Services\AccountingService::class)->enregistrerFacture($facture);
        } catch (\Throwable $e) {
            Log::warning('Écriture comptable facture échouée: ' . $e->getMessage());
        }

        // Mettre Ã  jour le devis avec l'ID de la facture
        $devis->update(['facture_id' => $facture->id]);

        return $facture;
    }

    /**
     * CrÃ©er une facture pro forma
     */
    public static function creerProForma(Devis $devis)
    {
        // Charger les services associés au devis
        $devis->load(['service', 'services']);

        $facture = new static([
            'devis_id' => $devis->id,
            'client' => $devis->client,
            'type' => self::TYPE_PRO_FORMA,
            'date_facture' => now(),
            'date_echeance' => now()->addDays(15),
            'due_date' => now()->addDays(15),
            'montant_ht' => $devis->montant, // Le devis utilise 'montant' pas 'montant_ht'
            'tva' => 0, // Pro forma sans TVA par défaut
            'tva_taux' => $devis->tva_taux ?? 0,
            'tva_montant' => $devis->tva_montant ?? 0,
            'montant_ttc' => $devis->montant_ttc ?? $devis->montant,
            'montant_paye' => 0,
            'solde_restant' => $devis->montant_ttc ?? $devis->montant,
            'statut_facture' => self::STATUT_BROUILLON, // Pro Forma commence en brouillon
            'description' => $devis->description ?? "Services selon devis {$devis->numero}",
            'notes' => "Facture Pro Forma générée automatiquement depuis le devis {$devis->numero}"
        ]);

        $facture->save();

        // Enregistrer la création dans l'historique
        FactureStatusHistory::enregistrer(
            $facture,
            null,
            self::STATUT_BROUILLON,
            auth()->id(),
            "Facture Pro Forma créée automatiquement depuis le devis {$devis->numero}"
        );

        // Lier le devis à la facture
        $devis->update(['facture_id' => $facture->id]);

        return $facture;
    }

    /**
     * CrÃ©er une facture sans TVA Ã  partir d'un devis.
     */
    public static function creerFactureSansTVA(Devis $devis)
    {
        $facture = new static([
            'devis_id' => $devis->id,
            'client' => $devis->client,
            'type' => self::TYPE_SANS_TVA,
            'date_facture' => now(),
            'date_echeance' => now()->addDays(30),
            'montant_ht' => $devis->montant,
            'tva' => 0, // Champ requis
            'tva_taux' => 0,
            'tva_montant' => 0,
            'montant_ttc' => $devis->montant,
            'statut_facture' => self::STATUT_BROUILLON,
            'description' => $devis->description ?? "Services selon devis {$devis->numero}",
            'notes' => "Facture (Sans TVA) gÃ©nÃ©rÃ©e automatiquement depuis le devis {$devis->numero}"
        ]);

        $facture->save();

        // Mettre Ã  jour le devis avec l'ID de la facture
        $devis->update(['facture_id' => $facture->id]);

        return $facture;
    }

    /**
     * CrÃ©er une facture d'avoir Ã  partir d'une facture existante
     *
     * @param Facture $factureOriginale La facture originale pour laquelle on crée un avoir
     * @param string $motif Le motif de l'avoir
     * @param float|null $montantAvoir Le montant de l'avoir (par défaut, le montant total de la facture originale)
     * @return Facture La nouvelle facture d'avoir créée
     */
    public static function creerAvoir(Facture $factureOriginale, string $motif, ?float $montantAvoir = null)
    {
        // Vérifier que la facture originale n'est pas déjà un avoir
        if ($factureOriginale->isAvoir()) {
            throw new \InvalidArgumentException('Impossible de créer un avoir à partir d\'un avoir existant');
        }

        // Vérifier que la facture originale est dans un état permettant la création d'un avoir
        if (!in_array($factureOriginale->statut_facture, [self::STATUT_PAYEE, self::STATUT_PARTIELLEMENT_PAYEE])) {
            throw new \InvalidArgumentException('Impossible de créer un avoir pour une facture qui n\'est pas payée ou partiellement payée');
        }

        // Si le montant d'avoir n'est pas spécifié, utiliser le montant total de la facture originale
        if ($montantAvoir === null) {
            $montantAvoir = $factureOriginale->montant_ttc;
        }

        // Vérifier que le montant d'avoir ne dépasse pas le montant de la facture originale
        if ($montantAvoir > $factureOriginale->montant_ttc) {
            throw new \InvalidArgumentException('Le montant de l\'avoir ne peut pas dépasser le montant de la facture originale');
        }

        // Créer la facture d'avoir
        $avoir = new static([
            'facture_originale_id' => $factureOriginale->id,
            'client' => $factureOriginale->client,
            'type' => self::TYPE_AVOIR,
            'date_facture' => now(),
            'date_echeance' => now()->addDays(30),
            'montant_ht' => $factureOriginale->montant_ht > 0 ? -min($montantAvoir, $factureOriginale->montant_ht) : 0,
            'tva_taux' => $factureOriginale->tva_taux,
            'tva_montant' => $factureOriginale->tva_montant > 0 ? -min($montantAvoir - $factureOriginale->montant_ht, $factureOriginale->tva_montant) : 0,
            'montant_ttc' => -$montantAvoir,
            'montant_paye' => 0,
            'solde_restant' => -$montantAvoir,
            'statut_facture' => self::STATUT_BROUILLON,
            'description' => "Avoir pour la facture {$factureOriginale->numero_facture}",
            'notes' => "Avoir créé le " . now()->format('d/m/Y') . " pour la facture {$factureOriginale->numero_facture}",
            'motif_avoir' => $motif,
            'montant' => $montantAvoir
        ]);

        $avoir->save();

        // Enregistrer la création dans l'historique
        FactureStatusHistory::enregistrer(
            $avoir,
            null,
            self::STATUT_BROUILLON,
            auth()->id(),
            "Avoir créé pour la facture {$factureOriginale->numero_facture} - Motif: {$motif}"
        );

        return $avoir;
    }
}



