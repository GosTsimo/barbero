<?php

namespace App\Http\Requests\API\V1\SalonOwner;

use Illuminate\Foundation\Http\FormRequest;

class ReorderCategoriesRequest extends FormRequest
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
            'categories' => 'required|array|min:1',
            'categories.*.id_category' => 'required|integer|exists:service_categories,id_category',
            'categories.*.display_order' => 'required|integer|min:0',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     */
    public function messages(): array
    {
        return [
            'categories.required' => 'La liste des catégories est obligatoire',
            'categories.array' => 'Les catégories doivent être un tableau',
            'categories.min' => 'Au moins une catégorie est requise',
            
            'categories.*.id_category.required' => 'L\'ID de la catégorie est obligatoire',
            'categories.*.id_category.integer' => 'L\'ID doit être un nombre entier',
            'categories.*.id_category.exists' => 'La catégorie n\'existe pas',
            
            'categories.*.display_order.required' => 'L\'ordre d\'affichage est obligatoire',
            'categories.*.display_order.integer' => 'L\'ordre doit être un nombre entier',
            'categories.*.display_order.min' => 'L\'ordre doit être au moins 0',
        ];
    }
}
