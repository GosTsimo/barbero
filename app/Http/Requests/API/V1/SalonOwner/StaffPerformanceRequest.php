<?php

namespace App\Http\Requests\API\V1\SalonOwner;

use Illuminate\Foundation\Http\FormRequest;

class StaffPerformanceRequest extends FormRequest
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
     * @return array
     */
    public function rules()
    {
        return [
            'date_from' => 'nullable|date_format:Y-m-d',
            'date_to' => 'nullable|date_format:Y-m-d|after_or_equal:date_from',
            'period' => 'nullable|in:week,month,year,all',
            'metric_type' => 'nullable|in:revenue,bookings,ratings,completion,clients,services',
            'barber_status' => 'nullable|in:active,inactive,on_leave,all',
            'sort_by' => 'nullable|in:revenue,bookings,rating,completion_rate,clients_served',
            'order' => 'nullable|in:asc,desc',
            'limit' => 'nullable|integer|min:1|max:100',
            'include_details' => 'nullable|boolean'
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'date_from.date_format' => 'La date de début doit être au format YYYY-MM-DD',
            'date_to.date_format' => 'La date de fin doit être au format YYYY-MM-DD',
            'date_to.after_or_equal' => 'La date de fin doit être égale ou après la date de début',
            'period.in' => 'La période doit être l\'une de: week, month, year, all',
            'metric_type.in' => 'Le type de métrique doit être l\'un de: revenue, bookings, ratings, completion, clients, services',
            'barber_status.in' => 'Le statut doit être l\'un de: active, inactive, on_leave, all',
            'sort_by.in' => 'Le tri doit être l\'un de: revenue, bookings, rating, completion_rate, clients_served',
            'order.in' => 'L\'ordre doit être asc ou desc',
            'limit.max' => 'La limite ne peut pas dépasser 100'
        ];
    }
}
