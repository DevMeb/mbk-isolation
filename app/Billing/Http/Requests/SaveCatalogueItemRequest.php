<?php

namespace App\Billing\Http\Requests;

use App\Billing\Euros;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class SaveCatalogueItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'designation' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'unite' => ['required', 'string', 'max:20'],
            'prix_unitaire' => ['nullable', 'string', 'max:20'],
            'ordre' => ['nullable', 'integer', 'min:0'],
            'actif' => ['boolean'],
        ];
    }

    public function attributes(): array
    {
        return ['designation' => 'désignation', 'description' => 'description', 'unite' => 'unité', 'prix_unitaire' => 'prix unitaire', 'ordre' => 'ordre'];
    }

    public function after(): array
    {
        return [function (Validator $validator) {
            if ($this->filled('prix_unitaire') && Euros::enCentimes($this->input('prix_unitaire')) === null) {
                $validator->errors()->add('prix_unitaire', 'Le prix unitaire doit être un montant en euros, par exemple 13,00.');
            }
        }];
    }

    /** @return array<string, mixed> */
    public function donnees(): array
    {
        return [
            'designation' => $this->input('designation'),
            'description' => $this->input('description'),
            'unite' => $this->input('unite'),
            'prix_unitaire_centimes' => Euros::enCentimes($this->input('prix_unitaire')),
            'ordre' => (int) $this->input('ordre', 0),
            'actif' => $this->boolean('actif', true),
        ];
    }
}
