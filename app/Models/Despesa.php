<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Despesa extends Model
{
    /** @use HasFactory<\Database\Factories\DespesaFactory> */
    use HasFactory, SoftDeletes;

     protected $fillable = [
        'codigo_despesa',
        'motivo_despesa',
        'comprovativo_despesa',
        'valor_despesa',

        'colaborador_id',
        'loja_id',


        'inserted_by',
        'updated_by',
        'deleted_by'
    ];

      public function colaborador()
        {
            return $this->belongsTo(Colaborador::class);
        }

        public function loja(){
            return $this->belongsTo(Loja::class);
        }
    public function insertedBy()
    {
        return $this->belongsTo(User::class, 'inserted_by');
    }
    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
    public function deletedBy()
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }


    public static function boot(){
        parent::boot();
        static::creating(function($despesa){

        // Garantir que loja_id está definido
        if(!$despesa->loja_id){
            throw new \Exception("Loja não definida para gerar cédigo de despesa.");
        }

        //Busca a loja
        // $loja = Loja::find($despesa->loja_id);

        // if(!$loja){
        //     throw new \Exception("Loja não encontrada para gerar codigo.");
        // }

        //Gerar hash curto de 4 caracteres
        $hash = strtoupper(substr(md5(uniqid()), 0,4));
        //Criar codigo final
        // $despesa->codigo_despesa = "{$loja->cod_loja}-{$hash}";
        $despesa->codigo_despesa = $hash;


        // Contar despesas existentes
        // $total = $loja->despesas()->count() + 1;

        // Gerar código final
        // $despesa->codigo_despesa = $loja->codigo_loja . '-' . $total;
        });
    }


}
