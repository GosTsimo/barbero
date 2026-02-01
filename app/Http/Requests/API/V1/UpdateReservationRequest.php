<?php

namespace App\Http\Requests\API\V1;

use Illuminate\Foundation\Http\FormRequest;

class UpdateReservationRequest extends FormRequest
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
            'notes' => 'nullable|string|max:500',
            'reminder_enabled' => 'nullable|boolean',
            'status_notes' => 'nullable|string|max:500',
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
            'notes.max' => 'Les notes ne peuvent pas dépasser 500 caractères',
            'status_notes.max' => 'Les notes de statut ne peuvent pas dépasser 500 caractères',
        ];
    }
}
