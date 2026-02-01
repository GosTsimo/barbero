<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ListClientsRequest extends FormRequest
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
            'per_page' => 'nullable|integer|min:1|max:100',
            'page' => 'nullable|integer|min:1',
            'sort_by' => 'nullable|in:name,phone,created_at,number_of_visits,average_spent',
            'order' => 'nullable|in:asc,desc',
            'visit_status' => 'nullable|in:regular,occasional,inactive'
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'per_page.integer' => 'Le nombre de clients par page doit être un entier',
            'per_page.max' => 'Le nombre de clients par page ne peut pas dépasser 100',
            'page.integer' => 'Le numéro de page doit être un entier',
            'sort_by.in' => 'Le tri doit être l\'un des suivants: name, phone, created_at, number_of_visits, average_spent',
            'order.in' => 'L\'ordre doit être asc ou desc',
            'visit_status.in' => 'Le statut de visite doit être: regular, occasional ou inactive'
        ];
    }
}
