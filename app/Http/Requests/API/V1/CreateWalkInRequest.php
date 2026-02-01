<?php

namespace App\Http\Requests\API\V1;

use Illuminate\Foundation\Http\FormRequest;

class CreateWalkInRequest extends FormRequest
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
            'id_barber' => 'required|integer|exists:barbers,id_barber',
            'services' => 'required|array|min:1',
            'services.*' => 'integer|exists:services,id_service',
            'client_name' => 'required|string|max:255',
            'client_phone' => 'nullable|string|max:20',
            'client_email' => 'nullable|email|max:255',
            'notes' => 'nullable|string|max:500',
            'total_price' => 'nullable|numeric|min:0',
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
            'id_salon.exists' => 'Le salon spécifié n\'existe pas',
            'id_barber.required' => 'Le barbier est obligatoire',
            'id_barber.exists' => 'Le barbier spécifié n\'existe pas',
            'services.required' => 'Au moins un service est obligatoire',
            'services.*.exists' => 'Un des services spécifiés n\'existe pas',
            'client_name.required' => 'Le nom du client est obligatoire',
            'client_name.max' => 'Le nom ne peut pas dépasser 255 caractères',
            'client_phone.max' => 'Le téléphone ne peut pas dépasser 20 caractères',
            'client_email.email' => 'L\'email doit être valide',
            'client_email.max' => 'L\'email ne peut pas dépasser 255 caractères',
            'notes.max' => 'Les notes ne peuvent pas dépasser 500 caractères',
            'total_price.numeric' => 'Le prix total doit être un nombre',
            'total_price.min' => 'Le prix total doit être supérieur ou égal à 0',
        ];
    }
}
