<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreBookRequest extends FormRequest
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
            'title' => ['required', 'string', 'max:255', 'min:3'],
            'author' => ['required', 'string', 'max:255', 'min:3'],
            'description' => ['nullable', 'string'],
            'published_year' => ['required', 'integer', 'min:1000', 'max:' . date('Y')],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'El título es obligatorio.',
            'title.string' => 'El título debe ser un texto válido.',
            'title.min' => 'El título debe tener al menos :min caracteres.',
            'title.max' => 'El título no puede superar los :max caracteres.',

            'author.required' => 'El autor es obligatorio.',
            'author.string' => 'El autor debe ser un texto válido.',
            'author.max' => 'El autor no puede superar los :max caracteres.',

            'description.string' => 'La descripción debe ser un texto válido.',

            'published_year.required' => 'El año de publicación es obligatorio.',
            'published_year.integer' => 'El año de publicación debe ser un número entero.',
            'published_year.min' => 'Ingresa un año de publicación válido (mínimo :min).',
            'published_year.max' => 'El año de publicación no puede ser mayor al año actual (:max).',

            'category_id.required' => 'La categoría es obligatoria.',
            'category_id.integer' => 'La categoría seleccionada no es válida.',
            'category_id.exists' => 'La categoría seleccionada no existe.',
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => 'título',
            'author' => 'autor',
            'description' => 'descripción',
            'published_year' => 'año de publicación',
            'category_id' => 'categoría',
        ];
    }
}
