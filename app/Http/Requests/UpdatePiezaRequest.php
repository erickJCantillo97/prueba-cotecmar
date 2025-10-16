<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePiezaRequest extends FormRequest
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
            'bloque_id' => ['required', 'integer', 'exists:bloques,id'],
            'user_id' => ['nullable', 'integer', 'exists:users,id'],
            'peso_teorico' => ['required', 'numeric', 'min:0'],
            'peso_real' => ['nullable', 'numeric', 'min:0'],
            'estado' => ['required', 'string', 'in:pendiente,en_proceso,completado'],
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
            'name.required' => 'El nombre de la pieza es obligatorio.',
            'name.string' => 'El nombre de la pieza debe ser texto.',
            'name.max' => 'El nombre de la pieza no puede exceder 255 caracteres.',
            'bloque_id.required' => 'El bloque es obligatorio.',
            'bloque_id.integer' => 'El bloque debe ser un número válido.',
            'bloque_id.exists' => 'El bloque seleccionado no existe.',
            'user_id.integer' => 'El usuario debe ser un número válido.',
            'user_id.exists' => 'El usuario seleccionado no existe.',
            'peso_teorico.required' => 'El peso teórico es obligatorio.',
            'peso_teorico.numeric' => 'El peso teórico debe ser un número.',
            'peso_teorico.min' => 'El peso teórico debe ser mayor o igual a 0.',
            'peso_real.numeric' => 'El peso real debe ser un número.',
            'peso_real.min' => 'El peso real debe ser mayor o igual a 0.',
            'estado.required' => 'El estado es obligatorio.',
            'estado.string' => 'El estado debe ser texto.',
            'estado.in' => 'El estado debe ser: pendiente, en_proceso o completado.',
        ];
    }
}
