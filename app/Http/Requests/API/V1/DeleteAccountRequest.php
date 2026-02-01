<?php

namespace App\Http\Requests\API\V1;

use Illuminate\Foundation\Http\FormRequest;

class DeleteAccountRequest extends FormRequest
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
            'password' => 'required|string|min:6',
            'confirm_deletion' => 'required|in:yes,true,1',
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
            'password.required' => 'Le mot de passe est requis pour confirmer la suppression',
            'password.min' => 'Le mot de passe doit contenir au moins 6 caractères',
            'confirm_deletion.required' => 'Vous devez confirmer la suppression du compte',
            'confirm_deletion.in' => 'Vous devez entrer "yes" ou "true" pour confirmer',
        ];
    }
}
