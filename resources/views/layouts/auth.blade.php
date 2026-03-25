<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Cuentas Claras' }} - Gestor de Gastos Compartidos</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --color-primary: #7B0D1E;
            --color-secondary: #9F2042;
            --color-light: #F8E5EE;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
        }
    </style>
</head>

<body class="bg-gradient-to-br from-gray-50 to-gray-100 min-h-screen flex flex-col">
    <!-- Header -->
    <header class="bg-white shadow-sm border-b border-gray-200">
        <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <a href="{{ route('expenses.index') }}" class="flex items-center gap-3">
                    <div class="w-10 h-10 flex items-center justify-center overflow-hidden rounded-lg">
                        <img src="{{ asset('storage/logo/logo.png') }}" alt="Logo Cuentas Claras"
                            class="w-full h-full object-contain">
                    </div>
                    <span class="text-lg font-bold text-gray-900 hover:text-pink-700 transition-colors">
                        Cuentas Claras
                    </span>
                </a>
            </div>

            <div class="text-sm text-gray-600">
                @if (Request::routeIs('register'))
                    ¿Ya tienes cuenta? <a href="{{ route('login') }}"
                        class="text-pink-700 hover:text-pink-800 font-medium">Inicia sesión</a>
                @else
                    ¿No tienes cuenta? <a href="{{ route('register') }}"
                        class="text-pink-700 hover:text-pink-800 font-medium">Regístrate</a>
                @endif
            </div>
        </nav>
    </header>

    <!-- Main Content -->
    <main class="flex-1 flex items-center justify-center px-4 py-8">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-200 py-6 text-center text-sm text-gray-600">
        <p>&copy; 2026 Cuentas Claras. Todos los derechos reservados.</p>
    </footer>

    @if ($errors->any())
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Auto-focus first error field
                const firstError = document.querySelector('[aria-invalid="true"]');
                if (firstError) {
                    firstError.focus();
                }
            });
        </script>
    @endif
</body>

</html>
