<?php

namespace App\Billing\Http\Requests;

use App\Billing\Euros;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class EmettreAvoirRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'montant' => ['required', 'string', 'max:20'],
            'motif' => ['required', 'string', 'max:1000'],
        ];
    }

    public function attributes(): array
    {
        return ['montant' => "montant HT de l'avoir", 'motif' => 'motif'];
    }

    public function after(): array
    {
        return [function (Validator $validator) {
            if (filled($this->input('montant')) && Euros::enCentimes((string) $this->input('montant')) === null) {
                $validator->errors()->add('montant', 'Le montant doit être en euros, par exemple 400,00.');
            }
        }];
    }

    public function montantCentimes(): int
    {
        return (int) Euros::enCentimes((string) $this->validated('montant'));
    }
}
