<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Override;

class StoreGameRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:100'],
            'genre' => ['required', 'string', 'max:50'],
            'description' => ['required', 'string', 'min:20'],
            'release_date' => ['required', 'date'],
            'rating' => ['required', 'integer', 'between:1,5'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Preencher o nome é obrigatório',
            'name.max' => 'O campo nome pode ter no máximo 100 caracteres',
            'genre.required' => 'Preencher o gênero é obrigatório',
            'genre.max' => 'o campo gênero pode ter no máximo 50 caracteres',
            'description.required' => 'Preencher a descrição é obrigatório',
            'description.min' => 'A descrição deve ter no mínimo 20 caracteres',
            'release_date.required' => 'A data de lançamento é obrigatória',
            'rating.required' => 'Informe a nota para este jogo',
            'rating.between' => 'A nota deve ser entre 1 e 5',
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nome',
            'genre' => 'gênero',
            'description' => 'descrição',
            'release_date' => 'data de lançamento',
            'rating' => 'nota',
        ];
    }
}
