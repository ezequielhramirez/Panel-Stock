// Panel Stock - Solo manejo de UI local
// WebSocket manejado por websocket.js

class PanelStock {
    constructor() {
        this.inicializarEventos();
    }

    inicializarEventos() {
        // Actualizar stock con botón
        document.addEventListener('click', (e) => {
            if (e.target.classList.contains('actualizar-stock')) {
                e.preventDefault();
                const productoId = e.target.dataset.productoId;
                const input = document.querySelector(`input[data-producto-id="${productoId}"]`);
                const nuevoStock = parseInt(input.value);
                
                if (nuevoStock >= 0) {
                    this.actualizarStock(productoId, nuevoStock);
                } else {
                    if (window.mostrarNotificacion) {
                        window.mostrarNotificacion('El stock no puede ser negativo', 'error');
                    }
                }
            }
        });

        // Actualizar stock con Enter
        document.addEventListener('keypress', (e) => {
            if (e.target.classList.contains('stock-input') && e.key === 'Enter') {
                const productoId = e.target.dataset.productoId;
                const nuevoStock = parseInt(e.target.value);
                
                if (nuevoStock >= 0) {
                    this.actualizarStock(productoId, nuevoStock);
                } else {
                    if (window.mostrarNotificacion) {
                        window.mostrarNotificacion('El stock no puede ser negativo', 'error');
                    }
                }
            }
        });
    }

    async actualizarStock(productoId, nuevoStock) {
        try {
            // Usar Livewire en lugar de HTTP para mantener consistencia
            if (window.Livewire) {
                window.Livewire.dispatch('actualizarStock', [productoId, nuevoStock]);
            }
        } catch (error) {
            console.error('Error actualizando stock:', error);
            if (window.mostrarNotificacion) {
                window.mostrarNotificacion('Error al actualizar el stock', 'error');
            }
        }
    }

    actualizarProductoEnTabla(producto) {
        const fila = document.querySelector(`#producto-${producto.id}`);
        if (!fila) return;

        // Actualizar valor de stock
        const stockValue = fila.querySelector('.stock-value');
        const stockInput = fila.querySelector('.stock-input');
        const stockBadge = fila.querySelector('.stock-badge');

        if (stockValue) stockValue.textContent = producto.stock;
        if (stockInput) stockInput.value = producto.stock;

        // Actualizar color del badge según el stock
        if (stockBadge) {
            stockBadge.className = 'stock-badge inline-flex px-3 py-1 text-sm font-medium rounded-full';
            if (producto.stock > 10) {
                stockBadge.classList.add('bg-green-100', 'text-green-800');
            } else if (producto.stock > 5) {
                stockBadge.classList.add('bg-yellow-100', 'text-yellow-800');
            } else {
                stockBadge.classList.add('bg-red-100', 'text-red-800');
            }
        }

        // Efecto visual de actualización
        fila.classList.add('bg-blue-50');
        setTimeout(() => {
            fila.classList.remove('bg-blue-50');
        }, 2000);
    }

    mostrarEstadoConexion(conectado = false) {
        const indicador = document.getElementById('indicador-conexion');
        const texto = document.getElementById('texto-conexion');

        if (!indicador || !texto) return;

        if (conectado) {
            indicador.className = 'w-3 h-3 rounded-full bg-green-500';
            texto.textContent = 'Conectado - Tiempo Real';
        } else {
            indicador.className = 'w-3 h-3 rounded-full bg-red-500';
            texto.textContent = 'Desconectado';
        }
    }

    // Las notificaciones se manejan por la función global
    // en panel-stock.blade.php para evitar duplicados
}

// Inicializar cuando el DOM esté listo
document.addEventListener('DOMContentLoaded', () => {
    new PanelStock();
});