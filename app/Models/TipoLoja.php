<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoLoja extends Model
{
    /** @use HasFactory<\Database\Factories\TipoLojaFactory> */
    use HasFactory;

    protected $fillable = [
        'tipo',
    ];


    public function lojas()
    {
        return $this->hasMany(Loja::class);
    }

    
}
