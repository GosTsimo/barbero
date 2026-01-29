<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MergeGuestAccountRequest extends FormRequest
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
     */
    public function rules(): array
    {
        return [
            'guest_phone' => 'required|string|regex:/^\+?[1-9]\d{1,14}$/'
        ];
    }

    /**
     * Get custom messages for validation errors.
     */
    public function messages(): array
    {
        return [
            'guest_phone.required' => 'Le numéro de téléphone est obligatoire',
            'guest_phone.regex' => 'Le format du téléphone doit être au format international (ex: +33612345678)',
        ];
    }
}
