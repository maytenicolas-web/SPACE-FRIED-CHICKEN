<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Carga los datos iniciales del sistema.
     *
     * Es idempotente: se puede ejecutar varias veces sin duplicar registros.
     */
    public function run(): void
    {
        $this->call([
            ProductoSeeder::class,
        ]);

        // Cuentas demo. La contraseña se restablece a "password" en cada
        // ejecución para que el sistema sea fácil de demostrar.
        $usuarios = [
            [
                'name' => 'Administrador',
                'email' => 'admin@spacefriedchicken.com',
                'rol' => 'Administrador',
            ],
            [
                'name' => 'Vendedor',
                'email' => 'vendedor@spacefriedchicken.com',
                'rol' => 'Vendedor',
            ],
        ];

        foreach ($usuarios as $usuario) {
            User::updateOrCreate(
                ['email' => $usuario['email']],
                [
                    'name' => $usuario['name'],
                    'rol' => $usuario['rol'],
                    'password' => 'password',
                ]
            );
        }
    }
}
