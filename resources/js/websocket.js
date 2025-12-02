// Panel Stock WebSocket Real-time updates

// Helper para obtener cookie de sesión
function getCookie(name) {
    const value = `; ${document.cookie}`;
    const parts = value.split(`; ${name}=`);
    if (parts.length === 2) return parts.pop().split(';').shift();
    return null;
}

function initializeWebSocket() {
    if (!window.Echo) {
        console.warn("Echo no está disponible aún");
        return;
    }

    console.log("Echo conectado, escuchando canal 'panel-stock'...");
    
    window.Echo.channel('panel-stock')
        .listen('.stock.actualizado', (event) => {
            console.log('Evento recibido:', event);
            
            // Obtener session_id actual
            const currentSessionId = getCookie('laravel_session');
            const isOwnEvent = event.session_id === currentSessionId;
            
            console.log('Es evento propio?', isOwnEvent, 'Action:', event.action);
            
            // Actualizar indicador de conexión
            const indicator = document.getElementById('websocket-status');
            if (indicator) {
                indicator.className = 'w-2 h-2 bg-green-400 rounded-full mr-2 animate-pulse';
                setTimeout(() => {
                    indicator.className = 'w-2 h-2 bg-green-400 rounded-full mr-2';
                }, 1000);
            }
            
            // Disparar evento para actualizar Livewire
            if (window.Livewire) {
                window.Livewire.dispatch('stockActualizadoRemoto', event);
            }

            // Solo mostrar notificación si NO es el usuario actual quien hizo el cambio
            if (!isOwnEvent && window.mostrarNotificacion) {
                let mensaje = '';
                
                switch(event.action) {
                    case 'created':
                        mensaje = `Nuevo producto creado: ${event.nombre}`;
                        break;
                    case 'deleted':
                        mensaje = `Producto eliminado: ${event.nombre}`;
                        break;
                    case 'updated':
                    default:
                        mensaje = `Stock actualizado: ${event.nombre} - Stock: ${event.stock}`;
                        break;
                }
                
                window.mostrarNotificacion(mensaje, 'success');
            }
        })
        .error((error) => {
            console.error('Error en WebSocket:', error);
            const indicator = document.getElementById('websocket-status');
            if (indicator) {
                indicator.className = 'w-2 h-2 bg-red-400 rounded-full mr-2';
            }
        });
        
    // Eventos de conexión
    if (window.Echo.connector && window.Echo.connector.pusher) {
        window.Echo.connector.pusher.connection.bind('connected', () => {
            console.log('WebSocket conectado');
            const indicator = document.getElementById('websocket-status');
            if (indicator) {
                indicator.className = 'w-2 h-2 bg-green-400 rounded-full mr-2';
            }
            const statusText = document.getElementById('websocket-text');
            if (statusText) {
                statusText.textContent = 'En línea';
            }
        });

        window.Echo.connector.pusher.connection.bind('disconnected', () => {
            console.log('WebSocket desconectado');
            const indicator = document.getElementById('websocket-status');
            if (indicator) {
                indicator.className = 'w-2 h-2 bg-red-400 rounded-full mr-2';
            }
            const statusText = document.getElementById('websocket-text');
            if (statusText) {
                statusText.textContent = 'Desconectado';
            }
        });

        window.Echo.connector.pusher.connection.bind('connecting', () => {
            console.log('Conectando WebSocket...');
            const indicator = document.getElementById('websocket-status');
            if (indicator) {
                indicator.className = 'w-2 h-2 bg-yellow-400 rounded-full mr-2 animate-pulse';
            }
            const statusText = document.getElementById('websocket-text');
            if (statusText) {
                statusText.textContent = 'Conectando...';
            }
        });
    }
}

// Esperar a que Echo esté listo
if (window.Echo) {
    initializeWebSocket();
} else {
    // Escuchar el evento personalizado de Echo listo
    window.addEventListener('echo-ready', initializeWebSocket);
    
    // También intentar después de un tiempo como fallback
    setTimeout(() => {
        if (window.Echo && !window.panelSocketInitialized) {
            initializeWebSocket();
            window.panelSocketInitialized = true;
        }
    }, 1000);
}