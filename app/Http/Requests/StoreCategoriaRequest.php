<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCategoriaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', 'unique:categorias,name'],
            'description' => ['nullable', 'string'],
           'name' => ['required', 'string', 'max:255', 'unique:categorias,name'],
            'slug' => ['required', 'string', 'max:255', 'unique:categorias,slug'],
            'description' => ['nullable', 'string'],
        ];
    }
}