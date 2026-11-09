<?php

namespace App\Billing\Http\Requests;

use App\Billing\Euros;
use App\Billing\RegimeTva;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class SaveDevisRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'client_id' => ['required', 'exists:billing_clients,id'],
            'chantier_adresse' => ['nullable', 'string', 'max:255'],
            'chantier_code_postal' => ['required', 'regex:/^\d{5}$/'],
            'chantier_ville' => ['nullable', 'string', 'max:255'],
            'date' => ['nullable', 'date'],
            'valide_jusqu_au' => ['nullable', 'date', 'after_or_equal:date'],
            'regime_tva' => ['nullable', Rule::enum(RegimeTva::class)],
            'acompte_pourcentage' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'notes_internes' => ['nullable', 'string', 'max:5000'],
            'lignes' => ['required', 'array', 'min:1', 'max:100'],
            'lignes.*.designation' => ['required', 'string', 'max:255'],
            'lignes.*.description' => ['nullable', 'string', 'max:2000'],
            'lignes.*.quantite' => ['required', 'regex:/^\d+([.,]\d{1,2})?$/'],
            'lignes.*.unite' => ['required', 'string', 'max:20'],
            'lignes.*.prix_unitaire' => ['required', 'string', 'max:20'],
        ];
    }

    public function messages(): array
    {
        return [
            'chantier_code_postal.regex' => 'Le chantier doit être situé en France.',
            'lignes.required' => 'Ajoutez au moins une ligne au devis.',
            'lignes.min' => 'Ajoutez au moins une ligne au devis.',
            'lignes.*.quantite.regex' => 'La quantité doit être un nombre (2 décimales au plus).',
        ];
    }

    public function attributes(): array
    {
        return [
            'client_id' => 'client', 'chantier_adresse' => 'adresse du chantier', 'chantier_code_postal' => 'code postal du chantier',
            'chantier_ville' => 'ville du chantier', 'date' => 'date', 'valide_jusqu_au' => 'date de validité',
            'regime_tva' => 'TVA', 'acompte_pourcentage' => "pourcentage d'acompte", 'notes_internes' => 'notes internes',
            'lignes.*.designation' => 'désignation', 'lignes.*.description' => 'description', 'lignes.*.quantite' => 'quantité',
            'lignes.*.unite' => 'unité', 'lignes.*.prix_unitaire' => 'prix unitaire',
        ];
    }

    public function after(): array
    {
        return [function (Validator $validator) {
            foreach ((array) $this->input('lignes', []) as $i => $ligne) {
                if (filled($ligne['prix_unitaire'] ?? null) && Euros::enCentimes((string) $ligne['prix_unitaire']) === null) {
                    $validator->errors()->add("lignes.$i.prix_unitaire", 'Le prix unitaire doit être un montant en euros, par exemple 13,00.');
                }
            }
        }];
    }

    /**
     * Données normalisées pour EnregistrerDevis (montants en centimes, quantités au point décimal).
     *
     * @return array<string, mixed>
     */
    public function donnees(): array
    {
        $acompte = $this->input('acompte_pourcentage');

        return [
            ...$this->safe()->except(['lignes', 'acompte_pourcentage']),
            'acompte_pourcentage' => filled($acompte) ? (int) round(((float) str_replace(',', '.', (string) $acompte)) * 100) : null,
            'lignes' => array_map(fn (array $l) => [
                'designation' => $l['designation'],
                'description' => $l['description'] ?? null,
                'quantite' => str_replace(',', '.', (string) $l['quantite']),
                'unite' => $l['unite'],
                'prix_unitaire_centimes' => Euros::enCentimes((string) $l['prix_unitaire']),
            ], array_values((array) $this->input('lignes'))),
        ];
    }
}
