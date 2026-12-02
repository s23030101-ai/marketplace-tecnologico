<?php

namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;

class UpdateCategoriaRequest extends FormRequest
{
    public function authorize(): true
    {
        return true;
    }

    public function rules(): array
    {
        $categoriaId = $this->route('categoria')->id ?? $this->route('categoria');

        return [
            'name' => ['required', 'string', 'max:255', 'unique:categorias,name,' . $categoriaId],
            'description' => ['nullable', 'string'],
        ];
    }
}