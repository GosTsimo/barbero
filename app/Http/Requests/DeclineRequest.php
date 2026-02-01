<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DeclineRequest extends FormRequest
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
            'cancellation_reason' => 'required|string|min:3|max:255',
            'reason_code_id' => 'nullable|integer|exists:reason_codes,id_reason'
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'cancellation_reason.required' => 'La raison d\'annulation est obligatoire',
            'cancellation_reason.min' => 'La raison d\'annulation doit contenir au minimum 3 caractères',
            'cancellation_reason.max' => 'La raison d\'annulation ne peut pas dépasser 255 caractères',
            'reason_code_id.integer' => 'L\'ID du code de raison doit être un nombre entier',
            'reason_code_id.exists' => 'Le code de raison spécifié n\'existe pas'
        ];
    }
}
