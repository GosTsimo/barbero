<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateHolidayRequest extends FormRequest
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
            'start_date' => 'sometimes|date_format:Y-m-d',
            'end_date' => 'sometimes|date_format:Y-m-d',
            'reason' => 'sometimes|string|min:3|max:100',
            'description' => 'nullable|string|max:500',
            'status' => 'sometimes|in:pending,approved,rejected'
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'start_date.date_format' => 'La date de début doit être au format YYYY-MM-DD',
            'end_date.date_format' => 'La date de fin doit être au format YYYY-MM-DD',
            'reason.min' => 'La raison doit contenir au minimum 3 caractères',
            'reason.max' => 'La raison ne peut pas dépasser 100 caractères',
            'description.max' => 'La description ne peut pas dépasser 500 caractères',
            'status.in' => 'Le statut doit être: pending, approved ou rejected'
        ];
    }

    /**
     * Get the validated data from the request.
     */
    public function validated($key = null, $default = null)
    {
        $validated = parent::validated($key, $default);

        // If both dates are provided, validate end_date >= start_date
        if (isset($validated['start_date']) && isset($validated['end_date'])) {
            $startDate = strtotime($validated['start_date']);
            $endDate = strtotime($validated['end_date']);

            if ($endDate < $startDate) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'end_date' => ['La date de fin doit être égale ou après la date de début']
                ]);
            }
        }

        return $validated;
    }
}
