@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex justify-between items-start">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Mis Gastos</h1>
                <p class="text-gray-600 mt-1">Historial de todos tus gastos registrados</p>
            </div>
            <a href="{{ route('expenses.create') }}" class="px-4 py-2 bg-pink-700 text-white rounded-lg hover:bg-pink-800 transition font-medium">
                + Nuevo Gasto
            </a>
        </div>

        <!-- Empty State -->
        @if ($expenses->isEmpty())
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-12 text-center">
                <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <h3 class="text-lg font-medium text-gray-900 mb-1">No hay gastos registrados</h3>
                <p class="text-gray-600 mb-6">Comienza a registrar tus gastos para hacer seguimiento de tus gastos</p>
                <a href="{{ route('expenses.create') }}" class="inline-block px-6 py-2 bg-pink-700 text-white rounded-lg hover:bg-pink-800 transition font-medium">
                    Registrar Mi Primer Gasto
                </a>
            </div>
        @else
            <!-- Total Expenses Summary -->
            <div class="bg-gradient-to-r from-pink-700 to-pink-800 rounded-lg shadow-lg p-6 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-pink-100 text-sm font-medium">Total Acumulado de Gastos</p>
                        <p class="text-3xl font-bold mt-1">${{ number_format($totalExpenses, 2, '.', ',') }}</p>
                    </div>
                    <div class="bg-white/20 rounded-full p-4">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
                <p class="text-pink-100 text-xs mt-3">
                    {{ $expenses->total() }} gasto{{ $expenses->total() === 1 ? '' : 's' }} registrado{{ $expenses->total() === 1 ? '' : 's' }}
                </p>
            </div>

            <!-- Expenses Table -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Categoría</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Descripción</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-600 uppercase tracking-wider">Monto</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Fecha</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-600 uppercase tracking-wider">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach ($expenses as $expense)
                                <tr class="hover:bg-gray-50 transition">
                                    <!-- Category -->
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center gap-3">
                                            @if ($expense->subcategory->category->icon)
                                                <span class="text-2xl" title="{{ $expense->subcategory->category->name }}">
                                                    {{ $expense->subcategory->category->icon }}
                                                </span>
                                            @else
                                                <div class="w-10 h-10 rounded-lg bg-pink-100 flex items-center justify-center text-pink-700 font-semibold text-sm">
                                                    {{ substr($expense->subcategory->category->name, 0, 1) }}
                                                </div>
                                            @endif
                                            <div>
                                                <p class="text-sm font-medium text-gray-900">{{ $expense->subcategory->name }}</p>
                                                <p class="text-xs text-gray-500">{{ $expense->subcategory->category->name }}</p>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Description -->
                                    <td class="px-6 py-4">
                                        <p class="text-sm text-gray-700 max-w-xs truncate" title="{{ $expense->description }}">
                                            {{ $expense->description }}
                                        </p>
                                    </td>

                                    <!-- Amount -->
                                    <td class="px-6 py-4 whitespace-nowrap text-right">
                                        <span class="text-sm font-semibold text-gray-900">
                                            ${{ number_format($expense->amount, 2, '.', ',') }}
                                        </span>
                                    </td>

                                    <!-- Date -->
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                        {{ $expense->date->format('d/m/Y H:i') }}
                                    </td>

                                    <!-- Actions -->
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <div class="flex justify-center gap-2">
                                            <a href="{{ route('expenses.show', $expense) }}" class="text-pink-700 hover:text-pink-900 transition text-sm font-medium" title="Ver detalles">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                </svg>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pagination -->
            @if ($expenses->hasPages())
                <div class="mt-6">
                    {{ $expenses->links() }}
                </div>
            @endif
        @endif
    </div>
@endsection
