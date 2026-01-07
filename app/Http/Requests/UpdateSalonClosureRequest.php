<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSalonClosureRequest extends FormRequest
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
            'closure_date' => 'sometimes|required|date_format:Y-m-d|after_or_equal:today',
            'start_time' => 'nullable|date_format:H:i:s',
            'end_time' => 'nullable|date_format:H:i:s|after:start_time',
            'reason' => 'sometimes|required|in:holiday,maintenance,private_event,emergency,other',
            'description' => 'nullable|string|max:255',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'closure_date.required' => 'La date de fermeture est requise',
            'closure_date.date_format' => 'La date doit être au format YYYY-MM-DD',
            'closure_date.after_or_equal' => 'La date doit être aujourd\'hui ou dans le futur',
            'start_time.date_format' => 'L\'heure de début doit être au format HH:mm:ss',
            'end_time.date_format' => 'L\'heure de fin doit être au format HH:mm:ss',
            'end_time.after' => 'L\'heure de fin doit être après l\'heure de début',
            'reason.required' => 'La raison de la fermeture est requise',
            'reason.in' => 'La raison doit être l\'une de: holiday, maintenance, private_event, emergency, other',
            'description.string' => 'La description doit être une chaîne de caractères',
            'description.max' => 'La description ne doit pas dépasser 255 caractères',
        ];
    }
}
