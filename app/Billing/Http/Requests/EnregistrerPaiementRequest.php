<?php

namespace App\Billing\Http\Requests;

use App\Billing\Euros;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class EnregistrerPaiementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'montant' => ['required', 'string', 'max:20'],
            'date' => ['required', 'date', 'before_or_equal:today'],
        ];
    }

    public function attributes(): array
    {
        return ['montant' => 'montant encaissé', 'date' => "date d'encaissement"];
    }

    public function after(): array
    {
        return [function (Validator $validator) {
            if (filled($this->input('montant')) && Euros::enCentimes((string) $this->input('montant')) === null) {
                $validator->errors()->add('montant', 'Le montant doit être en euros, par exemple 2 829,60.');
            }
        }];
    }

    public function montantCentimes(): int
    {
        return (int) Euros::enCentimes((string) $this->validated('montant'));
    }
}
