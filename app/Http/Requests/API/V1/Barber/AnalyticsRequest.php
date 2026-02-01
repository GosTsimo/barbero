<?php

namespace App\Http\Requests\API\V1\Barber;

use Illuminate\Foundation\Http\FormRequest;

class AnalyticsRequest extends FormRequest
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
            'start_date' => 'nullable|date_format:Y-m-d|before_or_equal:end_date',
            'end_date' => 'nullable|date_format:Y-m-d|after_or_equal:start_date',
            'period' => 'nullable|in:week,month,quarter,year,custom',
            'group_by' => 'nullable|in:day,week,month,service',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'start_date.date_format' => 'La date de début doit être au format YYYY-MM-DD.',
            'start_date.before_or_equal' => 'La date de début doit être avant ou égale à la date de fin.',
            'end_date.date_format' => 'La date de fin doit être au format YYYY-MM-DD.',
            'end_date.after_or_equal' => 'La date de fin doit être après ou égale à la date de début.',
            'period.in' => 'La période doit être: week, month, quarter, year ou custom.',
            'group_by.in' => 'Le groupement doit être: day, week, month ou service.',
        ];
    }

    /**
     * Get the validated data.
     */
    public function validated(): array
    {
        return parent::validated();
    }
}
