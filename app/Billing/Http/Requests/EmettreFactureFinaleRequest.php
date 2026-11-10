<?php

namespace App\Billing\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EmettreFactureFinaleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'quantites' => ['nullable', 'array'],
            'quantites.*' => ['required', 'regex:/^\d+([.,]\d{1,2})?$/'],
            'retenue' => ['nullable', 'boolean'],
            'delai_jours' => ['nullable', 'integer', 'min:0', 'max:60'],
        ];
    }

    public function messages(): array
    {
        return [
            'quantites.*.regex' => 'La quantité posée doit être un nombre (2 décimales au plus).',
            'delai_jours.max' => 'Le délai de paiement ne peut pas dépasser 60 jours.',
        ];
    }

    public function attributes(): array
    {
        return ['quantites.*' => 'quantité posée', 'retenue' => 'retenue de garantie', 'delai_jours' => 'délai de paiement'];
    }

    public function delaiJours(): ?int
    {
        return filled($this->validated('delai_jours')) ? (int) $this->validated('delai_jours') : null;
    }

    /** @return array<int|string, string> quantités au point décimal, par id de ligne du devis */
    public function quantites(): array
    {
        return array_map(fn ($q) => str_replace(',', '.', (string) $q), (array) $this->validated('quantites', []));
    }
}
