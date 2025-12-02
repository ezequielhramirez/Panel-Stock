@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Panel de Stock en Tiempo Real</h1>
        <a href="{{ route('productos.create') }}" 
           class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg transition duration-300">
            Nuevo Producto
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white shadow-lg rounded-lg overflow-hidden">
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
            <h2 class="text-xl font-semibold text-gray-800">Inventario de Productos</h2>
            <p class="text-sm text-gray-600 mt-1">Los cambios se actualizan automáticamente sin recargar la página</p>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full table-auto" id="tabla-productos">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nombre</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Descripción</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stock</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Precio</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200" id="productos-tbody">
                    @forelse($productos as $producto)
                        <tr id="producto-{{ $producto->id }}" class="hover:bg-gray-50 transition duration-150">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $producto->id }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $producto->nombre }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-700">{{ Str::limit($producto->descripcion, 50) }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="stock-badge inline-flex px-3 py-1 text-sm font-medium rounded-full
                                    @if($producto->stock > 10) bg-green-100 text-green-800
                                    @elseif($producto->stock > 5) bg-yellow-100 text-yellow-800
                                    @else bg-red-100 text-red-800 @endif">
                                    <span class="stock-value">{{ $producto->stock }}</span> unidades
                                </span>
                                <div class="mt-2">
                                    <input type="number" 
                                           class="stock-input w-20 px-2 py-1 text-sm border border-gray-300 rounded"
                                           data-producto-id="{{ $producto->id }}"
                                           value="{{ $producto->stock }}"
                                           min="0">
                                    <button class="actualizar-stock ml-2 px-3 py-1 bg-blue-500 text-white text-xs rounded hover:bg-blue-600"
                                            data-producto-id="{{ $producto->id }}">
                                        Actualizar
                                    </button>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">${{ number_format($producto->precio, 2) }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <a href="{{ route('productos.show', $producto) }}" 
                                   class="text-indigo-600 hover:text-indigo-900 mr-3">Ver</a>
                                <a href="{{ route('productos.edit', $producto) }}" 
                                   class="text-green-600 hover:text-green-900 mr-3">Editar</a>
                                <form action="{{ route('productos.destroy', $producto) }}" 
                                      method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="text-red-600 hover:text-red-900"
                                            onclick="return confirm('¿Estás seguro de eliminar este producto?')">
                                        Eliminar
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                <div class="text-lg">No hay productos registrados</div>
                                <div class="mt-2">
                                    <a href="{{ route('productos.create') }}" 
                                       class="text-blue-600 hover:text-blue-800 font-medium">
                                        Crear el primer producto
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Indicador de conexión WebSocket -->
    <div class="mt-4 flex items-center space-x-2">
        <div id="estado-conexion" class="flex items-center">
            <div class="w-3 h-3 rounded-full bg-red-500" id="indicador-conexion"></div>
            <span class="ml-2 text-sm font-medium" id="texto-conexion">Desconectado</span>
        </div>
        <div id="usuarios-conectados" class="text-sm text-gray-600"></div>
    </div>
</div>

@vite(['resources/js/panel-stock.js'])

@endsection