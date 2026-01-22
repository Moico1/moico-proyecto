<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Crea un admin por defecto si no existe
        $email = 'admin@lotraigo.bo';
        $user = User::where('email', $email)->first();
        if (!$user) {
            User::create([
                'name' => 'Administrador',
                'email' => $email,
                'password' => Hash::make('Admin123!'),
                'is_admin' => true,
            ]);
        } else {
            if (!$user->is_admin) {
                $user->is_admin = true;
                $user->save();
            }
        }
    }
}
