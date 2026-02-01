<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBlockedTimeRequest extends FormRequest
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
            'block_date' => 'sometimes|date_format:Y-m-d',
            'start_time' => 'sometimes|date_format:H:i',
            'end_time' => 'sometimes|date_format:H:i',
            'reason' => 'sometimes|string|min:3|max:100',
            'description' => 'nullable|string|max:500'
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'block_date.date_format' => 'La date doit être au format YYYY-MM-DD',
            'start_time.date_format' => 'L\'heure de début doit être au format HH:mm',
            'end_time.date_format' => 'L\'heure de fin doit être au format HH:mm',
            'reason.min' => 'La raison doit contenir au minimum 3 caractères',
            'reason.max' => 'La raison ne peut pas dépasser 100 caractères',
            'description.max' => 'La description ne peut pas dépasser 500 caractères'
        ];
    }

    /**
     * Get the validated data from the request.
     */
    public function validated($key = null, $default = null)
    {
        $validated = parent::validated($key, $default);

        // If start_time and end_time are both provided, validate end_time > start_time
        if (isset($validated['start_time']) && isset($validated['end_time'])) {
            $startTime = strtotime($validated['start_time']);
            $endTime = strtotime($validated['end_time']);

            if ($endTime <= $startTime) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'end_time' => ['L\'heure de fin doit être après l\'heure de début']
                ]);
            }
        }

        return $validated;
    }
}
