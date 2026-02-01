<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SearchClientsRequest extends FormRequest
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
            'query' => 'required|string|min:2|max:100',
            'search_by' => 'nullable|in:name,phone,email',
            'per_page' => 'nullable|integer|min:1|max:50'
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'query.required' => 'Le terme de recherche est obligatoire',
            'query.min' => 'Le terme de recherche doit contenir au minimum 2 caractères',
            'query.max' => 'Le terme de recherche ne peut pas dépasser 100 caractères',
            'search_by.in' => 'La recherche doit être par: name, phone ou email',
            'per_page.integer' => 'Le nombre de résultats par page doit être un entier',
            'per_page.max' => 'Le nombre de résultats par page ne peut pas dépasser 50'
        ];
    }
}
