# Panel de Stock en Tiempo Real

**Integrantes:**
- Gonzales Jonathan Alexander
- Ramirez Hermosa Betiana P. R 
- Ramirez Hermosa Ezequiel A.

## Descripción

Panel de gestión de inventario en tiempo real desarrollado con **Laravel 12** y **Livewire**. Sistema integral de gestión comercial (SIGC) que permite el control y monitoreo de productos con actualizaciones automáticas mediante WebSockets.

![Panel de Stock](https://via.placeholder.com/800x400?text=Panel+de+Stock+SIGC)

## Características

### ✨ Funcionalidades Principales
- **Gestión de Productos**: CRUD completo (Crear, Leer, Actualizar, Eliminar)
- **Actualizaciones en Tiempo Real**: Sincronización automática via WebSockets con Laravel Reverb
- **Control de Stock**: Actualización instantánea de inventario
- **Indicadores Visuales**: Estados de stock con colores (Disponible, Bajo, Crítico)
- **Autenticación**: Sistema de login y registro seguro con Laravel Fortify
- **Interfaz Responsive**: Diseño adaptable a dispositivos móviles y desktop

### Características de Diseño
- **Branding SIGC**: Colores corporativos morado y naranja
- **UI/UX Moderna**: Interfaz limpia y profesional con Tailwind CSS
- **Componentes Interactivos**: Modales, notificaciones y actualizaciones dinámicas
- **Visualización de Contraseñas**: Toggles para mostrar/ocultar contraseñas

### Características Técnicas
- **Framework**: Laravel 12 con Livewire 3
- **Base de Datos**: SQLite (configurable)
- **WebSockets**: Laravel Reverb para comunicación en tiempo real
- **Estilos**: Tailwind CSS 4
- **Autenticación**: Laravel Fortify
- **Broadcasting**: Sistema de eventos para sincronización

## Tecnologías Utilizadas

### Backend
- **PHP**: ^8.2
- **Laravel**: ^12.0
- **Livewire**: ^3.0 (con Livewire Flux)
- **Laravel Fortify**: ^1.30 (Autenticación)
- **Laravel Reverb**: ^1.6 (WebSockets)

### Frontend
- **Tailwind CSS**: ^4.0
- **JavaScript**: ES6+ (Vite)
- **Laravel Echo**: ^2.2.6 (Cliente WebSocket)
- **Pusher JS**: ^8.4.0

### Base de Datos
- **SQLite**: Base de datos por defecto
- **Migraciones**: Control de versiones de BD

## Instalación

### Requisitos Previos
- **PHP** >= 8.2
- **Composer** >= 2.0
- **Node.js** >= 18.0
- **NPM** >= 8.0

### Pasos de Instalación

1. **Clonar el repositorio**
   ```bash
   git clone https://github.com/tu-usuario/panel-stock.git
   cd panel-stock
   ```

2. **Instalar dependencias PHP**
   ```bash
   composer install
   ```

3. **Instalar dependencias Node**
   ```bash
   npm install
   ```

4. **Configurar entorno**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Configurar base de datos**
   ```bash
   # El proyecto usa SQLite por defecto
   touch database/database.sqlite
   php artisan migrate
   ```

6. **Compilar assets**
   ```bash
   npm run build
   # O para desarrollo:
   npm run dev
   ```

## 🚦 Uso

### Iniciar el Proyecto

1. **Servidor PHP**
   ```bash
   php artisan serve
   # Aplicación disponible en: http://127.0.0.1:8000
   ```

2. **Servidor WebSocket** (Terminal separado)
   ```bash
   php artisan reverb:start
   # WebSocket disponible en: ws://127.0.0.1:8080
   ```

3. **Acceso al Sistema**
   - Registrar nuevo usuario en: `/register`
   - Iniciar sesión en: `/login`
   - Panel principal en: `/dashboard`

### Funcionalidades del Panel

#### Gestión de Productos
- **Crear**: Clic en "Nuevo Producto" → Completar formulario
- **Editar**: Clic en "Editar" en la fila del producto
- **Eliminar**: Clic en "Eliminar" → Confirmar acción
- **Actualizar Stock**: Ingresar cantidad → Clic "Guardar" o Enter

#### Monitoreo en Tiempo Real
- **Indicador de Conexión**: Verde = Conectado, Rojo = Desconectado
- **Actualizaciones Automáticas**: Los cambios se reflejan inmediatamente
- **Notificaciones**: Sistema de alertas para cambios importantes

## Estructura del Proyecto

```
panel-stock/
├── app/
│   ├── Events/
│   │   └── StockActualizado.php      # Evento WebSocket
│   ├── Http/Controllers/             # Controladores
│   ├── Livewire/
│   │   └── PanelStock.php           # Componente principal
│   └── Models/
│       └── Producto.php             # Modelo de productos
├── database/
│   ├── migrations/
│   │   └── create_productos_table.php
│   └── database.sqlite              # Base de datos SQLite
├── resources/
│   ├── css/
│   │   └── app.css                  # Estilos Tailwind
│   ├── js/
│   │   └── app.js                   # JavaScript principal
│   └── views/
│       ├── components/layouts/      # Layouts de autenticación
│       └── livewire/
│           ├── auth/                # Vistas de login/register
│           └── panel-stock.blade.php # Vista principal
├── routes/
│   └── web.php                      # Rutas de la aplicación
└── public/
    └── images/
        └── logo-removebg-preview.png # Logo SIGC
```

## Configuración

### Variables de Entorno Importantes

```env
# Base de datos
DB_CONNECTION=sqlite
DB_DATABASE=/absolute/path/to/database/database.sqlite

# Broadcasting
BROADCAST_CONNECTION=reverb
REVERB_APP_ID=your-app-id
REVERB_APP_KEY=your-app-key
REVERB_APP_SECRET=your-app-secret
REVERB_HOST=127.0.0.1
REVERB_PORT=8080
REVERB_SCHEME=ws

# Aplicación
APP_NAME="Panel de Stock"
APP_URL=http://127.0.0.1:8000
```

### Personalización

#### Colores SIGC
Los colores corporativos están definidos en las clases de Tailwind:
- **Morado Corporativo**: `bg-purple-700`, `text-purple-700`
- **Naranja Corporativo**: `bg-orange-600`, `text-orange-600`

#### Logo
- Ubicación: `/public/images/logo-removebg-preview.png`
- Dimensiones recomendadas: 200x100px

## 🧪 Testing

```bash
# Ejecutar tests
php artisan test

# Tests específicos
php artisan test --filter=PanelStockTest
```

## 📱 Responsive Design

El panel está optimizado para:
- **Desktop**: Experiencia completa con todas las funciones
- **Tablet**: Diseño adaptado con navegación simplificada
- **Mobile**: Interfaz compacta con funcionalidad esencial

### Breakpoints
- **sm**: ≥ 640px
- **lg**: ≥ 1024px
- **xl**: ≥ 1280px

## 🔒 Seguridad

- **Autenticación**: Laravel Fortify con validación robusta
- **Autorización**: Middleware de autenticación en rutas protegidas
- **Validación**: Validación de datos en frontend y backend
- **CSRF**: Protección automática contra ataques CSRF

## Deployment

### Producción

1. **Optimizar aplicación**
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   npm run build
   ```

2. **Configurar servidor web**
   - Apuntar DocumentRoot a `/public`
   - Configurar WebSocket server (Reverb)
   - Establecer permisos apropiados

3. **Variables de entorno**
   ```env
   APP_ENV=production
   APP_DEBUG=false
   ```

## 🤝 Contribución

1. Fork del proyecto
2. Crear rama feature (`git checkout -b feature/AmazingFeature`)
3. Commit cambios (`git commit -m 'Add AmazingFeature'`)
4. Push a la rama (`git push origin feature/AmazingFeature`)
5. Abrir Pull Request

## 📄 Licencia

Este proyecto está bajo la Licencia MIT. Ver `LICENSE` para más detalles.

## 👥 Créditos

- **Framework**: [Laravel](https://laravel.com)
- **UI Framework**: [Livewire](https://livewire.laravel.com)
- **Estilos**: [Tailwind CSS](https://tailwindcss.com)
- **WebSockets**: [Laravel Reverb](https://reverb.laravel.com)

## 📞 Soporte

Para reportar bugs o solicitar features, por favor crear un [issue](https://github.com/tu-usuario/panel-stock/issues).

---

<div align="center">
  <strong>Panel de Stock - Sistema Integral de Gestión Comercial</strong><br>
  Desarrollado con amor usando Laravel y Livewire
</div>