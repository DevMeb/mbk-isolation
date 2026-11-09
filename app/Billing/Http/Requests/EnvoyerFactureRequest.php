<?php

namespace App\Billing\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EnvoyerFactureRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return ['destinataire' => ['required', 'email', 'max:255']];
    }

    public function attributes(): array
    {
        return ['destinataire' => 'adresse e-mail du destinataire'];
    }
}
