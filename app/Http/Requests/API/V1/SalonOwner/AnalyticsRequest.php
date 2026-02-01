<?php

namespace App\Http\Requests\API\V1\SalonOwner;

use Illuminate\Foundation\Http\FormRequest;

class AnalyticsRequest extends FormRequest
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
            'period' => 'nullable|in:today,week,month,year,custom',
            'metric_type' => 'nullable|string|max:50',
            'breakdown_by' => 'nullable|in:day,week,month,service,barber,payment_status,client_type',
            'limit' => 'nullable|integer|min:1|max:100',
            'offset' => 'nullable|integer|min:0',
            'sort_by' => 'nullable|in:date,revenue,count,value,rating',
            'order' => 'nullable|in:asc,desc'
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
            'period.in' => 'La période doit être l\'une de: today, week, month, year, custom',
            'breakdown_by.in' => 'La ventilation doit être l\'une de: day, week, month, service, barber, payment_status, client_type',
            'limit.max' => 'La limite ne peut pas dépasser 100',
            'sort_by.in' => 'Le tri doit être l\'un de: date, revenue, count, value, rating',
            'order.in' => 'L\'ordre doit être asc ou desc'
        ];
    }
}
