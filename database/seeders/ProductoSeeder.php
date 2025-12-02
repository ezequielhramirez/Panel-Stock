<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Producto;

class ProductoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Productos contextualizados para Formosa, Argentina
     */
    public function run(): void
    {
        // Alimentos y Bebidas
        Producto::create([
            'nombre' => 'Yerba Mate Playadito 1kg',
            'descripcion' => 'Yerba mate argentina tradicional con palo, paquete de 1 kilogramo',
            'stock' => 150,
            'precio' => 3500.00
        ]);

        Producto::create([
            'nombre' => 'Dulce de Leche Colonial 400g',
            'descripcion' => 'Dulce de leche tradicional argentino, frasco de 400 gramos',
            'stock' => 85,
            'precio' => 2800.00
        ]);

        Producto::create([
            'nombre' => 'Aceite de Girasol Cocinero 1.5L',
            'descripcion' => 'Aceite de girasol puro, botella de 1.5 litros',
            'stock' => 120,
            'precio' => 2200.00
        ]);

        Producto::create([
            'nombre' => 'Coca Cola 2.25L',
            'descripcion' => 'Gaseosa Coca Cola, botella de 2.25 litros',
            'stock' => 200,
            'precio' => 1800.00
        ]);

        Producto::create([
            'nombre' => 'Arroz Gallo Oro 1kg',
            'descripcion' => 'Arroz blanco largo fino, bolsa de 1 kilogramo',
            'stock' => 95,
            'precio' => 1500.00
        ]);

        Producto::create([
            'nombre' => 'Fideos Matarazzo 500g',
            'descripcion' => 'Fideos secos tipo guiseros, paquete de 500 gramos',
            'stock' => 175,
            'precio' => 1100.00
        ]);

        Producto::create([
            'nombre' => 'Azúcar Ledesma 1kg',
            'descripcion' => 'Azúcar blanca refinada de Jujuy, paquete de 1 kilogramo',
            'stock' => 140,
            'precio' => 1300.00
        ]);

        Producto::create([
            'nombre' => 'Harina 000 Pureza 1kg',
            'descripcion' => 'Harina de trigo 000 ideal para panificados',
            'stock' => 110,
            'precio' => 1000.00
        ]);

        // Productos de Limpieza
        Producto::create([
            'nombre' => 'Lavandina Ayudín 2L',
            'descripcion' => 'Lavandina concentrada para limpieza, bidón de 2 litros',
            'stock' => 80,
            'precio' => 1600.00
        ]);

        Producto::create([
            'nombre' => 'Detergente Magistral 500ml',
            'descripcion' => 'Detergente líquido para vajilla, botella de 500 ml',
            'stock' => 65,
            'precio' => 1400.00
        ]);

        Producto::create([
            'nombre' => 'Jabón en Polvo Skip 800g',
            'descripcion' => 'Jabón en polvo para ropa, caja de 800 gramos',
            'stock' => 55,
            'precio' => 2500.00
        ]);

        Producto::create([
            'nombre' => 'Papel Higiénico Higienol x12',
            'descripcion' => 'Papel higiénico doble hoja, paquete de 12 rollos',
            'stock' => 90,
            'precio' => 3200.00
        ]);

        // Productos Regionales de Formosa
        Producto::create([
            'nombre' => 'Miel de Formosa 500g',
            'descripcion' => 'Miel natural de producción local formoseña, frasco de 500 gramos',
            'stock' => 45,
            'precio' => 4500.00
        ]);

        Producto::create([
            'nombre' => 'Chipá Casero x6',
            'descripcion' => 'Chipá tradicional del litoral argentino, paquete de 6 unidades',
            'stock' => 30,
            'precio' => 2000.00
        ]);

        Producto::create([
            'nombre' => 'Pomelo Formosa por kg',
            'descripcion' => 'Pomelos frescos de producción formoseña, precio por kilogramo',
            'stock' => 250,
            'precio' => 800.00
        ]);

        Producto::create([
            'nombre' => 'Banana Formosa por kg',
            'descripcion' => 'Bananas frescas de la región, precio por kilogramo',
            'stock' => 180,
            'precio' => 1200.00
        ]);

        // Bebidas
        Producto::create([
            'nombre' => 'Cerveza Quilmes 1L',
            'descripcion' => 'Cerveza rubia argentina, botella retornable de 1 litro',
            'stock' => 160,
            'precio' => 1500.00
        ]);

        Producto::create([
            'nombre' => 'Vino Toro Tinto 750ml',
            'descripcion' => 'Vino tinto de mesa argentino, botella de 750 ml',
            'stock' => 70,
            'precio' => 2200.00
        ]);

        Producto::create([
            'nombre' => 'Agua Mineral Villavicencio 2L',
            'descripcion' => 'Agua mineral sin gas, botella de 2 litros',
            'stock' => 220,
            'precio' => 900.00
        ]);

        // Productos de Higiene Personal
        Producto::create([
            'nombre' => 'Shampoo Sedal 350ml',
            'descripcion' => 'Shampoo para todo tipo de cabello',
            'stock' => 75,
            'precio' => 2800.00
        ]);

        Producto::create([
            'nombre' => 'Jabón de Tocador Dove x3',
            'descripcion' => 'Jabón de tocador en barra, paquete de 3 unidades de 90g',
            'stock' => 100,
            'precio' => 3500.00
        ]);

        Producto::create([
            'nombre' => 'Pasta Dental Colgate 70g',
            'descripcion' => 'Pasta dental triple acción, tubo de 70 gramos',
            'stock' => 85,
            'precio' => 1800.00
        ]);

        // Productos de Almacén
        Producto::create([
            'nombre' => 'Galletitas Terrabusi 150g',
            'descripcion' => 'Galletitas dulces surtidas, paquete de 150 gramos',
            'stock' => 125,
            'precio' => 1200.00
        ]);

        Producto::create([
            'nombre' => 'Café La Virginia 250g',
            'descripcion' => 'Café torrado molido, paquete de 250 gramos',
            'stock' => 60,
            'precio' => 2500.00
        ]);

        Producto::create([
            'nombre' => 'Leche La Serenísima 1L',
            'descripcion' => 'Leche entera larga vida, sachet de 1 litro',
            'stock' => 180,
            'precio' => 1400.00
        ]);

        Producto::create([
            'nombre' => 'Salsa de Tomate Arcor 500g',
            'descripcion' => 'Salsa de tomate natural, botella de 500 gramos',
            'stock' => 90,
            'precio' => 1600.00
        ]);

        // Stock Bajo (para testing de alertas)
        Producto::create([
            'nombre' => 'Manteca La Serenísima 200g',
            'descripcion' => 'Manteca sin sal, paquete de 200 gramos',
            'stock' => 5,
            'precio' => 2100.00
        ]);

        Producto::create([
            'nombre' => 'Queso Rallado Sancor 40g',
            'descripcion' => 'Queso rallado tipo parmesano, sobre de 40 gramos',
            'stock' => 8,
            'precio' => 1100.00
        ]);

        Producto::create([
            'nombre' => 'Mermelada BC 450g',
            'descripcion' => 'Mermelada de frutilla, frasco de 450 gramos',
            'stock' => 3,
            'precio' => 2000.00
        ]);

        // Sin Stock (para testing)
        Producto::create([
            'nombre' => 'Pan Lactal Bimbo 350g',
            'descripcion' => 'Pan de molde lactal, paquete de 350 gramos',
            'stock' => 0,
            'precio' => 1900.00
        ]);
    }
}
