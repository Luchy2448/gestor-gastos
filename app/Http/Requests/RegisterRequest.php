<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Public registration - no authorization required
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     * 
     * Password requirements: minimum 8 characters, at least one uppercase letter and one number
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'email' => [
                'required',
                'string',
                'email',
                'max:254',
                'unique:users,email'
            ],
            'password' => [
                'required',
                'string',
                'min:8',
                'regex:/[A-Z]/',  // At least one uppercase letter
                'regex:/[0-9]/',  // At least one number
                'confirmed'
            ],
            'password_confirmation' => 'required|string',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'email.required' => 'El email es requerido',
            'email.email' => 'Por favor ingresa un email válido',
            'email.unique' => 'Este email ya está registrado. ¿Deseas iniciar sesión?',
            'email.max' => 'El email no puede exceder 254 caracteres',
            
            'password.required' => 'La contraseña es requerida',
            'password.min' => 'La contraseña debe tener mínimo 8 caracteres, incluir mayúscula y número',
            'password.regex' => 'La contraseña debe tener mínimo 8 caracteres, incluir mayúscula y número',
            'password.confirmed' => 'Las contraseñas no coinciden',
            
            'password_confirmation.required' => 'Debes confirmar tu contraseña',
        ];
    }
}
