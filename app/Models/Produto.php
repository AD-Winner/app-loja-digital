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


    public function colaborador(){
        return $this->belongsTo(Colaborador::class);
    }
    public function loja(){
        return $this->belongsTo(Loja::class);
    }


     public static function boot(){
        parent::boot();
        static::creating(function($produto){

        // Garantir que loja_id está definido
        if(!$produto->loja_id){
            throw new \Exception("Loja não definida para gerar cédigo de produto.");
        }

        // Contar produtos da loja
        $total = Produto::where('loja_id', $produto->loja_id)->count() + 1;
        // Gerar código P001, P002, etc.
        $produto->cod_produto = 'P' . str_pad($total, 3, '0', STR_PAD_LEFT);


        //Busca a loja
        // $loja = Loja::find($despesa->loja_id);

        // if(!$loja){
        //     throw new \Exception("Loja não encontrada para gerar codigo.");
        // }

        //Gerar hash curto de 4 caracteres
        // $hash = strtoupper(substr(md5(uniqid()), 0,4));
        //Criar codigo final
        // $despesa->codigo_despesa = "{$loja->cod_loja}-{$hash}";
        // $produto->codigo_despesa = $hash;


        // Contar despesas existentes
        // $total = $loja->despesas()->count() + 1;

        // Gerar código final
        // $despesa->codigo_despesa = $loja->codigo_loja . '-' . $total;
        });
    }

}
