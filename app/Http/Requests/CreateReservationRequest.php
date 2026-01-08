<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateReservationRequest extends FormRequest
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
            'id_salon' => 'required|integer|exists:salons,id_salon',
            'id_barber' => 'sometimes|nullable|integer|exists:barbers,id_barber',
            'reservation_date' => 'required|date_format:Y-m-d|after_or_equal:today',
            'start_time' => 'required|date_format:H:i:s',
            'end_time' => 'required|date_format:H:i:s|after:start_time',
            'services' => 'required|array|min:1',
            'services.*' => 'integer|exists:services,id_service',
            'is_walk_in' => 'sometimes|boolean',
            'source' => 'sometimes|in:mobile_app,web,phone,walk_in',
            'status_notes' => 'nullable|string|max:500',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     */
    public function messages(): array
    {
        return [
            'id_salon.required' => 'Le salon est obligatoire',
            'id_salon.integer' => 'L\'ID du salon doit être un nombre entier',
            'id_salon.exists' => 'Le salon n\'existe pas',
            
            'reservation_date.required' => 'La date de réservation est obligatoire',
            'reservation_date.date_format' => 'La date doit être au format Y-m-d',
            'reservation_date.after_or_equal' => 'La date ne peut pas être dans le passé',
            
            'start_time.required' => 'L\'heure de début est obligatoire',
            'start_time.date_format' => 'L\'heure de début doit être au format H:i:s',
            
            'end_time.required' => 'L\'heure de fin est obligatoire',
            'end_time.date_format' => 'L\'heure de fin doit être au format H:i:s',
            'end_time.after' => 'L\'heure de fin doit être après l\'heure de début',
            
            'services.required' => 'Au moins un service est obligatoire',
            'services.array' => 'Les services doivent être un tableau',
            'services.min' => 'Au moins un service doit être sélectionné',
            'services.*.integer' => 'Chaque service doit être un ID numérique',
            'services.*.exists' => 'Un ou plusieurs services n\'existent pas',
            
            'id_barber.integer' => 'L\'ID du coiffeur doit être un nombre entier',
            'id_barber.exists' => 'Le coiffeur n\'existe pas',
            
            'is_walk_in.boolean' => 'La valeur de walk_in doit être un booléen',
            
            'source.in' => 'La source doit être l\'une des valeurs suivantes: mobile_app, web, phone, walk_in',
            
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
            'id_salon' => 'Salon',
            'id_barber' => 'Coiffeur',
            'reservation_date' => 'Date de réservation',
            'start_time' => 'Heure de début',
            'end_time' => 'Heure de fin',
            'services' => 'Services',
            'is_walk_in' => 'Client sans rendez-vous',
            'source' => 'Source',
            'status_notes' => 'Notes de statut',
        ];
    }
}
