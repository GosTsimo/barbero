<?php

namespace App\Http\Requests\API\V1;

use Illuminate\Foundation\Http\FormRequest;

class RescheduleRequest extends FormRequest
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
            'new_reservation_date' => 'required|date|date_format:Y-m-d|after_or_equal:today',
            'new_start_time' => 'required|date_format:H:i',
            'id_barber' => 'nullable|integer|exists:barbers,id_barber',
            'reason' => 'nullable|string|max:255',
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
            'new_reservation_date.required' => 'La nouvelle date est obligatoire',
            'new_reservation_date.date_format' => 'La date doit être au format YYYY-MM-DD',
            'new_reservation_date.after_or_equal' => 'La date doit être aujourd\'hui ou dans le futur',
            'new_start_time.required' => 'La nouvelle heure est obligatoire',
            'new_start_time.date_format' => 'L\'heure doit être au format HH:mm',
            'id_barber.exists' => 'Le barbier spécifié n\'existe pas',
        ];
    }
}
