<?php

namespace App\Http\Requests\API\V1\SalonOwner;

use Illuminate\Foundation\Http\FormRequest;

class ListServicesRequest extends FormRequest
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
            'salon_id' => 'nullable|integer|exists:salons,id_salon',
            'page' => 'nullable|integer|min:1',
            'per_page' => 'nullable|integer|min:1|max:100',
            'search' => 'nullable|string|max:255',
            'category_id' => 'nullable|integer|exists:service_categories,id_category',
            'status' => 'nullable|in:active,inactive,all',
            'sort_by' => 'nullable|in:name,price,duration,popularity,created_at',
            'sort_direction' => 'nullable|in:asc,desc',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     */
    public function messages(): array
    {
        return [
            'salon_id.integer' => 'L\'ID du salon doit être un nombre entier',
            'salon_id.exists' => 'Le salon sélectionné n\'existe pas',
            'page.integer' => 'Le numéro de page doit être un nombre entier',
            'page.min' => 'Le numéro de page doit être au moins 1',
            'per_page.integer' => 'Le nombre d\'éléments par page doit être un nombre entier',
            'per_page.min' => 'Le nombre minimum d\'éléments par page est 1',
            'per_page.max' => 'Le nombre maximum d\'éléments par page est 100',
            'search.string' => 'La recherche doit être du texte',
            'search.max' => 'La recherche ne doit pas dépasser 255 caractères',
            'category_id.integer' => 'L\'ID de la catégorie doit être un nombre entier',
            'category_id.exists' => 'La catégorie sélectionnée n\'existe pas',
            'status.in' => 'Le statut doit être active, inactive ou all',
            'sort_by.in' => 'Le tri doit être par name, price, duration, popularity ou created_at',
            'sort_direction.in' => 'La direction du tri doit être asc ou desc',
        ];
    }
}
