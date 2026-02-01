<?php

namespace App\Http\Requests\API\V1\Barber;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProficiencyRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'service_proficiencies' => 'required|array|min:1',
            'service_proficiencies.*.id_service' => 'required|integer|exists:services,id_service',
            'service_proficiencies.proficiency_level' => 'required|in:junior,regular,senior,expert',
            'service_proficiencies.*.rating' => 'nullable|numeric|min:0|max:5',
            'service_proficiencies.*.review_count' => 'nullable|integer|min:0',
            'service_proficiencies.*.is_preferred' => 'nullable|boolean',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'service_proficiencies.required' => 'Au moins une compétence en service est requise',
            'service_proficiencies.array' => 'Les compétences doivent être un tableau',
            'service_proficiencies.min' => 'Au moins une compétence en service est requise',
            'service_proficiencies.*.id_service.required' => 'L\'ID du service est requis',
            'service_proficiencies.*.id_service.integer' => 'L\'ID du service doit être un nombre entier',
            'service_proficiencies.*.id_service.exists' => 'Le service spécifié n\'existe pas',
            'service_proficiencies.*.proficiency_level.required' => 'Le niveau de compétence est requis',
            'service_proficiencies.*.proficiency_level.in' => 'Le niveau doit être : junior, regular, senior ou expert',
            'service_proficiencies.*.rating.numeric' => 'La note doit être un nombre',
            'service_proficiencies.*.rating.min' => 'La note ne peut pas être inférieure à 0',
            'service_proficiencies.*.rating.max' => 'La note ne peut pas dépasser 5',
            'service_proficiencies.*.review_count.integer' => 'Le nombre d\'avis doit être un nombre entier',
            'service_proficiencies.*.review_count.min' => 'Le nombre d\'avis ne peut pas être négatif',
            'service_proficiencies.*.is_preferred.boolean' => 'Le statut préféré doit être un booléen',
        ];
    }
}
