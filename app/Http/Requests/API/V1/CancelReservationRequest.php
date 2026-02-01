<?php

namespace App\Http\Requests\API\V1;

use Illuminate\Foundation\Http\FormRequest;

class CancelReservationRequest extends FormRequest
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
            'reason' => 'required|string|max:255',
            'reason_code_id' => 'nullable|integer|exists:reason_codes,id_reason',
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
            'reason.required' => 'La raison de l\'annulation est obligatoire',
            'reason.max' => 'La raison ne peut pas dépasser 255 caractères',
            'reason_code_id.exists' => 'Le code de raison spécifié n\'existe pas',
        ];
    }
}
