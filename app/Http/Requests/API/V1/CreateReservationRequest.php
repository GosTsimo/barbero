<?php

namespace App\Http\Requests\API\V1;

use Illuminate\Foundation\Http\FormRequest;

class CreateReservationRequest extends FormRequest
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
            'id_salon' => 'required|integer|exists:salons,id_salon',
            'id_barber' => 'required|integer|exists:barbers,id_barber',
            'services' => 'required|array|min:1',
            'services.*' => 'integer|exists:services,id_service',
            'reservation_date' => 'required|date|date_format:Y-m-d|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'notes' => 'nullable|string|max:500',
            'reminder_enabled' => 'nullable|boolean',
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
            'id_salon.required' => 'Le salon est obligatoire',
            'id_salon.exists' => 'Le salon spécifié n\'existe pas',
            'id_barber.required' => 'Le barbier est obligatoire',
            'id_barber.exists' => 'Le barbier spécifié n\'existe pas',
            'services.required' => 'Au moins un service est obligatoire',
            'services.*.exists' => 'Un des services spécifiés n\'existe pas',
            'reservation_date.required' => 'La date de réservation est obligatoire',
            'reservation_date.date_format' => 'La date doit être au format YYYY-MM-DD',
            'reservation_date.after_or_equal' => 'La date doit être aujourd\'hui ou dans le futur',
            'start_time.required' => 'L\'heure de début est obligatoire',
            'start_time.date_format' => 'L\'heure doit être au format HH:mm',
        ];
    }
}
