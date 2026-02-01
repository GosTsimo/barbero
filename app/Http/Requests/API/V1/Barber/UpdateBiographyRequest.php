<?php

namespace App\Http\Requests\API\V1\Barber;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBiographyRequest extends FormRequest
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
            'biography' => 'required|string|max:5000',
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
            'biography.required' => 'La biographie est requise',
            'biography.string' => 'La biographie doit être une chaîne de caractères',
            'biography.max' => 'La biographie ne peut pas dépasser 5000 caractères',
        ];
    }
}
