<?php

namespace App\Http\Requests\API\V1;

use Illuminate\Foundation\Http\FormRequest;

class CheckAvailabilityRequest extends FormRequest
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
            'reservation_date' => 'required|date|date_format:Y-m-d|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'duration_minutes' => 'required|integer|min:15|max:480',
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
            'reservation_date.required' => 'La date est obligatoire',
            'reservation_date.date_format' => 'La date doit être au format YYYY-MM-DD',
            'reservation_date.after_or_equal' => 'La date doit être aujourd\'hui ou dans le futur',
            'start_time.required' => 'L\'heure de début est obligatoire',
            'start_time.date_format' => 'L\'heure doit être au format HH:mm',
            'duration_minutes.required' => 'La durée est obligatoire',
            'duration_minutes.integer' => 'La durée doit être un entier',
            'duration_minutes.min' => 'La durée minimale est 15 minutes',
            'duration_minutes.max' => 'La durée maximale est 480 minutes',
        ];
    }
}
