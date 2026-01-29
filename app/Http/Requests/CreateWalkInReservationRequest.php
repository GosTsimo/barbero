<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateWalkInReservationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Autorisation vérifiée dans le controller
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'id_salon' => 'required|integer|exists:salons,id_salon',
            'id_barber' => 'required|integer|exists:barbers,id_barber',
            'services' => 'required|array|min:1',
            'services.*' => 'integer|exists:services,id_service',
            'guest_name' => 'required|string|min:2|max:255',
            'guest_phone' => 'required|string|regex:/^\+?[1-9]\d{1,14}$/',
            'reservation_date' => 'required|date|date_format:Y-m-d|after_or_equal:today',
            'start_time' => 'required|date_format:H:i:s',
            'end_time' => 'required|date_format:H:i:s|after:start_time',
            'status_notes' => 'nullable|string|max:500'
        ];
    }

    /**
     * Get custom messages for validation errors.
     */
    public function messages(): array
    {
        return [
            'id_salon.required' => 'L\'ID du salon est obligatoire',
            'id_salon.exists' => 'Le salon n\'existe pas',
            
            'id_barber.required' => 'L\'ID du barbier est obligatoire',
            'id_barber.exists' => 'Le barbier n\'existe pas',
            
            'services.required' => 'Au moins un service est obligatoire',
            'services.array' => 'Les services doivent être un tableau',
            'services.min' => 'Au moins un service doit être sélectionné',
            'services.*.integer' => 'Chaque service doit être un ID numérique',
            'services.*.exists' => 'Un ou plusieurs services n\'existent pas',
            
            'guest_name.required' => 'Le nom du client est obligatoire',
            'guest_name.min' => 'Le nom doit contenir au moins 2 caractères',
            'guest_name.max' => 'Le nom ne peut pas dépasser 255 caractères',
            
            'guest_phone.required' => 'Le numéro de téléphone est obligatoire',
            'guest_phone.regex' => 'Le format du téléphone doit être au format international (ex: +33612345678)',
            
            'reservation_date.required' => 'La date de réservation est obligatoire',
            'reservation_date.date_format' => 'La date doit être au format Y-m-d',
            'reservation_date.after_or_equal' => 'La date doit être aujourd\'hui ou une date future',
            
            'start_time.required' => 'L\'heure de début est obligatoire',
            'start_time.date_format' => 'L\'heure de début doit être au format H:i:s',
            
            'end_time.required' => 'L\'heure de fin est obligatoire',
            'end_time.date_format' => 'L\'heure de fin doit être au format H:i:s',
            'end_time.after' => 'L\'heure de fin doit être après l\'heure de début',
            
            'status_notes.max' => 'Les notes ne peuvent pas dépasser 500 caractères',
        ];
    }
}
