<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateNoteRequest extends FormRequest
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
            'note_content' => 'required|string|min:5|max:2000',
            'note_type' => 'nullable|in:general,medical,preference,behavior,follow_up',
            'is_private' => 'nullable|boolean'
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'note_content.required' => 'Le contenu de la note est obligatoire',
            'note_content.min' => 'La note doit contenir au minimum 5 caractères',
            'note_content.max' => 'La note ne peut pas dépasser 2000 caractères',
            'note_type.in' => 'Le type de note doit être: general, medical, preference, behavior ou follow_up',
            'is_private.boolean' => 'La note privée doit être un booléen'
        ];
    }
}
