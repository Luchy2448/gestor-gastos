@props([
    'password' => '',
])

<div class="mt-3 p-3 bg-gray-50 rounded-lg border border-gray-200" x-data="passwordValidator(@js($password))">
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
    
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('passwordValidator', (initialPassword) => ({
                password: initialPassword,
                
                get isMinLength() {
                    return this.password.length >= 8;
                },
                
                get hasUppercase() {
                    return /[A-Z]/.test(this.password);
                },
                
                get hasNumber() {
                    return /[0-9]/.test(this.password);
                },
                
                get isValid() {
                    return this.isMinLength && this.hasUppercase && this.hasNumber;
                }
            }));
        });
    </script>
</div>
