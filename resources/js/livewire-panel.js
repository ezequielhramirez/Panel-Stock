// Configuración global para el panel de stock
document.addEventListener('DOMContentLoaded', function() {
    
    // Función para actualizar stock con Enter
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' && e.target.matches('input[type="number"]')) {
            const input = e.target;
            const value = parseInt(input.value);
            
            // Buscar el botón de actualizar más cercano
            const button = input.closest('td').querySelector('button[wire\\:click*="actualizarStock"]');
            if (button && value >= 0) {
                // Hacer clic en el botón para activar Livewire
                button.click();
            }
        }
    });

    // Escuchar eventos de mensajes desde Livewire
    // Las notificaciones se manejan por la función global en panel-stock.blade.php
    window.addEventListener('mostrarMensaje', function(event) {
        if (window.mostrarNotificacion) {
            window.mostrarNotificacion(event.detail[0], event.detail[1]);
        }
    });

    // WebSocket manejado por websocket.js
    // Este archivo solo maneja notificaciones locales de Livewire
});