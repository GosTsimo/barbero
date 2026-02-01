<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AddHolidayRequest extends FormRequest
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
            'start_date' => 'required|date_format:Y-m-d',
            'end_date' => 'required|date_format:Y-m-d|after_or_equal:start_date',
            'reason' => 'required|string|min:3|max:100',
            'description' => 'nullable|string|max:500',
            'status' => 'nullable|in:pending,approved,rejected'
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'start_date.required' => 'La date de début est obligatoire',
            'start_date.date_format' => 'La date de début doit être au format YYYY-MM-DD',
            'end_date.required' => 'La date de fin est obligatoire',
            'end_date.date_format' => 'La date de fin doit être au format YYYY-MM-DD',
            'end_date.after_or_equal' => 'La date de fin doit être égale ou après la date de début',
            'reason.required' => 'La raison est obligatoire',
            'reason.min' => 'La raison doit contenir au minimum 3 caractères',
            'reason.max' => 'La raison ne peut pas dépasser 100 caractères',
            'description.max' => 'La description ne peut pas dépasser 500 caractères',
            'status.in' => 'Le statut doit être: pending, approved ou rejected'
        ];
    }
}
