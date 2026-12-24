<?php

namespace App\Http\Requests;

use App\Models\PontoVenda;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePontoVendaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nome' => ['required', 'string', 'max:255'],
            'categoria' => ['required', 'string', Rule::in(PontoVenda::CATEGORIAS)],
            'bairro' => ['required', 'string', 'max:255'],
            'contacto' => ['nullable', 'string', 'max:30'],
            'latitude' => ['required', 'numeric', 'between:-26.10,-25.75'],
            'longitude' => ['required', 'numeric', 'between:32.35,32.75'],
            'origem' => ['nullable', 'string', Rule::in(PontoVenda::ORIGENS)],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nome.required' => 'O nome é obrigatório.',
            'nome.max' => 'O nome não pode ter mais de 255 caracteres.',
            'categoria.required' => 'A categoria é obrigatória.',
            'categoria.in' => 'A categoria escolhida não é válida.',
            'bairro.required' => 'O bairro é obrigatório.',
            'bairro.max' => 'O bairro não pode ter mais de 255 caracteres.',
            'contacto.max' => 'O contacto não pode ter mais de 30 caracteres.',
            'latitude.required' => 'A latitude é obrigatória.',
            'latitude.numeric' => 'A latitude tem de ser um número.',
            'latitude.between' => 'O ponto tem de estar dentro dos limites de Maputo.',
            'longitude.required' => 'A longitude é obrigatória.',
            'longitude.numeric' => 'A longitude tem de ser um número.',
            'longitude.between' => 'O ponto tem de estar dentro dos limites de Maputo.',
            'origem.in' => 'A origem escolhida não é válida.',
        ];
    }
}
