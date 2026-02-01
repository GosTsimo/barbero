<?php

namespace App\Http\Requests\API\V1;

use Illuminate\Foundation\Http\FormRequest;

class RegisterPushTokenRequest extends FormRequest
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
            'token' => 'required|string|min:10|max:500',
            'device_type' => 'required|string|in:ios,android,web',
            'device_name' => 'nullable|string|max:255',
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
            'token.required' => 'Le token push est obligatoire.',
            'token.string' => 'Le token push doit être une chaîne de caractères.',
            'token.min' => 'Le token push est trop court.',
            'token.max' => 'Le token push est trop long.',
            'device_type.required' => 'Le type d\'appareil est obligatoire.',
            'device_type.in' => 'Le type d\'appareil doit être iOS, Android ou Web.',
            'device_name.max' => 'Le nom de l\'appareil ne peut pas dépasser 255 caractères.',
        ];
    }
}
