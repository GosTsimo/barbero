<?php

namespace App\Http\Requests\API\V1\SalonOwner;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePaymentSettingsRequest extends FormRequest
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
            // Payment methods
            'accepted_payment_methods' => 'nullable|array|min:1',
            'accepted_payment_methods.*' => 'string|in:card,cash,mobile_money,bank_transfer,check',
            
            // Payment processing
            'automatic_payment' => 'nullable|boolean',
            'payment_terms_days' => 'nullable|integer|min:0|max:90',
            'require_deposit' => 'nullable|boolean',
            'deposit_percentage' => 'nullable|numeric|min:0|max:100',
            
            // Refund policy
            'refund_allowed' => 'nullable|boolean',
            'refund_deadline_hours' => 'nullable|integer|min:0|max:336',
            
            // Invoice settings
            'auto_generate_invoice' => 'nullable|boolean',
            'invoice_prefix' => 'nullable|string|max:20',
            'invoice_notes' => 'nullable|string|max:500',
            
            // Payment thresholds and limits
            'minimum_payment_amount' => 'nullable|numeric|min:0',
            'maximum_payment_amount' => 'nullable|numeric|min:0',
            'daily_payment_limit' => 'nullable|numeric|min:0',
            
            // Bank account details
            'bank_account_name' => 'nullable|string|max:255',
            'bank_name' => 'nullable|string|max:255',
            'bank_account_number' => 'nullable|string|max:50',
            'bank_routing_number' => 'nullable|string|max:20',
            
            // Payment gateway
            'payment_gateway' => 'nullable|string|in:stripe,paypal,square,custom',
            'payment_gateway_api_key' => 'nullable|string|max:500',
            
            // Commission and fees
            'commission_percentage' => 'nullable|numeric|min:0|max:100',
            'transaction_fee_type' => 'nullable|string|in:fixed,percentage',
            'transaction_fee_amount' => 'nullable|numeric|min:0',
            
            // Late payment settings
            'late_payment_enabled' => 'nullable|boolean',
            'late_payment_fee_percentage' => 'nullable|numeric|min:0|max:50',
            'late_payment_days' => 'nullable|integer|min:1|max:90',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     */
    public function messages(): array
    {
        return [
            'accepted_payment_methods.array' => 'Les méthodes de paiement doivent être un tableau',
            'accepted_payment_methods.min' => 'Vous devez accepter au moins une méthode de paiement',
            'accepted_payment_methods.*.in' => 'La méthode de paiement doit être: card, cash, mobile_money, bank_transfer ou check',
            
            'automatic_payment.boolean' => 'Le paiement automatique doit être vrai ou faux',
            
            'payment_terms_days.integer' => 'Les conditions de paiement doivent être un nombre entier',
            'payment_terms_days.min' => 'Les conditions de paiement doivent être au minimum 0 jours',
            'payment_terms_days.max' => 'Les conditions de paiement ne peuvent pas dépasser 90 jours',
            
            'require_deposit.boolean' => 'L\'exigence de dépôt doit être vrai ou faux',
            
            'deposit_percentage.numeric' => 'Le pourcentage de dépôt doit être un nombre',
            'deposit_percentage.min' => 'Le pourcentage de dépôt doit être au minimum 0%',
            'deposit_percentage.max' => 'Le pourcentage de dépôt ne peut pas dépasser 100%',
            
            'refund_allowed.boolean' => 'Le remboursement doit être vrai ou faux',
            
            'refund_deadline_hours.integer' => 'La date limite de remboursement doit être un nombre entier',
            'refund_deadline_hours.min' => 'La date limite de remboursement doit être au minimum 0 heures',
            'refund_deadline_hours.max' => 'La date limite de remboursement ne peut pas dépasser 336 heures',
            
            'auto_generate_invoice.boolean' => 'La génération automatique de facture doit être vrai ou faux',
            
            'invoice_prefix.string' => 'Le préfixe de facture doit être une chaîne',
            'invoice_prefix.max' => 'Le préfixe de facture ne peut pas dépasser 20 caractères',
            
            'invoice_notes.string' => 'Les notes de facture doivent être une chaîne',
            'invoice_notes.max' => 'Les notes de facture ne peuvent pas dépasser 500 caractères',
            
            'minimum_payment_amount.numeric' => 'Le montant minimum doit être un nombre',
            'minimum_payment_amount.min' => 'Le montant minimum doit être au minimum 0',
            
            'maximum_payment_amount.numeric' => 'Le montant maximum doit être un nombre',
            'maximum_payment_amount.min' => 'Le montant maximum doit être au minimum 0',
            
            'daily_payment_limit.numeric' => 'La limite quotidienne doit être un nombre',
            'daily_payment_limit.min' => 'La limite quotidienne doit être au minimum 0',
            
            'bank_account_name.string' => 'Le nom du compte bancaire doit être une chaîne',
            'bank_account_name.max' => 'Le nom du compte ne peut pas dépasser 255 caractères',
            
            'bank_name.string' => 'Le nom de la banque doit être une chaîne',
            'bank_name.max' => 'Le nom de la banque ne peut pas dépasser 255 caractères',
            
            'bank_account_number.string' => 'Le numéro de compte doit être une chaîne',
            'bank_account_number.max' => 'Le numéro de compte ne peut pas dépasser 50 caractères',
            
            'bank_routing_number.string' => 'Le code de routage doit être une chaîne',
            'bank_routing_number.max' => 'Le code de routage ne peut pas dépasser 20 caractères',
            
            'payment_gateway.in' => 'La passerelle de paiement doit être: stripe, paypal, square ou custom',
            
            'payment_gateway_api_key.string' => 'La clé API doit être une chaîne',
            'payment_gateway_api_key.max' => 'La clé API ne peut pas dépasser 500 caractères',
            
            'commission_percentage.numeric' => 'Le pourcentage de commission doit être un nombre',
            'commission_percentage.min' => 'Le pourcentage de commission doit être au minimum 0%',
            'commission_percentage.max' => 'Le pourcentage de commission ne peut pas dépasser 100%',
            
            'transaction_fee_type.in' => 'Le type de frais doit être: fixed ou percentage',
            
            'transaction_fee_amount.numeric' => 'Le montant des frais doit être un nombre',
            'transaction_fee_amount.min' => 'Le montant des frais doit être au minimum 0',
            
            'late_payment_enabled.boolean' => 'Le paiement en retard doit être vrai ou faux',
            
            'late_payment_fee_percentage.numeric' => 'Le pourcentage de frais de retard doit être un nombre',
            'late_payment_fee_percentage.min' => 'Le pourcentage de frais de retard doit être au minimum 0%',
            'late_payment_fee_percentage.max' => 'Le pourcentage de frais de retard ne peut pas dépasser 50%',
            
            'late_payment_days.integer' => 'Les jours de paiement en retard doivent être un nombre entier',
            'late_payment_days.min' => 'Les jours de paiement en retard doivent être au minimum 1',
            'late_payment_days.max' => 'Les jours de paiement en retard ne peuvent pas dépasser 90 jours',
        ];
    }
}
