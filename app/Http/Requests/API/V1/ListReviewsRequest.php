<?php

namespace App\Http\Requests\API\V1;

use Illuminate\Foundation\Http\FormRequest;

class ListReviewsRequest extends FormRequest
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
            'sort_by' => 'nullable|in:newest,oldest,rating_high,rating_low,helpful',
            'min_rating' => 'nullable|integer|min:1|max:5',
            'max_rating' => 'nullable|integer|min:1|max:5',
            'verified_only' => 'nullable|boolean',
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
            'per_page.integer' => 'Le nombre d\'avis par page doit être un entier',
            'per_page.max' => 'Le nombre d\'avis par page ne peut pas dépasser 100',
            'sort_by.in' => 'Le tri doit être: newest, oldest, rating_high, rating_low ou helpful',
            'min_rating.integer' => 'La note minimale doit être un entier entre 1 et 5',
            'max_rating.integer' => 'La note maximale doit être un entier entre 1 et 5',
        ];
    }
}
