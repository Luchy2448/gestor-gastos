@extends('layouts.app')

@section('content')
    <div class="max-w-2xl mx-auto">
        <!-- Back Link -->
        <a href="{{ route('expenses.index') }}" class="inline-flex items-center gap-2 text-pink-700 hover:text-pink-900 transition font-medium mb-6">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Volver a Mis Gastos
        </a>

        <!-- Expense Card -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <!-- Header -->
            <div class="bg-gradient-to-r from-pink-700 to-pink-900 px-6 py-6 text-white">
                <div class="flex items-start justify-between">
                    <div>
                        <h1 class="text-2xl font-bold">{{ $expense->description }}</h1>
                        <p class="text-pink-100 mt-1">{{ $expense->subcategory->category->name }} - {{ $expense->subcategory->name }}</p>
                    </div>
                    @if ($expense->subcategory->category->icon)
                        <span class="text-4xl">{{ $expense->subcategory->category->icon }}</span>
                    @endif
                </div>
            </div>

            <!-- Content -->
            <div class="px-6 py-6">
                <!-- Amount Section -->
                <div class="mb-8 pb-8 border-b border-gray-200">
                    <p class="text-sm text-gray-600 mb-2">MONTO</p>
                    <p class="text-4xl font-bold text-gray-900">${{ number_format($expense->amount, 2, '.', ',') }}</p>
                </div>

                <!-- Details Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Category -->
                    <div>
                        <p class="text-sm text-gray-600 mb-2">CATEGORÍA</p>
                        <div class="flex items-center gap-3">
                            @if ($expense->subcategory->category->icon)
                                <span class="text-3xl">{{ $expense->subcategory->category->icon }}</span>
                            @else
                                <div class="w-12 h-12 rounded-lg bg-pink-100 flex items-center justify-center text-pink-700 font-semibold">
                                    {{ substr($expense->subcategory->category->name, 0, 1) }}
                                </div>
                            @endif
                            <div>
                                <p class="font-medium text-gray-900">{{ $expense->subcategory->name }}</p>
                                <p class="text-sm text-gray-600">{{ $expense->subcategory->category->name }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Date -->
                    <div>
                        <p class="text-sm text-gray-600 mb-2">FECHA Y HORA</p>
                        <p class="text-lg font-medium text-gray-900">{{ $expense->date->format('d/m/Y') }}</p>
                        <p class="text-sm text-gray-600">{{ $expense->date->format('H:i A') }}</p>
                    </div>

                    <!-- Description -->
                    <div class="md:col-span-2">
                        <p class="text-sm text-gray-600 mb-2">DESCRIPCIÓN</p>
                        <p class="text-gray-900 leading-relaxed">{{ $expense->description }}</p>
                    </div>

                    <!-- Status -->
                    <div>
                        <p class="text-sm text-gray-600 mb-2">ESTADO</p>
                        <span class="inline-block px-3 py-1 rounded-full text-sm font-medium"
                            @switch($expense->status)
                                @case('completed')
                                    class="bg-green-100 text-green-800"
                                @break
                                @case('pending')
                                    class="bg-yellow-100 text-yellow-800"
                                @break
                                @case('cancelled')
                                    class="bg-red-100 text-red-800"
                                @break
                                @default
                                    class="bg-gray-100 text-gray-800"
                            @endswitch
                        >
                            @switch($expense->status)
                                @case('completed')
                                    Completado
                                @break
                                @case('pending')
                                    Pendiente
                                @break
                                @case('cancelled')
                                    Cancelado
                                @break
                                @default
                                    {{ ucfirst($expense->status) }}
                            @endswitch
                        </span>
                    </div>

                    <!-- Created At -->
                    <div>
                        <p class="text-sm text-gray-600 mb-2">REGISTRADO</p>
                        <p class="text-gray-900">{{ $expense->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex gap-3 justify-end">
                <a href="{{ route('expenses.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 font-medium hover:bg-gray-100 transition">
                    Volver
                </a>
                <a href="{{ route('expenses.create') }}" class="px-4 py-2 bg-pink-700 text-white rounded-lg hover:bg-pink-800 transition font-medium">
                    Registrar Otro Gasto
                </a>
            </div>
        </div>
    </div>
@endsection
