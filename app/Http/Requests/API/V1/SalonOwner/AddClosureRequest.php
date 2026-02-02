<?php

namespace App\Http\Requests\API\V1\SalonOwner;

use Illuminate\Foundation\Http\FormRequest;

class AddClosureRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'closure_date' => 'required|date_format:Y-m-d|after_or_equal:today',
            'start_time' => 'nullable|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i',
            'reason' => 'required|in:holiday,maintenance,private_event,emergency,other',
            'description' => 'nullable|string|max:255',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     */
    public function messages(): array
    {
        return [
            'closure_date.required' => 'La date de fermeture est obligatoire',
            'closure_date.date_format' => 'La date doit être au format YYYY-mm-dd',
            'closure_date.after_or_equal' => 'La date doit être aujourd\'hui ou dans le futur',
            
            'start_time.date_format' => 'L\'heure de début doit être au format HH:mm',
            'end_time.date_format' => 'L\'heure de fin doit être au format HH:mm',
            
            'reason.required' => 'La raison de la fermeture est obligatoire',
            'reason.in' => 'La raison doit être holiday, maintenance, private_event, emergency ou other',
            
            'description.string' => 'La description doit être du texte',
            'description.max' => 'La description ne doit pas dépasser 255 caractères',
        ];
    }
}
