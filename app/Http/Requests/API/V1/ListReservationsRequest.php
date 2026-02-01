<?php

namespace App\Http\Requests\API\V1;

use Illuminate\Foundation\Http\FormRequest;

class ListReservationsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'page' => 'nullable|integer|min:1',
            'per_page' => 'nullable|integer|min:1|max:100',
            'status' => 'nullable|in:pending,confirmed,completed,cancelled,no_show,rescheduled',
            'sort_by' => 'nullable|in:newest,oldest,date_asc,date_desc',
            'from_date' => 'nullable|date|date_format:Y-m-d',
            'to_date' => 'nullable|date|date_format:Y-m-d|after_or_equal:from_date',
            'salon_id' => 'nullable|integer|exists:salons,id_salon',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'page.integer' => 'Le numéro de page doit être un entier',
            'per_page.max' => 'Le nombre de réservations par page ne peut pas dépasser 100',
            'status.in' => 'Le statut doit être: pending, confirmed, completed, cancelled, no_show ou rescheduled',
            'sort_by.in' => 'Le tri doit être: newest, oldest, date_asc ou date_desc',
            'from_date.date_format' => 'La date de début doit être au format YYYY-MM-DD',
            'to_date.date_format' => 'La date de fin doit être au format YYYY-MM-DD',
            'to_date.after_or_equal' => 'La date de fin doit être après ou égale à la date de début',
            'salon_id.exists' => 'Le salon spécifié n\'existe pas',
        ];
    }
}
