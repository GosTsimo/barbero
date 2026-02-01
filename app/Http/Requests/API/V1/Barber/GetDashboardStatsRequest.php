<?php

namespace App\Http\Requests\API\V1\Barber;

use Illuminate\Foundation\Http\FormRequest;

class GetDashboardStatsRequest extends FormRequest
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
            'period' => 'nullable|in:today,week,month,year',
            'include_upcoming' => 'nullable|boolean',
            'include_reviews' => 'nullable|boolean',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'period.in' => 'La période doit être: today, week, month ou year.',
            'include_upcoming.boolean' => 'include_upcoming doit être un booléen.',
            'include_reviews.boolean' => 'include_reviews doit être un booléen.',
        ];
    }
}
