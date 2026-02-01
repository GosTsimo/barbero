<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BlockTimeRequest extends FormRequest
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
            'block_date' => 'required|date_format:Y-m-d',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'reason' => 'required|string|min:3|max:100',
            'description' => 'nullable|string|max:500'
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'block_date.required' => 'La date du bloc est obligatoire',
            'block_date.date_format' => 'La date doit être au format YYYY-MM-DD',
            'start_time.required' => 'L\'heure de début est obligatoire',
            'start_time.date_format' => 'L\'heure de début doit être au format HH:mm',
            'end_time.required' => 'L\'heure de fin est obligatoire',
            'end_time.date_format' => 'L\'heure de fin doit être au format HH:mm',
            'end_time.after' => 'L\'heure de fin doit être après l\'heure de début',
            'reason.required' => 'La raison du bloc est obligatoire',
            'reason.min' => 'La raison doit contenir au minimum 3 caractères',
            'reason.max' => 'La raison ne peut pas dépasser 100 caractères',
            'description.max' => 'La description ne peut pas dépasser 500 caractères'
        ];
    }
}
