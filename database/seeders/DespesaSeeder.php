<?php

namespace Database\Seeders;

use App\Models\Despesa;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Ramsey\Uuid\Type\Decimal;

class DespesaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
   // Criar 5 despesas para loja 2
        Despesa::factory()->count(5)->create([
            'codigo_depesa' => rand(100, 999),
            'motivo_despesa' => 'Teste Motivo despesas',
            'compravativo_despesa' => 'Teste Comprovativo despesas',
            'valor_despesa' => rand(1000, 5000),
            'loja_id' => 2,
            'colaborador_id' => 12,
            'inserted_by' => 19,
        ]);

    }
}
