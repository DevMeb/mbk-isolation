<?php

namespace App\Quotes\Http\Requests;

use App\Quotes\ClientType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreQuoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'company' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'client_type' => ['required', Rule::enum(ClientType::class)],
            'service_id' => ['required', 'exists:services,id'],
            'location' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nom',
            'company' => 'entreprise',
            'email' => 'adresse email',
            'phone' => 'téléphone',
            'client_type' => 'type de client',
            'service_id' => 'service',
            'location' => 'localisation',
            'message' => 'message',
        ];
    }
}
