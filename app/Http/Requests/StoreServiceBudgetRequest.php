<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreServiceBudgetRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        if (is_string($this->input('code'))) {
            $this->merge(['code' => strtoupper($this->input('code'))]);
        }

        if (is_string($this->input('amount'))) {
            $this->merge(['amount' => str_replace(',', '.', $this->input('amount'))]);
        }
    }

    public function rules(): array
    {
        return [
            'code' => ['bail', 'required', 'string', 'max:20', 'regex:/\A[A-Z0-9][A-Z0-9_-]*\z/', 'unique:services,code'],
            'name' => ['bail', 'required', 'string', 'max:255', 'unique:services,name'],
            'amount' => ['bail', 'required', 'string', 'regex:/\A[0-9]{1,10}(?:\.[0-9]{1,2})?\z/', 'numeric', 'gt:0'],
            'starts_on' => ['bail', 'required', 'date_format:Y-m-d'],
            'ends_on' => ['bail', 'required', 'date_format:Y-m-d', 'after_or_equal:starts_on'],
        ];
    }

    public function messages(): array
    {
        return [
            'code.required' => 'Saisis un code de service.',
            'code.max' => 'Le code est limité à 20 caractères.',
            'code.regex' => 'Utilise des lettres, des chiffres, des tirets ou des tirets bas. Commence par une lettre ou un chiffre.',
            'code.unique' => 'Ce code est déjà utilisé.',
            'name.required' => 'Saisis le nom du service.',
            'name.max' => 'Le nom est limité à 255 caractères.',
            'name.unique' => 'Ce nom est déjà utilisé.',
            'amount.*' => 'Saisis un montant positif avec au plus deux décimales.',
            'starts_on.required' => 'Indique la date de début.',
            'starts_on.date_format' => 'La date de début est invalide.',
            'ends_on.required' => 'Indique la date de fin.',
            'ends_on.date_format' => 'La date de fin est invalide.',
            'ends_on.after_or_equal' => 'La date de fin doit être égale ou postérieure à la date de début.',
        ];
    }
}
