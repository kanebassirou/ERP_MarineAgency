<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
        'due_date', // Date d'échéance pour calcul automatique "en retard"
        'montant_ht',
        'tva', // Champ existant dans la table
        'tva_taux', // Nouveau champ
        'tva_montant', // Nouveau champ
        'montant_ttc',
        'montant_paye', // Montant déjà payé
        'solde_restant', // Solde restant à payer
        'statut_paiement',
        'statut_facture',
        'statut_version', // Version du statut pour l'historique
        'description',
        'notes',
        'fichier_facture'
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
    const TYPE_PRO_FORMA = 'pro_forma';
    const TYPE_AVEC_TVA = 'avec_tva';
    const TYPE_SANS_TVA = 'sans_tva';

    // Statuts de facture
    const STATUT_BROUILLON = 'Brouillon';
    const STATUT_PRETE = 'Prête';
    const STATUT_ENVOYEE = 'Envoyée';
    const STATUT_PAYEE = 'Payée';
    const STATUT_PARTIELLEMENT_PAYEE = 'Partiellement payée';
    const STATUT_EN_RETARD = 'En retard';
    const STATUT_ANNULEE = 'Annulée';

    // Statuts spécifiques aux factures Pro Forma
    const STATUT_PRO_FORMA_ACCEPTEE = 'Acceptée';
    const STATUT_PRO_FORMA_CONVERTIE = 'Convertie';

    // Matrice des transitions autorisées pour factures normales
    const TRANSITIONS_AUTORISEES = [
        self::STATUT_BROUILLON => [self::STATUT_PRETE, self::STATUT_ENVOYEE, self::STATUT_PAYEE, self::STATUT_EN_RETARD, self::STATUT_ANNULEE],
        self::STATUT_PRETE => [self::STATUT_ENVOYEE, self::STATUT_ANNULEE],
        self::STATUT_ENVOYEE => [self::STATUT_PAYEE, self::STATUT_PARTIELLEMENT_PAYEE, self::STATUT_EN_RETARD, self::STATUT_ANNULEE],
        self::STATUT_PARTIELLEMENT_PAYEE => [self::STATUT_PAYEE, self::STATUT_EN_RETARD, self::STATUT_ANNULEE],
        self::STATUT_EN_RETARD => [self::STATUT_PAYEE, self::STATUT_PARTIELLEMENT_PAYEE, self::STATUT_ANNULEE],
        self::STATUT_PAYEE => [self::STATUT_ANNULEE], // Possibilité d'annuler une facture payée (avoir)
        self::STATUT_ANNULEE => [], // Statut final
    ];

    // Matrice des transitions autorisées pour factures Pro Forma (workflow simplifié)
    const TRANSITIONS_PRO_FORMA = [
        self::STATUT_BROUILLON => [self::STATUT_ENVOYEE, self::STATUT_ANNULEE],
        self::STATUT_ENVOYEE => [self::STATUT_BROUILLON, self::STATUT_ANNULEE], // Possibilité de revenir en brouillon pour modification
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
    public function statusHistory()
    {
        return $this->hasMany(FactureStatusHistory::class);
    }

    /**
     * Obtenir l'historique des statuts ordonné par date
     */
    public function getHistoriqueStatuts()
    {
        return $this->statusHistory()
                    ->with('user')
                    ->orderBy('created_at', 'desc')
                    ->get();
    }

    /**
     * Vérifier si une transition de statut est autorisée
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
     * Mettre à jour le statut avec validation et journalisation
     */
    public function updateStatus(string $nouveauStatut, ?string $commentaire = null, ?int $userId = null): bool
    {
        $ancienStatut = $this->statut_facture ?? self::STATUT_BROUILLON;

        // Vérifier si la transition est autorisée
        if (!$this->transitionAutorisee($nouveauStatut)) {
            throw new \InvalidArgumentException(
                "Transition non autorisée de '{$ancienStatut}' vers '{$nouveauStatut}'"
            );
        }

        // Calculer le solde restant
        $this->calculerSoldeRestant();

        // Mettre à jour le statut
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
     * Enregistrer un paiement et mettre à jour le statut
     */
    public function recordPayment(
        float $montant,
        string $methodePaiement = 'Virement',
        ?string $commentaire = null,
        ?int $userId = null
    ): bool {
        if ($montant <= 0) {
            throw new \InvalidArgumentException('Le montant du paiement doit être positif');
        }

        $ancienStatut = $this->statut_facture ?? self::STATUT_BROUILLON;
        $nouveauMontantPaye = $this->montant_paye + $montant;

        // Ne pas accepter un paiement supérieur au montant dû
        if ($nouveauMontantPaye > $this->montant_ttc) {
            throw new \InvalidArgumentException('Le montant du paiement dépasse le montant dû');
        }

        // Calculer le nouveau statut
        $nouveauStatut = $this->determinerStatutApresPayment($nouveauMontantPaye);

        // Mettre à jour les montants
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
            $commentaire ?? "Paiement de {$montant} € par {$methodePaiement}",
            $montant,
            $methodePaiement
        );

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
     * Déterminer le statut après paiement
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
     * Vérifier si la facture est en retard
     */
    public function estEnRetard(): bool
    {
        $dateEcheance = $this->due_date ?? $this->date_echeance;
        return $dateEcheance &&
               $dateEcheance->isPast() &&
               in_array($this->statut_facture, [self::STATUT_ENVOYEE, self::STATUT_PARTIELLEMENT_PAYEE]);
    }

    /**
     * Marquer automatiquement en retard si nécessaire
     */
    public function verifierEtMarquerRetard(?int $userId = null): bool
    {
        if ($this->estEnRetard() && $this->statut_facture !== self::STATUT_EN_RETARD) {
            return $this->updateStatus(
                self::STATUT_EN_RETARD,
                'Facture automatiquement marquée en retard (échéance dépassée)',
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

        // Utiliser la matrice appropriée selon le type de facture
        if ($this->isProForma()) {
            return self::TRANSITIONS_PRO_FORMA[$statutActuel] ?? [];
        } else {
            return self::TRANSITIONS_AUTORISEES[$statutActuel] ?? [];
        }
    }

    /**
     * Vérifier si c'est une facture Pro Forma
     */
    public function isProForma(): bool
    {
        return $this->type === 'Pro Forma' || $this->type === self::TYPE_PRO_FORMA;
    }

    /**
     * Vérifier si une transition de statut est autorisée selon le type de facture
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
     * Règles de validation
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
            'statut_paiement' => 'required|string|in:En attente,Payé,En retard',
            'notes' => 'nullable|string',
        ];
    }

    /**
     * Générer automatiquement le numéro de facture selon le type
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($facture) {
            if (empty($facture->numero_facture)) {
                $prefix = match($facture->type) {
                    self::TYPE_PRO_FORMA => 'PF',
                    self::TYPE_AVEC_TVA => 'FTV',
                    self::TYPE_SANS_TVA => 'FST',
                    default => 'FAC'
                };

                $lastFacture = static::where('type', $facture->type)
                                    ->orderBy('id', 'desc')
                                    ->first();

                $lastNumber = $lastFacture ? intval(substr($lastFacture->numero_facture, strlen($prefix))) : 0;
                $facture->numero_facture = $prefix . str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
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
            // Recalculer le solde restant lors des mises à jour
            if ($facture->isDirty(['montant_ttc', 'montant_paye'])) {
                $facture->solde_restant = $facture->montant_ttc - $facture->montant_paye;
            }
        });
    }

    /**
     * Créer une facture à partir d'un devis
     */
    public static function creerDepuisDevis(Devis $devis)
    {
        // Déterminer le type de facture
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
            'notes' => "Facture générée automatiquement depuis le devis {$devis->numero}"
        ]);

        $facture->save();

        // Mettre à jour le devis avec l'ID de la facture
        $devis->update(['facture_id' => $facture->id]);

        return $facture;
    }

    /**
     * Créer une facture pro forma
     */
    public static function creerProForma(Devis $devis)
    {
        $facture = new static([
            'devis_id' => $devis->id,
            'client' => $devis->client,
            'type' => 'Pro Forma', // Utiliser la valeur littérale
            'date_facture' => now(),
            'date_echeance' => now()->addDays(15),
            'due_date' => now()->addDays(15),
            'montant_ht' => $devis->montant, // Le devis utilise 'montant' pas 'montant_ht'
            'tva' => 0, // Pro forma sans TVA par défaut
            'montant_ttc' => $devis->montant,
            'montant_paye' => 0,
            'solde_restant' => $devis->montant,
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
}
