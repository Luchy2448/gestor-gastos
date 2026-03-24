<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreExpenseRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // User must be authenticated
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     * 
     * Amount: required, numeric, positive, 0.01 to 9999.99
     * Description: required, string, max 255 chars
     * Subcategory: required, exists in subcategories table
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'amount' => [
                'required',
                'numeric',
                'min:0.01',
                'max:9999.99',
            ],
            'description' => [
                'required',
                'string',
                'max:255',
                'regex:/\S/',  // Must not be only whitespace
            ],
            'subcategory_id' => [
                'required',
                'exists:subcategories,id',
            ],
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
            'amount.required' => 'El monto es requerido',
            'amount.numeric' => 'El monto debe ser un número válido',
            'amount.min' => 'El monto debe ser mayor a 0',
            'amount.max' => 'El monto excede el límite permitido',
            
            'description.required' => 'La descripción es requerida',
            'description.string' => 'La descripción debe ser texto',
            'description.max' => 'La descripción no puede exceder 255 caracteres',
            'description.regex' => 'La descripción no puede estar vacía',
            
            'subcategory_id.required' => 'Debes seleccionar una categoría',
            'subcategory_id.exists' => 'La categoría seleccionada no existe',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Trim whitespace from description
        $this->merge([
            'description' => trim($this->description ?? ''),
        ]);
    }
}
