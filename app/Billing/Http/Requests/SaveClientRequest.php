<?php

namespace App\Billing\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaveClientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nom' => ['required', 'string', 'max:255'],
            'adresse' => ['nullable', 'string', 'max:255'],
            'code_postal' => ['required', 'regex:/^\d{5}$/'],
            'ville' => ['nullable', 'string', 'max:255'],
            'siren' => ['nullable', 'regex:/^\d{9}$/'],
            'tva_intracom' => ['nullable', 'regex:/^[A-Z]{2}[0-9A-Z]{2,13}$/'],
            'email' => ['nullable', 'email', 'max:255'],
            'telephone' => ['nullable', 'string', 'max:30'],
            'sous_traitance' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'code_postal.regex' => 'Le code postal doit comporter 5 chiffres (France).',
            'siren.regex' => 'Le SIREN doit comporter 9 chiffres.',
            'tva_intracom.regex' => 'Le n° de TVA intracommunautaire commence par deux lettres de pays, par exemple FR12123456789.',
        ];
    }

    public function attributes(): array
    {
        return [
            'nom' => 'nom', 'adresse' => 'adresse', 'code_postal' => 'code postal', 'ville' => 'ville',
            'siren' => 'SIREN', 'tva_intracom' => 'n° de TVA intracommunautaire', 'email' => 'adresse e-mail', 'telephone' => 'téléphone', 'sous_traitance' => 'sous-traitance',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'siren' => $this->filled('siren') ? preg_replace('/\s+/', '', (string) $this->input('siren')) : null,
            'tva_intracom' => $this->filled('tva_intracom') ? strtoupper(preg_replace('/[\s.]+/', '', (string) $this->input('tva_intracom'))) : null,
            'sous_traitance' => $this->boolean('sous_traitance'),
        ]);
    }
}
