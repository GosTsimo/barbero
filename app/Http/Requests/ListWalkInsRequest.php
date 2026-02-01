<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ListWalkInsRequest extends FormRequest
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
            'status' => 'nullable|in:pending,confirmed,completed,cancelled,no-show,rescheduled',
            'start_date' => 'nullable|date_format:Y-m-d',
            'end_date' => 'nullable|date_format:Y-m-d|after_or_equal:start_date',
            'per_page' => 'nullable|integer|min:1|max:100',
            'page' => 'nullable|integer|min:1',
            'sort_by' => 'nullable|in:reservation_date,created_at,total_price',
            'order' => 'nullable|in:asc,desc'
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'status.in' => 'Le statut doit être l\'un des suivants: pending, confirmed, completed, cancelled, no-show, rescheduled',
            'start_date.date_format' => 'La date de début doit être au format YYYY-MM-DD',
            'end_date.date_format' => 'La date de fin doit être au format YYYY-MM-DD',
            'end_date.after_or_equal' => 'La date de fin doit être égale ou après la date de début',
            'per_page.integer' => 'Le nombre de walk-ins par page doit être un entier',
            'per_page.max' => 'Le nombre de walk-ins par page ne peut pas dépasser 100',
            'page.integer' => 'Le numéro de page doit être un entier',
            'sort_by.in' => 'Le tri doit être l\'un des suivants: reservation_date, created_at, total_price',
            'order.in' => 'L\'ordre doit être asc ou desc'
        ];
    }
}
