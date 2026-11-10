<?php

namespace App\Billing\Http\Requests;

use App\Billing\Euros;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class FactureAcompteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'montant' => ['nullable', 'string', 'max:20'],
            'delai_jours' => ['nullable', 'integer', 'min:0', 'max:60'],
        ];
    }

    public function messages(): array
    {
        return ['delai_jours.max' => 'Le délai de paiement ne peut pas dépasser 60 jours.'];
    }

    public function attributes(): array
    {
        return ['montant' => "montant HT de l'acompte", 'delai_jours' => 'délai de paiement'];
    }

    public function after(): array
    {
        return [function (Validator $validator) {
            if (filled($this->input('montant')) && Euros::enCentimes((string) $this->input('montant')) === null) {
                $validator->errors()->add('montant', 'Le montant doit être en euros, par exemple 2 358,00.');
            }
        }];
    }

    /** Montant saisi en centimes, null = pourcentage d'acompte du devis. */
    public function montantCentimes(): ?int
    {
        return Euros::enCentimes($this->validated('montant'));
    }

    public function delaiJours(): ?int
    {
        return filled($this->validated('delai_jours')) ? (int) $this->validated('delai_jours') : null;
    }
}
