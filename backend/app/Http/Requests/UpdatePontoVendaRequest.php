<?php

namespace App\Http\Requests;

use App\Models\PontoVenda;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePontoVendaRequest extends FormRequest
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
            'nome' => ['sometimes', 'required', 'string', 'max:255'],
            'categoria' => ['sometimes', 'required', 'string', Rule::in(PontoVenda::CATEGORIAS)],
            'bairro' => ['sometimes', 'required', 'string', 'max:255'],
            'contacto' => ['sometimes', 'nullable', 'string', 'max:30'],
            'latitude' => ['sometimes', 'required', 'numeric', 'between:-26.10,-25.75'],
            'longitude' => ['sometimes', 'required', 'numeric', 'between:32.35,32.75'],
            'origem' => ['sometimes', 'nullable', 'string', Rule::in(PontoVenda::ORIGENS)],
        ];
    }
}
