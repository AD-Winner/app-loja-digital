<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        // Criar permissões se não existirem
        Permission::firstOrCreate(['name' => 'utilizador.ver']);
        Permission::firstOrCreate(['name' => 'utilizador.criar']);
        Permission::firstOrCreate(['name' => 'utilizador.editar']);
        Permission::firstOrCreate(['name' => 'utilizador.apagar']);
        Permission::firstOrCreate(['name' => 'utilizador.imprimir']);

        // Obter o role manager
        $manager = Role::firstOrCreate(['name' => 'manager']);
        $owner   = Role::firstOrCreate(['name' => 'owner']);
        // Adicionar apenas o que falta
        // if (!$manager->hasPermissionTo('utilizador.editar')) {
        //     $manager->givePermissionTo('utilizador.editar');
        // }
          // Permissões do MANAGER
        $manager->syncPermissions([
            'utilizador.ver',
            'utilizador.criar',
            'utilizador.editar',   // <-- AQUI DÁS PERMISSÃO AO MANAGER
            'utilizador.apagar',
        ]);

        // Permissões do OWNER (tudo)
        $owner->syncPermissions(Permission::all());

        // Podes adicionar outras permissões sem apagar as antigas
        // $manager->givePermissionTo(['utilizador.ver', 'utilizador.criar']);
    }
}
