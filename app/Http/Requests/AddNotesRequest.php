<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AddNotesRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'notes' => 'required|string|min:1|max:500'
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'notes.required' => 'Les notes sont obligatoires',
            'notes.min' => 'Les notes doivent contenir au minimum 1 caractère',
            'notes.max' => 'Les notes ne peuvent pas dépasser 500 caractères'
        ];
    }
}
