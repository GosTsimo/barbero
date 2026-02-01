<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateScheduleRequest extends FormRequest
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
            'schedule' => 'required|array|min:1',
            'schedule.*.day_of_week' => 'required|integer|min:0|max:6',
            'schedule.*.opening_time' => 'required|date_format:H:i',
            'schedule.*.closing_time' => 'required|date_format:H:i',
            'schedule.*.is_closed' => 'required|boolean',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'schedule.required' => 'Le planning est requis.',
            'schedule.array' => 'Le planning doit être un tableau.',
            'schedule.min' => 'Le planning doit contenir au moins un jour.',
            'schedule.*.day_of_week.required' => 'Le jour de la semaine est requis.',
            'schedule.*.day_of_week.integer' => 'Le jour de la semaine doit être un nombre entier.',
            'schedule.*.day_of_week.min' => 'Le jour de la semaine doit être entre 0 et 6.',
            'schedule.*.day_of_week.max' => 'Le jour de la semaine doit être entre 0 et 6.',
            'schedule.*.opening_time.required' => 'L\'heure d\'ouverture est requise.',
            'schedule.*.opening_time.date_format' => 'L\'heure d\'ouverture doit être au format HH:mm.',
            'schedule.*.closing_time.required' => 'L\'heure de fermeture est requise.',
            'schedule.*.closing_time.date_format' => 'L\'heure de fermeture doit être au format HH:mm.',
            'schedule.*.is_closed.required' => 'Le statut du jour est requis.',
            'schedule.*.is_closed.boolean' => 'Le statut du jour doit être un booléen.',
        ];
    }
}
