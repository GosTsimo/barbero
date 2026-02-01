<?php

namespace App\Http\Requests\API\V1;

use Illuminate\Foundation\Http\FormRequest;

class AvailabilityRequest extends FormRequest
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
            'date' => 'required|date|after_or_equal:today',
            'barber_id' => 'nullable|integer|exists:barbers,id_barber',
            'service_id' => 'nullable|integer|exists:services,id_service',
            'duration_minutes' => 'nullable|integer|min:15|max:480',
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
            'date.required' => 'La date est obligatoire',
            'date.date' => 'La date doit être au format valide',
            'date.after_or_equal' => 'La date doit être aujourd\'hui ou dans le futur',
            'barber_id.exists' => 'Le barbier spécifié n\'existe pas',
            'service_id.exists' => 'Le service spécifié n\'existe pas',
            'duration_minutes.min' => 'La durée minimale est 15 minutes',
            'duration_minutes.max' => 'La durée maximale est 480 minutes (8 heures)',
        ];
    }
}
