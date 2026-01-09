<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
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
            'name' => 'required|string|max:100',
            'email' => 'nullable|email|unique:users,email',
            'phone_number' => 'required|string|max:20|unique:users,phone_number',
            'password' => 'required|string|min:6|confirmed',
            'role' => 'nullable|in:client,barber,salon_owner|not_in:admin',
            'language' => 'nullable|in:FR,EN,ES,AR,DE',
            
            // Champs spécifiques pour barbier
            'years_of_experience' => 'nullable|integer|min:0',
            'specialization' => 'nullable|string|max:255',
            'id_salon' => 'required_if:role,barber|integer|exists:salons,id_salon',
            
            // Champs spécifiques pour propriétaire de salon
            'business_name' => 'required_if:role,salon_owner|string|max:255',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'currency' => 'nullable|string|size:3',
            
            // Champs pour traçabilité et connectivité
            'device_token' => 'nullable|string',
            'device_type' => 'nullable|in:android,ios,web,mobile',
            'referral_code' => 'nullable|string|max:50',
            
            // Champs spécifiques pour client
            'hair_type' => 'nullable|in:straight,wavy,curly,coily,kinky',
            'beard_type' => 'nullable|in:none,stubble,short,medium,long',
            'preferences' => 'nullable|json',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Le nom est obligatoire',
            'name.max' => 'Le nom ne peut pas dépasser 100 caractères',
            'email.email' => 'L\'email doit être valide',
            'email.unique' => 'Cet email est déjà utilisé',
            'phone_number.required' => 'Le numéro de téléphone est obligatoire',
            'phone_number.unique' => 'Ce numéro de téléphone est déjà utilisé',
            'password.required' => 'Le mot de passe est obligatoire',
            'password.min' => 'Le mot de passe doit contenir au moins 6 caractères',
            'password.confirmed' => 'Les mots de passe ne correspondent pas',
            'role.in' => 'Le rôle doit être: client, barber ou salon_owner',
            'role.not_in' => 'Le rôle admin ne peut pas être donné lors de l\'inscription',
            'id_salon.required_if' => 'Un salon est requis pour les barbiers',
            'id_salon.exists' => 'Le salon sélectionné n\'existe pas',
            'business_name.required_if' => 'Le nom de l\'entreprise est requis pour les propriétaires de salon',
        ];
    }
}
