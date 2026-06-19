<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SitioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'titulo'      => 'required|string|min:3|max:120',
            'url'         => 'required|url|max:255',
            'categoria'   => 'required|in:Educación,Herramientas,Noticias,Entretenimiento,Redes sociales,Otros',
            'descripcion' => 'nullable|string|max:500',
            'destacado'   => 'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'titulo.required'    => 'El título es obligatorio.',
            'titulo.min'         => 'El título debe tener al menos 3 caracteres.',
            'url.required'       => 'La URL es obligatoria.',
            'url.url'            => 'Debe ingresar una URL válida (ej: https://ejemplo.com).',
            'categoria.required' => 'Debes seleccionar una categoría.',
            'categoria.in'       => 'La categoría seleccionada no es válida.',
            'descripcion.max'    => 'La descripción no puede superar los 500 caracteres.',
        ];
    }
}