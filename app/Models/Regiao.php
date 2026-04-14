<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Regiao extends Model
{
    /** @use HasFactory<\Database\Factories\RegiaoFactory> */
    use HasFactory;

    protected $fillable = [
        'cod_regiao',
        'regiao',
        'provincia',
        'observacao'
    ];

    //Permite a uma regiao ter muitos sectores
    public function sectors()
    {
        return $this->hasMany(Sector::class);
    }
    //Permite a uma regiao ter muitas lojas
    public function lojas()
    {
        return $this->hasMany(Loja::class);
    }

    public function colaboradores (){
        return $this->hasMany(Colaborador::class);
    }
}
