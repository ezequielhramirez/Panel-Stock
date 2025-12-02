<div class="min-h-screen bg-gray-50">
    <div class="container mx-auto px-4 py-6">
        <!-- Header estilo SIGC -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-6">
            <div class="bg-purple-700 px-6 py-4 rounded-t-lg">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center space-y-4 sm:space-y-0">
                    <div>
                        <h1 class="text-2xl sm:text-3xl font-bold text-white mb-1">
                            Panel de Stock
                        </h1>
                        <p class="text-purple-100 text-sm">Sistema Integral de Gestión Comercial</p>
                    </div>
                    
                    <div class="flex flex-col sm:flex-row items-start sm:items-center space-y-2 sm:space-y-0 sm:space-x-4">
                        <!-- Indicador WebSocket -->
                        <div id="connection-status" class="flex items-center px-3 py-1.5 bg-white/20 rounded-md">
                            <span id="websocket-status" class="w-2 h-2 bg-red-400 rounded-full mr-2"></span>
                            <span id="websocket-text" class="text-white text-xs font-medium">Conectando...</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="px-6 py-4 bg-gray-50 rounded-b-lg border-t border-gray-200">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center space-y-2 sm:space-y-0">
                    <p class="text-gray-600 text-sm">
                        {{ count($productos) }} productos registrados - Actualización en tiempo real
                    </p>
                    <div class="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-3">
                        <button wire:click="abrirModalCrear" 
                                class="w-full sm:w-auto bg-orange-600 hover:bg-orange-700 text-white font-medium py-2 px-4 rounded-md transition-colors flex items-center justify-center text-sm">
                            Nuevo Producto
                        </button>
                        <button wire:click="cargarProductos" 
                                class="w-full sm:w-auto bg-gray-600 hover:bg-gray-700 text-white font-medium py-2 px-4 rounded-md transition-colors flex items-center justify-center text-sm">
                            Actualizar
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabla estilo SIGC -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full table-auto">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-3 sm:px-6 py-3 text-left text-xs font-semibold text-purple-700 uppercase tracking-wider">ID</th>
                            <th class="px-3 sm:px-6 py-3 text-left text-xs font-semibold text-purple-700 uppercase tracking-wider">NOMBRE</th>
                            <th class="hidden lg:table-cell px-3 sm:px-6 py-3 text-left text-xs font-semibold text-purple-700 uppercase tracking-wider">DESCRIPCIÓN</th>
                            <th class="px-3 sm:px-6 py-3 text-left text-xs font-semibold text-purple-700 uppercase tracking-wider">STOCK</th>
                            <th class="px-3 sm:px-6 py-3 text-left text-xs font-semibold text-purple-700 uppercase tracking-wider">PRECIO</th>
                            <th class="px-3 sm:px-6 py-3 text-left text-xs font-semibold text-purple-700 uppercase tracking-wider">ACCIONES</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($productos as $producto)
                            <tr wire:key="producto-{{ $producto->id }}" class="hover:bg-gray-50 transition-colors">
                                <td class="px-3 sm:px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-medium">{{ $producto->id }}</td>
                                <td class="px-3 sm:px-6 py-4">
                                    <div class="text-sm font-medium text-gray-900">{{ $producto->nombre }}</div>
                                    <div class="lg:hidden text-xs text-gray-500 mt-1">
                                        {{ $producto->descripcion ? Str::limit($producto->descripcion, 30) : 'Sin descripción' }}
                                    </div>
                                </td>
                                <td class="hidden lg:table-cell px-3 sm:px-6 py-4">
                                    <div class="text-sm text-gray-600">
                                        {{ $producto->descripcion ? Str::limit($producto->descripcion, 50) : 'Sin descripción' }}
                                    </div>
                                </td>
                                <td class="px-3 sm:px-6 py-4">
                                    <div class="mb-2">
                                        @if($producto->stock > 20)
                                            <span class="inline-flex px-2 sm:px-3 py-1 text-xs sm:text-sm font-medium rounded-md bg-green-100 text-green-800">
                                                {{ $producto->stock }} unidades
                                            </span>
                                        @elseif($producto->stock > 5)
                                            <span class="inline-flex px-2 sm:px-3 py-1 text-xs sm:text-sm font-medium rounded-md bg-yellow-100 text-yellow-800">
                                                {{ $producto->stock }} unidades
                                            </span>
                                        @else
                                            <span class="inline-flex px-2 sm:px-3 py-1 text-xs sm:text-sm font-medium rounded-md bg-red-100 text-red-800">
                                                {{ $producto->stock }} unidades
                                            </span>
                                        @endif
                                    </div>
                                    <div class="flex flex-col sm:flex-row items-start sm:items-center space-y-2 sm:space-y-0 sm:space-x-5">
                                        <input type="number" 
                                               wire:model.defer="stockInputs.{{ $producto->id }}"
                                               wire:keydown.enter="actualizarStock({{ $producto->id }})"
                                               class="w-16 sm:w-20 px-2 py-1 text-xs sm:text-sm border border-gray-300 rounded-md focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                                               min="0"
                                               placeholder="{{ $producto->stock }}">
                                        <button wire:click="actualizarStock({{ $producto->id }})"
                                                class="w-full sm:w-auto px-4 py-1 bg-green-600 hover:bg-green-700 text-white text-xs rounded-md transition-colors">
                                            Guardar
                                        </button>
                                    </div>
                                </td>
                                <td class="px-3 sm:px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-semibold text-purple-600">${{ number_format($producto->precio, 2) }}</div>
                                </td>
                                <td class="px-3 sm:px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-5">
                                        <button wire:click="abrirModalEditar({{ $producto->id }})"
                                                class="text-xs sm:text-sm bg-orange-600 hover:bg-orange-700 text-white px-4 py-1 rounded-md transition-colors">
                                            Editar
                                        </button>
                                        <button wire:click="eliminarProducto({{ $producto->id }})"
                                                wire:confirm="¿Estás seguro de eliminar '{{ $producto->nombre }}'?"
                                                class="text-xs sm:text-sm bg-red-600 hover:bg-red-700 text-white px-4 py-1 rounded-md transition-colors">
                                            Eliminar
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center">
                                    <div class="text-gray-500">
                                        <div class="text-xl font-medium">No hay productos registrados</div>
                                        <div class="text-sm mt-2">Comienza agregando tu primer producto</div>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Área de notificaciones -->
        <div id="notificaciones" class="fixed top-4 right-4 z-50 space-y-2 max-w-sm"></div>

        <!-- Modal CRUD estilo SIGC -->
        @if($mostrarModal)
        <div class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" wire:click="cerrarModal"></div>

                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                <div class="relative inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                    <div class="bg-purple-700 px-6 py-4">
                        <h3 class="text-lg leading-6 font-semibold text-white" id="modal-title">
                            {{ $editandoProducto ? 'Editar Producto' : 'Nuevo Producto' }}
                        </h3>
                    </div>
                    
                    <div class="bg-white px-6 py-4">
                        <form wire:submit.prevent="guardarProducto" class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nombre</label>
                                <input type="text" wire:model.defer="nombre" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                                       placeholder="Nombre del producto">
                                @error('nombre') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Descripción</label>
                                <textarea wire:model.defer="descripcion" rows="3"
                                          class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-purple-500 focus:border-purple-500 resize-none"
                                          placeholder="Descripción del producto"></textarea>
                                @error('descripcion') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Stock</label>
                                    <input type="number" wire:model.defer="stock" min="0"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                                           placeholder="0">
                                    @error('stock') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Precio</label>
                                    <input type="number" wire:model.defer="precio" step="0.01" min="0"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                                           placeholder="0.00">
                                    @error('precio') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </form>
                    </div>
                    
                    <div class="bg-gray-50 px-6 py-3 sm:flex sm:flex-row-reverse border-t border-gray-200">
                        <button wire:click="guardarProducto" type="button"
                                class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:ml-3 sm:w-auto sm:text-sm">
                            {{ $editandoProducto ? 'Actualizar' : 'Crear' }}
                        </button>
                        <button wire:click="cerrarModal" type="button"
                                class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                            Cancelar
                        </button>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>

    <script>
        // Sistema de notificaciones
        document.addEventListener('livewire:init', () => {
            Livewire.on('mostrarNotificacion', (mensaje, tipo) => {
                mostrarNotificacion(mensaje, tipo);
            });
        });

        function mostrarNotificacion(mensaje, tipo = 'info') {
            const colores = {
                'success': 'bg-green-500',
                'error': 'bg-red-500',
                'info': 'bg-blue-500'
            };

            const notificacion = document.createElement('div');
            notificacion.className = `${colores[tipo] || 'bg-gray-500'} text-white px-4 py-2 rounded-lg shadow-lg transform translate-x-full transition-transform duration-300`;
            notificacion.innerHTML = `
                <div class="flex items-center justify-between max-w-sm">
                    <span class="text-sm">${mensaje}</span>
                    <button onclick="this.parentElement.parentElement.remove()" class="ml-3 text-white hover:text-gray-200">
                        X
                    </button>
                </div>
            `;

            document.getElementById('notificaciones').appendChild(notificacion);

            // Animar entrada
            setTimeout(() => notificacion.classList.remove('translate-x-full'), 100);

            // Auto-remover después de 8 segundos
            setTimeout(() => {
                if (notificacion.parentElement) {
                    notificacion.classList.add('translate-x-full');
                    setTimeout(() => notificacion.remove(), 300);
                }
            }, 8000);
        }

        // Auto-refresh polling
        document.addEventListener('DOMContentLoaded', function() {
            const checkbox = document.getElementById('auto-refresh');
            let interval;
            
            checkbox.addEventListener('change', function() {
                if (this.checked) {
                    interval = setInterval(() => {
                        Livewire.dispatch('cargarProductos');
                    }, 3000);
                } else {
                    clearInterval(interval);
                }
            });

            // WebSocket se maneja completamente por websocket.js para evitar duplicados
            // Solo mantenemos el auto-refresh aquí
        });
    </script>
</div>
