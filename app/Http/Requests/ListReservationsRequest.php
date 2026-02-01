<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ListReservationsRequest extends FormRequest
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
            'client_id' => 'nullable|integer|min:1',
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
            'client_id.integer' => 'L\'ID du client doit être un nombre entier',
            'per_page.integer' => 'Le nombre de réservations par page doit être un entier',
            'per_page.max' => 'Le nombre de réservations par page ne peut pas dépasser 100',
            'page.integer' => 'Le numéro de page doit être un entier',
            'sort_by.in' => 'Le tri doit être l\'un des suivants: reservation_date, created_at, total_price',
            'order.in' => 'L\'ordre doit être asc ou desc'
        ];
    }
}
