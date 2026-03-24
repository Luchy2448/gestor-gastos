@extends('layouts.app')

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <!-- Header -->
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-900 mb-1">Registrar Nuevo Gasto</h1>
                <p class="text-gray-600">Ingresa los detalles del gasto que deseas registrar</p>
            </div>

            <!-- Form with Alpine.js Validation -->
            <form method="POST" action="{{ route('expenses.store') }}" 
                  x-data="expenseForm()" 
                  @submit="handleSubmit" 
                  novalidate>
                @csrf

                <div class="space-y-6">
                    <!-- Amount Field -->
                    <div>
                        <label for="amount" class="block text-sm font-medium text-gray-700 mb-1">
                            Monto <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="number" 
                            id="amount" 
                            name="amount" 
                            step="0.01"
                            min="0.01"
                            max="9999.99"
                            x-model.number="form.amount"
                            @blur="validateAmount()"
                            @input="validateAmount()"
                            class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500 focus:border-transparent transition"
                            :class="{
                                'border-red-300': errors.amount,
                                'border-gray-300': !errors.amount,
                            }"
                            placeholder="0.00"
                        />
                        <div class="mt-1 text-sm text-red-600" x-show="errors.amount && touched.amount" x-transition>
                            <span x-text="errors.amount"></span>
                        </div>
                    </div>

                    <!-- Description Field -->
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-1">
                            Descripción <span class="text-red-500">*</span>
                        </label>
                        <textarea 
                            id="description" 
                            name="description" 
                            rows="3"
                            x-model="form.description"
                            @blur="validateDescription()"
                            @input="validateDescription()"
                            class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500 focus:border-transparent transition resize-none"
                            :class="{
                                'border-red-300': errors.description,
                                'border-gray-300': !errors.description,
                            }"
                            placeholder="Ej: Almuerzo en restaurante"
                        ></textarea>
                        <div class="mt-1 flex justify-between">
                            <div class="text-sm text-red-600" x-show="errors.description && touched.description" x-transition>
                                <span x-text="errors.description"></span>
                            </div>
                            <span class="text-xs text-gray-500" x-text="`${form.description.length}/255`"></span>
                        </div>
                    </div>

                    <!-- Category/Subcategory Field -->
                    <div>
                        <label for="subcategory_id" class="block text-sm font-medium text-gray-700 mb-1">
                            Categoría <span class="text-red-500">*</span>
                        </label>
                        <select 
                            id="subcategory_id" 
                            name="subcategory_id"
                            x-model="form.subcategory_id"
                            @change="validateSubcategory()"
                            @blur="validateSubcategory()"
                            class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500 focus:border-transparent transition"
                            :class="{
                                'border-red-300': errors.subcategory_id,
                                'border-gray-300': !errors.subcategory_id,
                            }"
                        >
                            <option value="">Selecciona una categoría</option>
                            @foreach ($categories as $category)
                                <optgroup label="{{ $category->name }}">
                                    @foreach ($category->subcategories as $subcategory)
                                        <option value="{{ $subcategory->id }}">
                                            {{ $subcategory->name }}
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                        <div class="mt-1 text-sm text-red-600" x-show="errors.subcategory_id && touched.subcategory_id" x-transition>
                            <span x-text="errors.subcategory_id"></span>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="mt-8 flex gap-3 justify-end">
                    <a href="{{ route('expenses.index') }}" class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 font-medium hover:bg-gray-50 transition">
                        Cancelar
                    </a>
                    <button 
                        type="submit"
                        :disabled="!isFormValid || isSubmitting"
                        class="px-6 py-2 bg-pink-700 text-white font-medium rounded-lg hover:bg-pink-800 transition disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2"
                    >
                        <span x-show="!isSubmitting">Guardar Gasto</span>
                        <span x-show="isSubmitting" class="flex items-center gap-2">
                            <svg class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 12a8 8 0 018-8v8m0 0a8 8 0 100 16 8 8 0 000-16z"></path>
                            </svg>
                            Guardando...
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Alpine.js Component Script -->
    <script>
        function expenseForm() {
            return {
                form: {
                    amount: '',
                    description: '',
                    subcategory_id: '',
                },
                touched: {
                    amount: false,
                    description: false,
                    subcategory_id: false,
                },
                errors: {
                    amount: '',
                    description: '',
                    subcategory_id: '',
                },
                isSubmitting: false,

                get isFormValid() {
                    return (
                        this.form.amount &&
                        this.form.description.trim() &&
                        this.form.subcategory_id &&
                        !this.errors.amount &&
                        !this.errors.description &&
                        !this.errors.subcategory_id
                    );
                },

                validateAmount() {
                    this.touched.amount = true;
                    const amount = parseFloat(this.form.amount);
                    this.errors.amount = '';

                    if (!this.form.amount) {
                        this.errors.amount = 'El monto es requerido';
                    } else if (isNaN(amount)) {
                        this.errors.amount = 'El monto debe ser un número válido';
                    } else if (amount < 0.01) {
                        this.errors.amount = 'El monto debe ser mayor a 0';
                    } else if (amount > 9999.99) {
                        this.errors.amount = 'El monto excede el límite permitido';
                    }
                },

                validateDescription() {
                    this.touched.description = true;
                    const description = this.form.description.trim();
                    this.errors.description = '';

                    if (!description) {
                        this.errors.description = 'La descripción es requerida';
                    } else if (this.form.description.length > 255) {
                        this.errors.description = 'La descripción no puede exceder 255 caracteres';
                    }
                },

                validateSubcategory() {
                    this.touched.subcategory_id = true;
                    this.errors.subcategory_id = '';

                    if (!this.form.subcategory_id) {
                        this.errors.subcategory_id = 'Debes seleccionar una categoría';
                    }
                },

                async submitForm() {
                    // Validate all fields
                    this.validateAmount();
                    this.validateDescription();
                    this.validateSubcategory();

                    // If form is not valid, don't submit
                    if (!this.isFormValid) {
                        return;
                    }

                    // Set submitting state
                    this.isSubmitting = true;

                    // Submit the form
                    document.querySelector('form').submit();
                },

                handleSubmit(event) {
                    // Validate all fields
                    this.validateAmount();
                    this.validateDescription();
                    this.validateSubcategory();

                    // If form is not valid, prevent submission
                    if (!this.isFormValid) {
                        event.preventDefault();
                        return;
                    }

                    // Set submitting state and allow form to submit
                    this.isSubmitting = true;
                    // Don't prevent the submit - let it happen naturally
                },
            };
        }
    </script>
@endsection
