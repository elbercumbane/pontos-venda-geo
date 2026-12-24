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
}
