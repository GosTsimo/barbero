<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateReservationRequest extends FormRequest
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
     */
    public function rules(): array
    {
        return [
            'reservation_date' => 'sometimes|date_format:Y-m-d|after_or_equal:today',
            'start_time' => 'sometimes|date_format:H:i:s',
            'end_time' => 'sometimes|date_format:H:i:s|after:start_time',
            'status_notes' => 'nullable|string|max:500',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     */
    public function messages(): array
    {
        return [
            'reservation_date.date_format' => 'La date doit être au format Y-m-d',
            'reservation_date.after_or_equal' => 'La date ne peut pas être dans le passé',
            
            'start_time.date_format' => 'L\'heure de début doit être au format H:i:s',
            
            'end_time.date_format' => 'L\'heure de fin doit être au format H:i:s',
            'end_time.after' => 'L\'heure de fin doit être après l\'heure de début',
            
            'status_notes.string' => 'Les notes de statut doivent être une chaîne de caractères',
            'status_notes.max' => 'Les notes de statut ne peuvent pas dépasser 500 caractères',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'reservation_date' => 'Date de réservation',
            'start_time' => 'Heure de début',
            'end_time' => 'Heure de fin',
            'status_notes' => 'Notes de statut',
        ];
    }
}
