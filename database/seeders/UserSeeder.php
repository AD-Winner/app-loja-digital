<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
          #-- Criação de utilizador desenvolvidor --#
         $dev= User::create([
            'name' => 'Dev',
            'email' => 'sadmin@loja.app',
            'email_verified_at' => now(),
            'password' =>  Hash::make('123456789'),
        ]);

        #-- Criação de utilizador administrador --#
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@loja.app',
            'email_verified_at' => now(),
            'password' =>  Hash::make('123456789'),
        ]);

        ##-- Designar Perfil para utilizador desenvolvedor
        $dev->assignRole('super_admin');
        ##-- Designar Perfil para utilizador Administrador
        $admin->assignRole('super_admin');
    }
}
