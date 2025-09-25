<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class FactureAchat extends Model
{
    use HasFactory;

    protected $table = 'facture_achat';

    protected $fillable = [
        'achat_id',
        'numero_facture',
        'numero_devis',
        'date_facture',
        'date_validation',
        'statut',
        'client_nom',
        'client_email',
        'client_telephone',
        'client_adresse',
        'montant_ht',
        'montant_tva',
        'montant_ttc',
        'devise',
        'notes',
        'conditions_paiement',
        'banque_nom',
        'banque_code',
        'banque_swift',
        'banque_guichet',
        'banque_compte',
        'banque_iban',
        'language', // Nouveau champ pour la langue
    ];

    protected $casts = [
        'date_facture' => 'date',
        'date_validation' => 'date',
        'montant_ht' => 'decimal:2',
        'montant_tva' => 'decimal:2',
        'montant_ttc' => 'decimal:2',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relations
    |--------------------------------------------------------------------------
    */
    public function achat()
    {
        return $this->belongsTo(Achat::class);
    }

    public function fournisseur()
    {
        return $this->hasOneThrough(Fournisseur::class, Achat::class, 'id', 'id', 'achat_id', 'fournisseur_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Méthodes de traduction
    |--------------------------------------------------------------------------
    */
    public function getTranslations()
    {
        return [
            'fr' => [
                'invoice_title' => 'FACTURE STANDARD',
                'proforma_title' => 'FACTURE PRO FORMA',
                'client_info' => 'Informations Client',
                'invoice_info' => 'Informations Facture',
                'type' => 'Type',
                'individual' => 'Particulier',
                'company' => 'Entreprise',
                'name' => 'Nom',
                'email' => 'Email',
                'phone' => 'Téléphone',
                'address' => 'Adresse',
                'invoice_number' => 'N° Facture',
                'quote_number' => 'N° Devis',
                'validity_date' => 'Date de validité',
                'creation_date' => 'Date de création',
                'validation_date' => 'Date de validation',
                'status' => 'Statut',
                'currency' => 'Devise',
                'validated' => 'Validé',
                'pending' => 'En cours',
                'paid' => 'Payé',
                'po_date' => 'P.O. DATE',
                'requisitioner' => 'REQUISITIONER',
                'exec_date' => 'DATE EXC.',
                'shipping_date' => 'SHIPPING DATE',
                'terms' => 'TERMS',
                'currency_rate' => 'Currency / Monnaie',
                'line_number' => 'N°',
                'quantity' => 'QTY',
                'description' => 'DESCRIPTION',
                'unit_price' => 'PRIX UNITAIRE',
                'total' => 'TOTAL',
                'subtotal' => 'Sous-total',
                'vat' => 'TVA',
                'tf' => 'TF',
                'grand_total' => 'TOTAL GÉNÉRAL TVAT',
                'amount_words' => 'Montant en lettres',
                'francs_cfa' => 'Francs CFA',
                'notes_title' => 'Nota',
                'note_1' => '70% = prefunding, 30% = balance after job completion',
                'note_2' => 'All other charges at shipowner care',
                'note_3' => 'NIF: 1001722163 RCCM : TG-LFW1-2020-B13-00102',
                'bank_payment' => 'VEUILLEZ PAYER PAR VIREMENT BANCAIRE SUR LE COMPTE',
                'bank_name' => 'NOM DE LA BANQUE',
                'bank_code' => 'CODE BANQUE',
                'swift_code' => 'Code SWIFT',
                'branch_code' => 'Code Guichet',
                'account_number' => 'Numéro de compte',
                'rib' => 'RIB',
                'iban_code' => 'Code IBAN',
                'signature_stamp' => 'Date, Signature et Cachet',
                'invoice_paid' => 'FACTURE PAYÉE',
                'partial_payment' => 'PAIEMENT PARTIEL',
                'amount_paid' => 'Montant payé',
                'payment_date' => 'Date de paiement',
                'amount_due' => 'Montant dû',
                'remaining_balance' => 'Solde restant',
                'not_specified' => 'Non renseigné',
                'not_specified_f' => 'Non renseignée',
                'service' => 'Service',
            ],
            'en' => [
                'invoice_title' => 'STANDARD INVOICE',
                'proforma_title' => 'PRO FORMA INVOICE',
                'client_info' => 'Client Information',
                'invoice_info' => 'Invoice Information',
                'type' => 'Type',
                'individual' => 'Individual',
                'company' => 'Company',
                'name' => 'Name',
                'email' => 'Email',
                'phone' => 'Phone',
                'address' => 'Address',
                'invoice_number' => 'Invoice No.',
                'quote_number' => 'Quote No.',
                'validity_date' => 'Validity Date',
                'creation_date' => 'Creation Date',
                'validation_date' => 'Validation Date',
                'status' => 'Status',
                'currency' => 'Currency',
                'validated' => 'Validated',
                'pending' => 'Pending',
                'paid' => 'Paid',
                'po_date' => 'P.O. DATE',
                'requisitioner' => 'REQUISITIONER',
                'exec_date' => 'EXEC. DATE',
                'shipping_date' => 'SHIPPING DATE',
                'terms' => 'TERMS',
                'currency_rate' => 'Currency / Monnaie',
                'line_number' => 'No.',
                'quantity' => 'QTY',
                'description' => 'DESCRIPTION',
                'unit_price' => 'UNIT PRICE',
                'total' => 'TOTAL',
                'subtotal' => 'Subtotal',
                'vat' => 'VAT',
                'tf' => 'TF',
                'grand_total' => 'GRAND TOTAL INCL. VAT',
                'amount_words' => 'Amount in words',
                'francs_cfa' => 'CFA Francs',
                'notes_title' => 'Notes',
                'note_1' => '70% = prefunding, 30% = balance after job completion',
                'note_2' => 'All other charges at shipowner care',
                'note_3' => 'NIF: 1001722163 RCCM : TG-LFW1-2020-B13-00102',
                'bank_payment' => 'PLEASE PAY BY BANK TRANSFER TO THE ACCOUNT',
                'bank_name' => 'BANK NAME',
                'bank_code' => 'BANK CODE',
                'swift_code' => 'SWIFT Code',
                'branch_code' => 'Branch Code',
                'account_number' => 'Account Number',
                'rib' => 'RIB',
                'iban_code' => 'IBAN Code',
                'signature_stamp' => 'Date, Signature and Stamp',
                'invoice_paid' => 'INVOICE PAID',
                'partial_payment' => 'PARTIAL PAYMENT',
                'amount_paid' => 'Amount Paid',
                'payment_date' => 'Payment Date',
                'amount_due' => 'Amount Due',
                'remaining_balance' => 'Remaining Balance',
                'not_specified' => 'Not specified',
                'not_specified_f' => 'Not specified',
                'service' => 'Service',
            ]
        ];
    }

    public function trans($key, $lang = null)
    {
        $lang = $lang ?? ($this->language ?? 'fr');
        $translations = $this->getTranslations();
        
        return $translations[$lang][$key] ?? $translations['fr'][$key] ?? $key;
    }

    public function getCurrentLanguage()
    {
        return $this->language ?? 'fr';
    }

    public function setLanguage($language)
    {
        $this->language = $language;
        return $this;
    }

    /*
    |--------------------------------------------------------------------------
    | Accesseurs & Mutateurs
    |--------------------------------------------------------------------------
    */
    public function getMontantTotalEnLettresAttribute()
    {
        if ($this->getCurrentLanguage() === 'en') {
            return $this->nombreEnLettresEn($this->montant_ttc) . ' CFA FRANCS';
        }
        return $this->nombreEnLettres($this->montant_ttc) . ' FRANCS CFA';
    }

    /*
    |--------------------------------------------------------------------------
    | Méthodes utilitaires
    |--------------------------------------------------------------------------
    */
    public function generateNumeroFacture()
    {
        $year = date('Y');
        $month = date('m');
        $lastFacture = static::whereYear('created_at', $year)
                          ->whereMonth('created_at', $month)
                          ->latest('id')
                          ->first();
        
        $number = $lastFacture ? (int) substr($lastFacture->numero_facture, -3) + 1 : 1;
        
        return sprintf('FACT%s%s%03d', $year, $month, $number);
    }

    public function generateNumeroDevis()
    {
        $year = date('Y');
        $lastDevis = static::whereYear('created_at', $year)
                         ->latest('id')
                         ->first();
        
        $number = $lastDevis && $lastDevis->numero_devis 
                 ? (int) substr($lastDevis->numero_devis, -3) + 1 
                 : 1;
        
        return sprintf('DEV%03d', $number);
    }

    public function calculerTotaux()
    {
        $montantHT = 0;
        $montantTVA = 0;

        foreach ($this->achat->servicesAchat as $service) {
            $montantHT += $service->pivot->total_ht;
            $montantTVA += $service->pivot->tva;
        }

        $this->montant_ht = $montantHT;
        $this->montant_tva = $montantTVA;
        $this->montant_ttc = $montantHT + $montantTVA;
        
        return $this;
    }

    private function nombreEnLettres($nombre)
    {
        $unites = [
            0 => '', 1 => 'UN', 2 => 'DEUX', 3 => 'TROIS', 4 => 'QUATRE',
            5 => 'CINQ', 6 => 'SIX', 7 => 'SEPT', 8 => 'HUIT', 9 => 'NEUF',
            10 => 'DIX', 11 => 'ONZE', 12 => 'DOUZE', 13 => 'TREIZE',
            14 => 'QUATORZE', 15 => 'QUINZE', 16 => 'SEIZE', 17 => 'DIX-SEPT',
            18 => 'DIX-HUIT', 19 => 'DIX-NEUF'
        ];

        $dizaines = [
            2 => 'VINGT', 3 => 'TRENTE', 4 => 'QUARANTE', 5 => 'CINQUANTE',
            6 => 'SOIXANTE', 7 => 'SOIXANTE-DIX', 8 => 'QUATRE-VINGT', 9 => 'QUATRE-VINGT-DIX'
        ];

        $nombre = (int) $nombre;
        
        if ($nombre == 0) return 'ZERO';
        if ($nombre < 20) return $unites[$nombre];
        
        if ($nombre < 100) {
            $d = intval($nombre / 10);
            $u = $nombre % 10;
            return $dizaines[$d] . ($u > 0 ? ($d == 7 || $d == 9 ? '-' : '-') . $unites[$u] : '');
        }
        
        if ($nombre < 1000) {
            $c = intval($nombre / 100);
            $reste = $nombre % 100;
            $result = ($c > 1 ? $unites[$c] . ' ' : '') . 'CENT';
            if ($reste > 0) {
                $result .= ($c > 1 ? 'S' : '') . ' ' . $this->nombreEnLettres($reste);
            }
            return $result;
        }

        return 'NOMBRE TROP GRAND';
    }

    private function nombreEnLettresEn($nombre)
    {
        $unites = [
            0 => '', 1 => 'ONE', 2 => 'TWO', 3 => 'THREE', 4 => 'FOUR',
            5 => 'FIVE', 6 => 'SIX', 7 => 'SEVEN', 8 => 'EIGHT', 9 => 'NINE',
            10 => 'TEN', 11 => 'ELEVEN', 12 => 'TWELVE', 13 => 'THIRTEEN',
            14 => 'FOURTEEN', 15 => 'FIFTEEN', 16 => 'SIXTEEN', 17 => 'SEVENTEEN',
            18 => 'EIGHTEEN', 19 => 'NINETEEN'
        ];

        $dizaines = [
            2 => 'TWENTY', 3 => 'THIRTY', 4 => 'FORTY', 5 => 'FIFTY',
            6 => 'SIXTY', 7 => 'SEVENTY', 8 => 'EIGHTY', 9 => 'NINETY'
        ];

        $nombre = (int) $nombre;
        
        if ($nombre == 0) return 'ZERO';
        if ($nombre < 20) return $unites[$nombre];
        
        if ($nombre < 100) {
            $d = intval($nombre / 10);
            $u = $nombre % 10;
            return $dizaines[$d] . ($u > 0 ? '-' . $unites[$u] : '');
        }
        
        if ($nombre < 1000) {
            $c = intval($nombre / 100);
            $reste = $nombre % 100;
            $result = $unites[$c] . ' HUNDRED';
            if ($reste > 0) {
                $result .= ' ' . $this->nombreEnLettresEn($reste);
            }
            return $result;
        }

        return 'NUMBER TOO LARGE';
    }

    /*
    |--------------------------------------------------------------------------
    | Boot method
    |--------------------------------------------------------------------------
    */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($facture) {
            if (empty($facture->numero_facture)) {
                $facture->numero_facture = $facture->generateNumeroFacture();
            }
            if (empty($facture->numero_devis)) {
                $facture->numero_devis = $facture->generateNumeroDevis();
            }
            if (empty($facture->date_facture)) {
                $facture->date_facture = Carbon::now();
            }
            if (empty($facture->date_validation)) {
                $facture->date_validation = Carbon::now();
            }
        });
    }
}