<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Produto extends Model
{
    /** @use HasFactory<\Database\Factories\ProdutoFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'cod_produto',
        'nome_produto',
        'descricao_produto',
        'preco_produto',

        'colaborador_id',
        'loja_id',
        

        'inserted_by',
        'updated_by',
        'deleted_by'
    ];
}
