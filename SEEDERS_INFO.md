# 🌱 Información de Seeders - Panel Stock Formosa

## 📋 Resumen

Se han creado seeders completos con datos contextualizados para **Formosa, Argentina**.

---

## 🗂️ Seeders Creados

### 1️⃣ **UserSeeder** - Usuarios del Sistema

| Email | Nombre | Contraseña | Rol |
|-------|--------|------------|-----|
| `admin@panelstock.com.ar` | Administrador Principal | `Admin2025!` | Admin |
| `inventario@panelstock.com.ar` | Gestor de Inventario | `Inventario2025!` | Inventario |
| `ventas@panelstock.com.ar` | Vendedor Principal | `Ventas2025!` | Ventas |
| `deposito@panelstock.com.ar` | Encargado de Deposito | `Deposito2025!` | Depósito |
| `formosa@panelstock.com.ar` | Sucursal Formosa | `Formosa2025!` | Sucursal |
| `test@example.com` | Usuario de Prueba | `password` | Testing |

**Total usuarios:** 6

---

### 2️⃣ **ProductoSeeder** - Productos Argentinos

#### 📊 Categorías de Productos

##### 🧉 Alimentos y Bebidas (8 productos)
- Yerba Mate Playadito 1kg - $3,500
- Dulce de Leche Colonial 400g - $2,800
- Aceite de Girasol Cocinero 1.5L - $2,200
- Coca Cola 2.25L - $1,800
- Arroz Gallo Oro 1kg - $1,500
- Fideos Matarazzo 500g - $1,100
- Azúcar Ledesma 1kg - $1,300
- Harina 000 Pureza 1kg - $1,000

##### 🧼 Productos de Limpieza (4 productos)
- Lavandina Ayudín 2L - $1,600
- Detergente Magistral 500ml - $1,400
- Jabón en Polvo Skip 800g - $2,500
- Papel Higiénico Higienol x12 - $3,200

##### 🍯 Productos Regionales de Formosa (4 productos)
- Miel de Formosa 500g - $4,500
- Chipá Casero x6 - $2,000
- Pomelo Formosa por kg - $800
- Banana Formosa por kg - $1,200

##### 🍺 Bebidas (3 productos)
- Cerveza Quilmes 1L - $1,500
- Vino Toro Tinto 750ml - $2,200
- Agua Mineral Villavicencio 2L - $900

##### 🧴 Productos de Higiene Personal (3 productos)
- Shampoo Sedal 350ml - $2,800
- Jabón de Tocador Dove x3 - $3,500
- Pasta Dental Colgate 70g - $1,800

##### 🛒 Productos de Almacén (5 productos)
- Galletitas Terrabusi 150g - $1,200
- Café La Virginia 250g - $2,500
- Leche La Serenísima 1L - $1,400
- Salsa de Tomate Arcor 500g - $1,600
- Pan Lactal Bimbo 350g - $1,900 **(SIN STOCK)**

##### ⚠️ Productos con Stock Crítico (3 productos)
- Manteca La Serenísima 200g - Stock: **5** - $2,100
- Queso Rallado Sancor 40g - Stock: **8** - $1,100
- Mermelada BC 450g - Stock: **3** - $2,000

**Total productos:** 30

---

## 🚀 Cómo Ejecutar los Seeders

### Opción 1: Ejecutar todos los seeders
```bash
php artisan db:seed
```

### Opción 2: Ejecutar un seeder específico
```bash
# Solo usuarios
php artisan db:seed --class=UserSeeder

# Solo productos
php artisan db:seed --class=ProductoSeeder
```

### Opción 3: Refrescar base de datos + seeders (⚠️ ELIMINA DATOS)
```bash
php artisan migrate:fresh --seed
```

---

## 📦 Estructura de Datos

### Stock Distribuido para Testing
- **Stock Alto (>100):** 18 productos - Ideal para operaciones normales
- **Stock Medio (50-100):** 6 productos - Nivel de reposición
- **Stock Bajo (<50):** 3 productos - Alertas de stock crítico
- **Sin Stock (0):** 1 producto - Testing de productos agotados

### Precios en Pesos Argentinos
Todos los precios están en **ARS (Pesos Argentinos)** actualizados a Nov 2025.

---

## 🔐 Seguridad

⚠️ **IMPORTANTE:** 
- Las contraseñas de prueba deben cambiarse en producción
- Los usuarios de prueba son solo para desarrollo
- Usar `Hash::make()` para todas las contraseñas

---

## 📝 Notas Adicionales

- Todos los usuarios tienen `email_verified_at` configurado (cuentas verificadas)
- Se usa `firstOrCreate()` para evitar duplicados al re-ejecutar seeders
- Los productos incluyen marcas argentinas reconocidas
- Productos regionales de Formosa incluidos para contexto local

---

## 🧪 Testing del Sistema de WebSockets

Con estos datos puedes probar:
1. **Alertas de stock bajo:** Productos con stock < 10
2. **Productos sin stock:** Pan Lactal (0 unidades)
3. **Actualización en tiempo real:** Múltiples usuarios modificando stock
4. **Notificaciones:** Sistema de broadcasting con Reverb

---

**Creado para:** Panel Stock - Formosa, Argentina 🇦🇷  
**Fecha:** Noviembre 2025
