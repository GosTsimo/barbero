<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateServiceRequest extends FormRequest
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
     */
    public function rules(): array
    {
        return [
            'name' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|nullable|string|max:1000',
            'duration' => 'sometimes|required|integer|min:5|max:480',
            'price' => 'sometimes|required|numeric|min:0|max:99999.99',
            'id_category' => 'sometimes|required|integer|exists:service_categories,id_category',
            'gender_target' => 'sometimes|required|in:all,male,female',
            'skill_level_required' => 'sometimes|required|in:junior,regular,senior,expert',
            'buffer_before_minutes' => 'sometimes|required|integer|min:0|max:120',
            'buffer_after_minutes' => 'sometimes|required|integer|min:0|max:120',
            'is_active' => 'sometimes|boolean',
            'popularity_score' => 'sometimes|integer|min:0|max:100',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Le nom du service est requis',
            'name.string' => 'Le nom doit être une chaîne de caractères',
            'name.max' => 'Le nom ne doit pas dépasser 255 caractères',
            'description.string' => 'La description doit être une chaîne de caractères',
            'description.max' => 'La description ne doit pas dépasser 1000 caractères',
            'duration.required' => 'La durée du service est requise',
            'duration.integer' => 'La durée doit être un nombre entier',
            'duration.min' => 'La durée minimale est 5 minutes',
            'duration.max' => 'La durée maximale est 480 minutes (8 heures)',
            'price.required' => 'Le prix du service est requis',
            'price.numeric' => 'Le prix doit être un nombre',
            'price.min' => 'Le prix ne peut pas être négatif',
            'price.max' => 'Le prix ne doit pas dépasser 99999.99',
            'id_category.required' => 'La catégorie du service est requise',
            'id_category.integer' => 'L\'ID de la catégorie doit être un nombre',
            'id_category.exists' => 'La catégorie sélectionnée n\'existe pas',
            'gender_target.required' => 'Le public cible du service est requis',
            'gender_target.in' => 'Le public cible doit être: all, male ou female',
            'skill_level_required.required' => 'Le niveau de compétence requis est obligatoire',
            'skill_level_required.in' => 'Le niveau de compétence doit être: junior, regular, senior ou expert',
            'buffer_before_minutes.required' => 'Le temps tampon avant est requis',
            'buffer_before_minutes.integer' => 'Le temps tampon avant doit être un nombre',
            'buffer_before_minutes.min' => 'Le temps tampon avant doit être au minimum 0 minutes',
            'buffer_before_minutes.max' => 'Le temps tampon avant ne doit pas dépasser 120 minutes',
            'buffer_after_minutes.required' => 'Le temps tampon après est requis',
            'buffer_after_minutes.integer' => 'Le temps tampon après doit être un nombre',
            'buffer_after_minutes.min' => 'Le temps tampon après doit être au minimum 0 minutes',
            'buffer_after_minutes.max' => 'Le temps tampon après ne doit pas dépasser 120 minutes',
            'is_active.boolean' => 'is_active doit être true ou false',
            'popularity_score.integer' => 'Le score de popularité doit être un nombre',
            'popularity_score.min' => 'Le score de popularité doit être au minimum 0',
            'popularity_score.max' => 'Le score de popularité ne doit pas dépasser 100',
        ];
    }
}
