<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\TypeDepense;

class StoreNoteFraisRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $rules = [
            'employe_id' => 'required|exists:employes,id',
            'date' => 'required|date|before_or_equal:today',
            'objet' => 'nullable|string|max:1000',
            'depenses' => 'required|array|min:1',
        ];

        // Règles dynamiques pour chaque dépense
        if ($this->has('depenses') && is_array($this->depenses)) {
            foreach ($this->depenses as $index => $depense) {
                $rules["depenses.$index.type_depense_id"] = 'required|exists:types_depenses,id';
                $rules["depenses.$index.date_depense"] = 'required|date|before_or_equal:today';
                $rules["depenses.$index.description"] = 'required|string|max:500';
                $rules["depenses.$index.montant_ht"] = [
                    'required',
                    'numeric',
                    'min:0.01',
                    function ($attribute, $value, $fail) use ($index) {
                        $this->validatePlafond($attribute, $value, $fail, $index);
                    }
                ];
                $rules["depenses.$index.taux_tva"] = 'nullable|numeric|min:0|max:100';
                $rules["depenses.$index.avec_tva"] = 'nullable|boolean';
                $rules["depenses.$index.moyen_paiement"] = 'required|in:especes,carte_bancaire,virement,cheque,autre';
                $rules["depenses.$index.justificatif"] = [
                    'nullable',
                    'file',
                    'mimes:pdf,jpg,jpeg,png',
                    'max:5120',
                    function ($attribute, $value, $fail) use ($index) {
                        $this->validateJustificatif($attribute, $value, $fail, $index);
                    }
                ];
            }
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'employe_id.required' => 'Veuillez sélectionner un employé.',
            'employe_id.exists' => 'L\'employé sélectionné n\'existe pas.',
            'date.required' => 'La date est obligatoire.',
            'date.before_or_equal' => 'La date ne peut pas être dans le futur.',
            'depenses.required' => 'Au moins une dépense est requise.',
            'depenses.min' => 'Au moins une dépense est requise.',
            
            // Messages pour les dépenses
            'depenses.*.type_depense_id.required' => 'Le type de dépense est obligatoire.',
            'depenses.*.type_depense_id.exists' => 'Le type de dépense sélectionné n\'existe pas.',
            'depenses.*.date_depense.required' => 'La date de la dépense est obligatoire.',
            'depenses.*.date_depense.before_or_equal' => 'La date de dépense ne peut pas être dans le futur.',
            'depenses.*.description.required' => 'La description est obligatoire.',
            'depenses.*.description.max' => 'La description ne peut pas dépasser 500 caractères.',
            'depenses.*.montant_ht.required' => 'Le montant HT est obligatoire.',
            'depenses.*.montant_ht.min' => 'Le montant doit être supérieur à 0.',
            'depenses.*.montant_ht.numeric' => 'Le montant doit être un nombre.',
            'depenses.*.taux_tva.numeric' => 'Le taux de TVA doit être un nombre.',
            'depenses.*.taux_tva.max' => 'Le taux de TVA ne peut pas dépasser 100%.',
            'depenses.*.moyen_paiement.required' => 'Le moyen de paiement est obligatoire.',
            'depenses.*.moyen_paiement.in' => 'Le moyen de paiement sélectionné n\'est pas valide.',
            'depenses.*.justificatif.mimes' => 'Le justificatif doit être un fichier PDF, JPG, JPEG ou PNG.',
            'depenses.*.justificatif.max' => 'Le justificatif ne peut pas dépasser 5MB.',
        ];
    }

    /**
     * Validation personnalisée pour les plafonds
     */
    protected function validatePlafond($attribute, $value, $fail, $index)
    {
        $typeDepenseId = $this->input("depenses.$index.type_depense_id");
        if (!$typeDepenseId) return;

        $typeDepense = TypeDepense::find($typeDepenseId);
        if (!$typeDepense || !$typeDepense->plafond_montant) return;

        // Calculer le montant TTC pour vérifier le plafond
        $montantHT = (float) $value;
        $avecTva = $this->input("depenses.$index.avec_tva", false);
        $tauxTva = (float) $this->input("depenses.$index.taux_tva", 0);

        // Forcer la TVA si elle est obligatoire
        if ($typeDepense->avec_tva_obligatoire) {
            $avecTva = true;
            $tauxTva = $tauxTva ?: $typeDepense->taux_tva_defaut;
        }

        $montantTVA = $avecTva ? ($montantHT * $tauxTva / 100) : 0;
        $montantTTC = $montantHT + $montantTVA;

        if ($montantTTC > $typeDepense->plafond_montant) {
            $fail("Le montant TTC ({$montantTTC}€) dépasse le plafond autorisé de {$typeDepense->plafond_montant}€ pour le type \"{$typeDepense->nom}\".");
        }
    }

    /**
     * Validation personnalisée pour les justificatifs obligatoires
     */
    protected function validateJustificatif($attribute, $value, $fail, $index)
    {
        $typeDepenseId = $this->input("depenses.$index.type_depense_id");
        if (!$typeDepenseId) return;

        $typeDepense = TypeDepense::find($typeDepenseId);
        if (!$typeDepense || !$typeDepense->justificatif_obligatoire) return;

        if (!$value) {
            $fail("Un justificatif est obligatoire pour le type de dépense \"{$typeDepense->nom}\".");
        }
    }

    /**
     * Préparer les données pour validation
     */
    protected function prepareForValidation()
    {
        // Nettoyer et préparer les données des dépenses
        if ($this->has('depenses')) {
            $depenses = [];
            foreach ($this->depenses as $index => $depense) {
                if (!empty($depense['type_depense_id']) || !empty($depense['description'])) {
                    $depenses[$index] = $depense;
                }
            }
            $this->merge(['depenses' => $depenses]);
        }
    }

    /**
     * Attributs personnalisés pour les messages d'erreur
     */
    public function attributes()
    {
        $attributes = [
            'employe_id' => 'employé',
            'date' => 'date',
            'objet' => 'objet',
        ];

        // Ajouter les attributs pour les dépenses
        if ($this->has('depenses')) {
            foreach ($this->depenses as $index => $depense) {
                $attributes["depenses.$index.type_depense_id"] = "type de dépense (#" . ($index) . ")";
                $attributes["depenses.$index.date_depense"] = "date de dépense (#" . ($index) . ")";
                $attributes["depenses.$index.description"] = "description (#" . ($index) . ")";
                $attributes["depenses.$index.montant_ht"] = "montant HT (#" . ($index) . ")";
                $attributes["depenses.$index.taux_tva"] = "taux TVA (#" . ($index) . ")";
                $attributes["depenses.$index.moyen_paiement"] = "moyen de paiement (#" . ($index) . ")";
                $attributes["depenses.$index.justificatif"] = "justificatif (#" . ($index) . ")";
            }
        }

        return $attributes;
    }
}