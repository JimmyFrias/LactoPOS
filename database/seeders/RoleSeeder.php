<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    public function run()
    {
        Role::create([
            'name' => 'Administrador',
            'slug' => 'admin',
            'description' => 'Acceso completo al sistema',
        ]);
        Role::create([
            'name' => 'Vendedor',
            'slug' => 'seller',
            'description' => 'Acceso a ventas, inventario y reabastecimiento',
        ]);
    }
}
