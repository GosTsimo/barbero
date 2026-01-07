<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateServiceCategoryRequest extends FormRequest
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
        $categoryId = $this->route('id');

        return [
            'name' => 'sometimes|required|string|max:255|unique:service_categories,name,' . $categoryId . ',id_category',
            'description' => 'sometimes|nullable|string|max:1000',
            'icon_url' => 'sometimes|nullable|string|max:500|url',
            'display_order' => 'sometimes|required|integer|min:0|max:9999',
            'is_active' => 'sometimes|boolean',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Le nom de la catégorie est requis',
            'name.string' => 'Le nom doit être une chaîne de caractères',
            'name.max' => 'Le nom ne doit pas dépasser 255 caractères',
            'name.unique' => 'Une catégorie avec ce nom existe déjà',
            'description.string' => 'La description doit être une chaîne de caractères',
            'description.max' => 'La description ne doit pas dépasser 1000 caractères',
            'icon_url.string' => 'L\'URL de l\'icône doit être une chaîne de caractères',
            'icon_url.max' => 'L\'URL de l\'icône ne doit pas dépasser 500 caractères',
            'icon_url.url' => 'L\'URL de l\'icône doit être une URL valide',
            'display_order.required' => 'L\'ordre d\'affichage est requis',
            'display_order.integer' => 'L\'ordre d\'affichage doit être un nombre entier',
            'display_order.min' => 'L\'ordre d\'affichage ne peut pas être négatif',
            'display_order.max' => 'L\'ordre d\'affichage ne doit pas dépasser 9999',
            'is_active.boolean' => 'is_active doit être true ou false',
        ];
    }
}
