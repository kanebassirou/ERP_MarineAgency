<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreHoraireRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Adjust based on your authorization logic
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'navire_id' => 'required|exists:navires,id',
            'dates' => 'required|array|min:1',
            'dates.*.date' => 'required|date|after_or_equal:today',
            'dates.*.slots' => 'required|array|min:1',
            'dates.*.slots.*.time' => 'required|date_format:H:i',
            'dates.*.slots.*.type' => [
                'required',
                Rule::in(['arrivee', 'depart', 'chargement', 'dechargement', 'maintenance', 'douane', 'pilotage'])
            ],
            'dates.*.slots.*.description' => 'required|string|max:1000',
            'dates.*.slots.*.estimated_duration' => 'nullable|numeric|min:0|max:24',
            'location' => 'nullable|string|max:255',
            'remarks' => 'nullable|string|max:1000',
        ];
    }

    /**
     * Get custom validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'navire_id.required' => 'Veuillez sélectionner un navire.',
            'navire_id.exists' => 'Le navire sélectionné n\'existe pas.',
            'dates.required' => 'Veuillez ajouter au moins une date.',
            'dates.*.date.required' => 'La date est obligatoire.',
            'dates.*.date.date' => 'La date doit être au format valide.',
            'dates.*.date.after_or_equal' => 'La date ne peut pas être dans le passé.',
            'dates.*.slots.required' => 'Veuillez ajouter au moins un créneau.',
            'dates.*.slots.*.time.required' => 'L\'heure est obligatoire.',
            'dates.*.slots.*.time.date_format' => 'L\'heure doit être au format HH:MM.',
            'dates.*.slots.*.type.required' => 'Le type d\'opération est obligatoire.',
            'dates.*.slots.*.type.in' => 'Le type d\'opération sélectionné n\'est pas valide.',
            'dates.*.slots.*.description.required' => 'La description est obligatoire.',
            'dates.*.slots.*.description.max' => 'La description ne peut pas dépasser 1000 caractères.',
            'dates.*.slots.*.estimated_duration.numeric' => 'La durée estimée doit être un nombre.',
            'dates.*.slots.*.estimated_duration.min' => 'La durée estimée ne peut pas être négative.',
            'dates.*.slots.*.estimated_duration.max' => 'La durée estimée ne peut pas dépasser 24 heures.',
        ];
    }

    /**
     * Get custom attribute names.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'navire_id' => 'navire',
            'dates.*.date' => 'date',
            'dates.*.slots.*.time' => 'heure',
            'dates.*.slots.*.type' => 'type d\'opération',
            'dates.*.slots.*.description' => 'description',
            'dates.*.slots.*.estimated_duration' => 'durée estimée',
            'location' => 'lieu',
            'remarks' => 'remarques',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Clean up any empty slots or dates
        $dates = $this->input('dates', []);
        
        $cleanedDates = [];
        foreach ($dates as $dateData) {
            if (!empty($dateData['date']) && !empty($dateData['slots'])) {
                $cleanedSlots = [];
                foreach ($dateData['slots'] as $slot) {
                    if (!empty($slot['time']) && !empty($slot['type']) && !empty($slot['description'])) {
                        $cleanedSlots[] = $slot;
                    }
                }
                
                if (!empty($cleanedSlots)) {
                    $dateData['slots'] = $cleanedSlots;
                    $cleanedDates[] = $dateData;
                }
            }
        }
        
        $this->merge(['dates' => $cleanedDates]);
    }
}
