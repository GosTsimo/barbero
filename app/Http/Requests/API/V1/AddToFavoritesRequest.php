<?php

namespace App\Http\Requests\API\V1;

use Illuminate\Foundation\Http\FormRequest;

class AddToFavoritesRequest extends FormRequest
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
            'id_salon' => 'required|integer|exists:salons,id_salon',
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
            'id_salon.required' => 'Le salon est obligatoire',
            'id_salon.integer' => 'L\'ID du salon doit être un entier',
            'id_salon.exists' => 'Le salon spécifié n\'existe pas',
        ];
    }
}
