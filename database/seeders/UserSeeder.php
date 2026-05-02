<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@lactopos.com',
            'password' => Hash::make('admin123'),
            'role_id' => 1,
            'is_active' => true,
        ]);
        User::create([
            'name' => 'Vendedor Demo',
            'email' => 'vendedor@lactopos.com',
            'password' => Hash::make('vendedor123'),
            'role_id' => 2,
            'is_active' => true,
        ]);
    }
}
