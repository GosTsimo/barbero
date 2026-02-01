<?php

namespace App\Http\Requests\API\V1;

use Illuminate\Foundation\Http\FormRequest;

class ValidatePromoRequest extends FormRequest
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
            'promo_code' => 'required|string|max:50',
            'id_salon' => 'nullable|integer|exists:salons,id_salon',
            'total_amount' => 'nullable|numeric|min:0',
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
            'promo_code.required' => 'Le code promotionnel est obligatoire',
            'promo_code.string' => 'Le code promotionnel doit être une chaîne de caractères',
            'promo_code.max' => 'Le code promotionnel ne peut pas dépasser 50 caractères',
            'id_salon.exists' => 'Le salon spécifié n\'existe pas',
            'total_amount.numeric' => 'Le montant doit être un nombre',
            'total_amount.min' => 'Le montant doit être supérieur ou égal à 0',
        ];
    }
}
