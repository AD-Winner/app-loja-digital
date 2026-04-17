<?php

namespace Database\Seeders;

use App\Models\Produto;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use function Laravel\Prompts\text;

class ProdutoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        fake()->unique(true);
        Produto::factory()->count(5)->create([
            // 'cod_produto' => fake()->unique()->numberBetween(100, 999),
            'cod_produto' => strtoupper(substr(md5(uniqid()), 0, 4)),
            'nome_produto' => fake()->words(2, true),
            'descricao_produto' => fake()->sentence(5),
            'preco_produto' => fake()->numberBetween(1000, 9999),
            'loja_id' => 2,
            'colaborador_id' => 12,
            'inserted_by' => 19,
            ]);
    }
}
