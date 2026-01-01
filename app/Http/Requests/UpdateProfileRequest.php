<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileRequest extends FormRequest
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
            'name' => 'sometimes|required|string|max:255',
            'first_name' => 'sometimes|string|max:100',
            'last_name' => 'sometimes|string|max:100',
            'email' => 'sometimes|required|email|max:255|unique:users,email,' . $this->user()->id_user . ',id_user',
            'phone_number' => 'sometimes|string|max:20|nullable',
            'language' => 'sometimes|in:en,fr,ar',
            'profile_picture_url' => 'sometimes|string|max:500|nullable|url',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Le nom est requis',
            'name.string' => 'Le nom doit être une chaîne de caractères',
            'name.max' => 'Le nom ne doit pas dépasser 255 caractères',
            'email.required' => 'L\'email est requis',
            'email.email' => 'L\'email doit être une adresse email valide',
            'email.unique' => 'Cet email est déjà utilisé',
            'phone_number.max' => 'Le numéro de téléphone ne doit pas dépasser 20 caractères',
            'language.in' => 'La langue doit être : en, fr, ou ar',
            'profile_picture_url.url' => 'Le lien de la photo de profil doit être une URL valide',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Si first_name et last_name sont fournis, les combiner en name
        if ($this->has('first_name') || $this->has('last_name')) {
            $firstName = $this->input('first_name', $this->extractFirstName($this->user()->name));
            $lastName = $this->input('last_name', $this->extractLastName($this->user()->name));
            $this->merge([
                'name' => trim($firstName . ' ' . $lastName),
            ]);
        }
    }

    /**
     * Extract first name from full name
     */
    private function extractFirstName($fullName): string
    {
        $parts = explode(' ', trim($fullName));
        return $parts[0] ?? '';
    }

    /**
     * Extract last name from full name
     */
    private function extractLastName($fullName): string
    {
        $parts = explode(' ', trim($fullName));
        return count($parts) > 1 ? implode(' ', array_slice($parts, 1)) : '';
    }
}
