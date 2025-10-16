<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBloqueRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'project_id' => ['required', 'integer', 'exists:projects,id'],
            'code' => ['required', 'string', 'max:255'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'El nombre del bloque es obligatorio.',
            'name.string' => 'El nombre del bloque debe ser texto.',
            'name.max' => 'El nombre del bloque no puede exceder 255 caracteres.',
            'project_id.required' => 'El proyecto es obligatorio.',
            'project_id.integer' => 'El proyecto debe ser un número válido.',
            'project_id.exists' => 'El proyecto seleccionado no existe.',
            'code.required' => 'El código del bloque es obligatorio.',
            'code.string' => 'El código del bloque debe ser texto.',
            'code.max' => 'El código del bloque no puede exceder 255 caracteres.',
        ];
    }
}
