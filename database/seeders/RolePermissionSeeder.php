<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;



class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        // Lista de permissões
        $permissions = [

             // Regiao
            'Regiao.criar',
            'Regiao.editar',
            'Regiao.apagar',
            'Regiao.ver',
            'Regiao.imprimir',

            // Sector
            'sector.criar',
            'sector.editar',
            'sector.apagar',
            'sector.ver',
            'sector.imprimir',

            // Produtos
            'produto.criar',
            'produto.editar',
            'produto.apagar',
            'produto.ver',
            'produto.imprimir',

            // Vendas
            'venda.criar',
            'venda.editar',
            'venda.apagar',
            'venda.ver',
            'venda.imprimir',

            // Utilizadores
            'utilizador.criar',
            'utilizador.editar',
            'utilizador.apagar',
            'utilizador.ver',
            'utilizador.imprimir',

            // Loja
            'loja.criar',
            'loja.editar',
            'loja.apagar',
            'loja.ver',
            'loja.imprimir',

            // Cliente
            'cliente.criar',
            'cliente.editar',
            'cliente.apagar',
            'cliente.ver',
            'cliente.imprimir',


            // Relatórios
            'relatorio.ver',

            // Geral
            'criar',
            'editar',
            'apagar',
            'ver',
            'imprirmir',

        ];

             // Criar permissões
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Criar roles
        $superAdmin = Role::firstOrCreate(['name' => 'super_admin']); //Super 
        $owner      = Role::firstOrCreate(['name' => 'owner']);
        $manager    = Role::firstOrCreate(['name' => 'manager']);
        $seller     = Role::firstOrCreate(['name' => 'seller']);

        // Atribuir permissões
        $superAdmin->givePermissionTo(Permission::all());

        $owner->givePermissionTo([
            'produto.criar', 'produto.editar', 'produto.apagar', 'produto.ver',
            'venda.criar', 'venda.editar', 'venda.apagar', 'venda.ver',
            'utilizador.criar', 'utilizador.editar', 'utilizador.ver',
            'loja.editar', 'loja.ver',
            'relatorio.ver',
        ]);
            $manager->givePermissionTo([
            'produto.criar', 'produto.editar', 'produto.ver',
            'venda.criar', 'venda.editar', 'venda.ver',
            'utilizador.ver',
            'loja.ver',
            'relatorio.ver',
        ]);

        $seller->givePermissionTo([
            'venda.criar',
            'venda.ver',
            'produto.ver',
        ]);



    }
}
