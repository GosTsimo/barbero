<?php

namespace App\Http\Requests\API\V1;

use Illuminate\Foundation\Http\FormRequest;

class GetAvailableBarbersRequest extends FormRequest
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
            'id_service' => 'required|integer|exists:services,id_service',
            'reservation_date' => 'required|date|date_format:Y-m-d|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'sort_by' => 'nullable|in:rating,experience,newest,availability',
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
            'id_service.required' => 'Le service est obligatoire',
            'id_service.exists' => 'Le service spécifié n\'existe pas',
            'reservation_date.required' => 'La date est obligatoire',
            'reservation_date.date_format' => 'La date doit être au format YYYY-MM-DD',
            'reservation_date.after_or_equal' => 'La date doit être aujourd\'hui ou dans le futur',
            'start_time.required' => 'L\'heure est obligatoire',
            'start_time.date_format' => 'L\'heure doit être au format HH:mm',
            'sort_by.in' => 'Le tri doit être: rating, experience, newest ou availability',
        ];
    }
}
