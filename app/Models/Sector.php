<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sector extends Model
{
    /** @use HasFactory<\Database\Factories\SectorFactory> */
    use HasFactory;
    protected $fillable = [
        'cod_sector',
        'sector',
        'observacao',
        'regiao_id'
    ];

    //Permite a um sector ter muitas lojas
    public function lojas()
    {
        return $this->hasMany(Loja::class);
    }

    //Relacionamento com a tabela de regiao
    public function regiao()
    {
        return $this->belongsTo(Regiao::class);
    }

    public function colaboradores(){
        return $this->hasMany(Colaborador::class);
    }

}
