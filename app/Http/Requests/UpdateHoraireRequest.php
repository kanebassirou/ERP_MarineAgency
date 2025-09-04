<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateHoraireRequest extends FormRequest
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
        $horaireId = $this->route('horaire')?->id;
        
        return [
            'navire_id' => 'required|exists:navires,id',
            'date' => 'required|date',
            'time' => 'required|date_format:H:i',
            'type' => [
                'required',
                Rule::in(['arrivee', 'depart', 'chargement', 'dechargement', 'maintenance', 'douane', 'pilotage'])
            ],
            'description' => 'required|string|max:1000',
            'location' => 'nullable|string|max:255',
            'remarks' => 'nullable|string|max:1000',
            'status' => [
                'required',
                Rule::in(['planned', 'in_progress', 'completed', 'cancelled'])
            ],
            'estimated_duration' => 'nullable|numeric|min:0|max:24',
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
            'date.required' => 'La date est obligatoire.',
            'date.date' => 'La date doit être au format valide.',
            'time.required' => 'L\'heure est obligatoire.',
            'time.date_format' => 'L\'heure doit être au format HH:MM.',
            'type.required' => 'Le type d\'opération est obligatoire.',
            'type.in' => 'Le type d\'opération sélectionné n\'est pas valide.',
            'description.required' => 'La description est obligatoire.',
            'description.max' => 'La description ne peut pas dépasser 1000 caractères.',
            'location.max' => 'Le lieu ne peut pas dépasser 255 caractères.',
            'remarks.max' => 'Les remarques ne peuvent pas dépasser 1000 caractères.',
            'status.required' => 'Le statut est obligatoire.',
            'status.in' => 'Le statut sélectionné n\'est pas valide.',
            'estimated_duration.numeric' => 'La durée estimée doit être un nombre.',
            'estimated_duration.min' => 'La durée estimée ne peut pas être négative.',
            'estimated_duration.max' => 'La durée estimée ne peut pas dépasser 24 heures.',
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
            'date' => 'date',
            'time' => 'heure',
            'type' => 'type d\'opération',
            'description' => 'description',
            'location' => 'lieu',
            'remarks' => 'remarques',
            'status' => 'statut',
            'estimated_duration' => 'durée estimée',
        ];
    }
}
