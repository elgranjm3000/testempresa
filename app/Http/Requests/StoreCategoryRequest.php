<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreCategoryRequest extends FormRequest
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
            'name' => ['required', 'string', 'min:2', 'max:255', 'unique:categories,name'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'El nombre de la categoría es obligatorio.',
            'name.string' => 'El nombre de la categoría debe ser un texto válido.',
            'name.min' => 'El nombre de la categoría debe tener al menos :min caracteres.',
            'name.max' => 'El nombre de la categoría no puede superar los :max caracteres.',
            'name.unique' => 'Ya existe una categoría con ese nombre.',
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nombre de la categoría',
        ];
    }
}