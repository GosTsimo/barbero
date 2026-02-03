<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateWalkInRequest extends FormRequest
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
            'client_id' => 'nullable|integer|exists:clients,id_client',
            'client_name' => 'required_if:client_id,null|string|min:2|max:100',
            'client_phone' => 'nullable|string|min:7|max:20',
            'client_email' => 'nullable|email|max:255',
            'reservation_date' => 'required|date_format:Y-m-d',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'service_ids' => 'required|array|min:1',
            'service_ids.*' => 'integer|exists:services,id_service',
            'notes' => 'nullable|string|max:500',
            'reminder_enabled' => 'nullable|boolean'
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'client_id.integer' => 'L\'ID du client doit être un nombre entier',
            'client_id.exists' => 'Le client spécifié n\'existe pas',
            'client_name.required_if' => 'Le nom du client est obligatoire',
            'client_name.min' => 'Le nom du client doit contenir au minimum 2 caractères',
            'client_name.max' => 'Le nom du client ne peut pas dépasser 100 caractères',
            'client_phone.min' => 'Le numéro de téléphone doit contenir au minimum 7 caractères',
            'client_phone.max' => 'Le numéro de téléphone ne peut pas dépasser 20 caractères',
            'client_email.email' => 'L\'adresse email doit être valide',
            'reservation_date.required' => 'La date de réservation est obligatoire',
            'reservation_date.date_format' => 'La date de réservation doit être au format YYYY-MM-DD',
            'start_time.required' => 'L\'heure de début est obligatoire',
            'start_time.date_format' => 'L\'heure de début doit être au format HH:mm',
            'end_time.required' => 'L\'heure de fin est obligatoire',
            'end_time.date_format' => 'L\'heure de fin doit être au format HH:mm',
            'end_time.after' => 'L\'heure de fin doit être après l\'heure de début',
            'service_ids.required' => 'Au moins un service est obligatoire',
            'service_ids.array' => 'Les services doivent être un tableau',
            'service_ids.min' => 'Au moins un service doit être sélectionné',
            'service_ids.*.integer' => 'Chaque ID de service doit être un nombre entier',
            'service_ids.*.exists' => 'Un ou plusieurs services n\'existent pas',
            'notes.max' => 'Les notes ne peuvent pas dépasser 500 caractères',
            'reminder_enabled.boolean' => 'Le rappel doit être true ou false'
        ];
    }
}
