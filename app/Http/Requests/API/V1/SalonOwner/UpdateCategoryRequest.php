<?php

namespace App\Http\Requests\API\V1\SalonOwner;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCategoryRequest extends FormRequest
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
        $categoryId = $this->route('categoryId');
        
        return [
            'name' => 'nullable|string|max:100|min:2|unique:service_categories,name,' . $categoryId . ',id_category',
            'description' => 'nullable|string|max:500',
            'icon_url' => 'nullable|string|max:255|url',
            'display_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     */
    public function messages(): array
    {
        return [
            'name.string' => 'Le nom doit être du texte',
            'name.max' => 'Le nom ne doit pas dépasser 100 caractères',
            'name.min' => 'Le nom doit contenir au moins 2 caractères',
            'name.unique' => 'Cette catégorie existe déjà',
            
            'description.string' => 'La description doit être du texte',
            'description.max' => 'La description ne doit pas dépasser 500 caractères',
            
            'icon_url.string' => 'L\'URL de l\'icône doit être du texte',
            'icon_url.max' => 'L\'URL ne doit pas dépasser 255 caractères',
            'icon_url.url' => 'L\'URL de l\'icône doit être valide',
            
            'display_order.integer' => 'L\'ordre d\'affichage doit être un nombre entier',
            'display_order.min' => 'L\'ordre d\'affichage doit être au moins 0',
            
            'is_active.boolean' => 'Le statut doit être actif ou inactif',
        ];
    }
}
