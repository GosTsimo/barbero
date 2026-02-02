<?php

namespace App\Http\Requests\API\V1\SalonOwner;

use Illuminate\Foundation\Http\FormRequest;

class CreateServiceRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            // Champs obligatoires
            'name' => 'required|string|max:100|min:2',
            'price' => 'required|numeric|min:0',
            'duration' => 'required|integer|min:5',
            'id_category' => 'required|integer|exists:service_categories,id_category',
            
            // Champs optionnels
            'salon_id' => 'nullable|integer|exists:salons,id_salon',
            'description' => 'nullable|string|max:2000',
            'gender_target' => 'nullable|in:male,female,unisex',
            'skill_level_required' => 'nullable|in:junior,regular,senior,expert',
            'buffer_before_minutes' => 'nullable|integer|min:0|max:180',
            'buffer_after_minutes' => 'nullable|integer|min:0|max:180',
            'is_active' => 'nullable|boolean',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Le nom du service est obligatoire',
            'name.string' => 'Le nom du service doit être du texte',
            'name.max' => 'Le nom du service ne doit pas dépasser 100 caractères',
            'name.min' => 'Le nom du service doit contenir au moins 2 caractères',
            
            'price.required' => 'Le prix est obligatoire',
            'price.numeric' => 'Le prix doit être un nombre',
            'price.min' => 'Le prix ne peut pas être négatif',
            
            'duration.required' => 'La durée est obligatoire',
            'duration.integer' => 'La durée doit être un nombre entier',
            'duration.min' => 'La durée minimale est 5 minutes',
            
            'id_category.required' => 'La catégorie est obligatoire',
            'id_category.integer' => 'L\'ID de la catégorie doit être un nombre entier',
            'id_category.exists' => 'La catégorie sélectionnée n\'existe pas',
            
            'salon_id.integer' => 'L\'ID du salon doit être un nombre entier',
            'salon_id.exists' => 'Le salon sélectionné n\'existe pas',
            
            'description.string' => 'La description doit être du texte',
            'description.max' => 'La description ne doit pas dépasser 2000 caractères',
            
            'gender_target.in' => 'Le genre cible doit être male, female ou unisex',
            'skill_level_required.in' => 'Le niveau de compétence doit être junior, regular, senior ou expert',
            
            'buffer_before_minutes.integer' => 'Le buffer avant doit être un nombre entier',
            'buffer_before_minutes.min' => 'Le buffer avant ne peut pas être négatif',
            'buffer_before_minutes.max' => 'Le buffer avant ne doit pas dépasser 180 minutes',
            
            'buffer_after_minutes.integer' => 'Le buffer après doit être un nombre entier',
            'buffer_after_minutes.min' => 'Le buffer après ne peut pas être négatif',
            'buffer_after_minutes.max' => 'Le buffer après ne doit pas dépasser 180 minutes',
            
            'is_active.boolean' => 'Le statut doit être actif ou inactif',
        ];
    }
}
