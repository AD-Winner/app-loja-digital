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
        'compravativo_despesa',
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
            return $this->belongsTo(Colaborador::class);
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



}
