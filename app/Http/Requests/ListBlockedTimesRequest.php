<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ListBlockedTimesRequest extends FormRequest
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
            'start_date' => 'nullable|date_format:Y-m-d',
            'end_date' => 'nullable|date_format:Y-m-d|after_or_equal:start_date',
            'per_page' => 'nullable|integer|min:1|max:100',
            'page' => 'nullable|integer|min:1'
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
            'end_date.after_or_equal' => 'La date de fin doit être égale ou après la date de début',
            'per_page.integer' => 'Le nombre d\'éléments par page doit être un entier',
            'per_page.min' => 'Le nombre d\'éléments par page doit être au minimum 1',
            'per_page.max' => 'Le nombre d\'éléments par page ne peut pas dépasser 100',
            'page.integer' => 'Le numéro de page doit être un entier',
            'page.min' => 'Le numéro de page doit être au minimum 1'
        ];
    }
}
