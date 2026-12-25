<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ImportarPontosRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'pontos' => ['required', 'array', 'max:500'],
            'pontos.*' => ['array'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'pontos.required' => 'A lista de pontos é obrigatória.',
            'pontos.array' => 'A lista de pontos tem de ser um array.',
            'pontos.max' => 'Só é possível importar até 500 pontos de cada vez.',
        ];
    }
}
