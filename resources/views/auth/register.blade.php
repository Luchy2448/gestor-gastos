@extends('layouts.auth')

@section('content')
    <div class="w-full max-w-md">
        <!-- Card Container -->
        <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
            <!-- Header Section -->
            <div class="bg-gradient-to-r from-pink-700 via-pink-800 to-pink-900 px-6 py-8 text-white">
                <h2 class="text-2xl font-bold mb-2">Crear Cuenta</h2>
                <p class="text-pink-100 text-sm">Únete a Cuentas Claras y gestiona tus gastos fácilmente</p>
            </div>

            <!-- Form Section -->
            <div class="px-6 py-8">
                <!-- Display Success Message if Exists -->
                @if (session('success'))
                    <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg">
                        <p class="text-green-800 text-sm font-medium">{{ session('success') }}</p>
                    </div>
                @endif

                <form method="POST" action="{{ route('register.store') }}" id="registerForm" x-data="registerForm()">
                    @csrf

                    <!-- Email Field -->
                    <div class="mb-4">
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                            Correo Electrónico <span class="text-red-500">*</span>
                        </label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="usuario@ejemplo.com"
                            required
                            x-model="email"
                            @input="validateEmail"
                            class="w-full px-4 py-2 border rounded-lg text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-offset-0 transition-colors {{ $errors->has('email') ? 'border-red-500 focus:ring-red-500' : 'border-gray-300 focus:ring-pink-500' }}"
                        />
                        @error('email')
                            <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password Field -->
                    <div class="mb-4">
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                            Contraseña <span class="text-red-500">*</span>
                        </label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            value="{{ old('password') }}"
                            placeholder="Crea una contraseña segura"
                            required
                            x-model="password"
                            @input="validatePassword"
                            class="w-full px-4 py-2 border rounded-lg text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-offset-0 transition-colors {{ $errors->has('password') ? 'border-red-500 focus:ring-red-500' : 'border-gray-300 focus:ring-pink-500' }}"
                        />
                        @error('password')
                            <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password Requirements -->
                    <div class="mt-3 p-3 bg-gray-50 rounded-lg border border-gray-200 mb-4">
                        <p class="text-sm font-medium text-gray-700 mb-2">Requisitos de contraseña:</p>
                        
                        <ul class="space-y-2 text-sm">
                            <li class="flex items-center gap-2" :class="isMinLength ? 'text-green-600' : 'text-gray-500'">
                                <svg class="w-4 h-4" :class="isMinLength ? 'fill-green-600' : 'fill-gray-300'" viewBox="0 0 20 20">
                                    <path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/>
                                </svg>
                                Mínimo 8 caracteres
                            </li>
                            
                            <li class="flex items-center gap-2" :class="hasUppercase ? 'text-green-600' : 'text-gray-500'">
                                <svg class="w-4 h-4" :class="hasUppercase ? 'fill-green-600' : 'fill-gray-300'" viewBox="0 0 20 20">
                                    <path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/>
                                </svg>
                                Al menos una mayúscula
                            </li>
                            
                            <li class="flex items-center gap-2" :class="hasNumber ? 'text-green-600' : 'text-gray-500'">
                                <svg class="w-4 h-4" :class="hasNumber ? 'fill-green-600' : 'fill-gray-300'" viewBox="0 0 20 20">
                                    <path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/>
                                </svg>
                                Al menos un número
                            </li>
                        </ul>
                    </div>

                    <!-- Confirm Password Field -->
                    <div class="mb-4">
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                            Confirmar Contraseña <span class="text-red-500">*</span>
                        </label>
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            value="{{ old('password_confirmation') }}"
                            placeholder="Repite tu contraseña"
                            required
                            x-model="passwordConfirmation"
                            @input="validateConfirmation"
                            class="w-full px-4 py-2 border rounded-lg text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-offset-0 transition-colors {{ $errors->has('password_confirmation') ? 'border-red-500 focus:ring-red-500' : 'border-gray-300 focus:ring-pink-500' }}"
                        />
                        @error('password_confirmation')
                            <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Mismatch Error -->
                    @if (old('password') && old('password_confirmation') && old('password') !== old('password_confirmation'))
                        <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                            <p class="text-red-800 text-sm">Las contraseñas no coinciden</p>
                        </div>
                    @endif

                    <!-- Submit Button -->
                    <button
                        type="submit"
                        x-bind:disabled="!isFormValid"
                        class="w-full mt-6 px-6 py-3 bg-pink-700 text-white font-medium rounded-lg hover:bg-pink-800 focus:outline-none focus:ring-2 focus:ring-pink-500 focus:ring-offset-2 transition-all duration-200 disabled:bg-gray-400 disabled:cursor-not-allowed"
                    >
                        Registrar
                    </button>

                    <!-- Terms and Conditions -->
                    <p class="mt-6 text-center text-xs text-gray-600">
                        Al registrarte, aceptas nuestros
                        <a href="#" class="text-pink-700 hover:underline">Términos de Servicio</a> y
                        <a href="#" class="text-pink-700 hover:underline">Política de Privacidad</a>
                    </p>
                </form>

                <!-- Divider -->
                <div class="mt-6 relative">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-gray-300"></div>
                    </div>
                    <div class="relative flex justify-center text-sm">
                        <span class="px-2 bg-white text-gray-500">O</span>
                    </div>
                </div>

                <!-- Social Login (Placeholder) -->
                <div class="mt-6 flex gap-3">
                    <button type="button" class="flex-1 py-2 px-4 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors flex items-center justify-center gap-2" disabled title="Disponible próximamente">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                            <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                            <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                            <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                        </svg>
                        <span class="text-gray-700 text-sm font-medium">Google</span>
                    </button>
                </div>
            </div>

            <!-- Footer -->
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 text-center text-sm text-gray-600">
                ¿Ya tienes cuenta? 
                <a href="{{ route('login') }}" class="text-pink-700 hover:text-pink-800 font-medium">
                    Inicia sesión aquí
                </a>
            </div>
        </div>

        <!-- Security Info -->
        <div class="mt-6 p-4 bg-blue-50 rounded-lg border border-blue-200">
            <div class="flex gap-3">
                <svg class="w-5 h-5 text-blue-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 5v8a2 2 0 01-2 2h-5l-5 4v-4H4a2 2 0 01-2-2V5a2 2 0 012-2h12a2 2 0 012 2zm-11-1a1 1 0 11-2 0 1 1 0 012 0zm3 1a1 1 0 100-2 1 1 0 000 2zm3 0a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/>
                </svg>
                <p class="text-sm text-blue-800">
                    Tu contraseña será encriptada y almacenada de forma segura. Nunca compartimos tus datos.
                </p>
            </div>
        </div>
    </div>

    <!-- Alpine.js Script for Form Validation -->
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('registerForm', () => ({
                email: '',
                password: '',
                passwordConfirmation: '',
                
                get isEmailValid() {
                    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    return this.email.trim().length > 0 && emailRegex.test(this.email) && this.email.length <= 254;
                },
                
                get isMinLength() {
                    return this.password.length >= 8;
                },
                
                get hasUppercase() {
                    return /[A-Z]/.test(this.password);
                },
                
                get hasNumber() {
                    return /[0-9]/.test(this.password);
                },
                
                get isPasswordValid() {
                    return this.isMinLength && this.hasUppercase && this.hasNumber;
                },
                
                get isPasswordsMatch() {
                    return this.password === this.passwordConfirmation && 
                           this.passwordConfirmation.length > 0;
                },
                
                get isFormValid() {
                    return this.isEmailValid && this.isPasswordValid && this.isPasswordsMatch;
                },
                
                validateEmail(event) {
                    this.email = event.target.value;
                },
                
                validatePassword(event) {
                    this.password = event.target.value;
                },
                
                validateConfirmation(event) {
                    this.passwordConfirmation = event.target.value;
                }
            }));
        });
    </script>
@endsection
