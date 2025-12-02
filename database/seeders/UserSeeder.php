<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Usuario Administrador Principal
        User::firstOrCreate(
            ['email' => 'admin@panelstock.com.ar'],
            [
                'name' => 'Administrador Principal',
                'password' => Hash::make('Admin2025!'),
                'email_verified_at' => now(),
            ]
        );

        // Usuario de Gestion de Inventario
        User::firstOrCreate(
            ['email' => 'inventario@panelstock.com.ar'],
            [
                'name' => 'Gestor de Inventario',
                'password' => Hash::make('Inventario2025!'),
                'email_verified_at' => now(),
            ]
        );

        // Usuario Vendedor
        User::firstOrCreate(
            ['email' => 'ventas@panelstock.com.ar'],
            [
                'name' => 'Vendedor Principal',
                'password' => Hash::make('Ventas2025!'),
                'email_verified_at' => now(),
            ]
        );

        // Usuario de Deposito
        User::firstOrCreate(
            ['email' => 'deposito@panelstock.com.ar'],
            [
                'name' => 'Encargado de Deposito',
                'password' => Hash::make('Deposito2025!'),
                'email_verified_at' => now(),
            ]
        );

        // Usuario de Prueba (desarrollo)
        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Usuario de Prueba',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        // Usuario Local Formosa
        User::firstOrCreate(
            ['email' => 'formosa@panelstock.com.ar'],
            [
                'name' => 'Sucursal Formosa',
                'password' => Hash::make('Formosa2025!'),
                'email_verified_at' => now(),
            ]
        );
    }
}

