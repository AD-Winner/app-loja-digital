<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoColaborador extends Model
{
    /** @use HasFactory<\Database\Factories\TipoColaboradorFactory> */
    use HasFactory;

    protected $fillable = [
        'tipo',
    ];



    //Relacionamento com a tabela de colaborador
    public function colaboradors()
    {
        return $this->hasMany(Colaborador::class, 'tipo_id');
    }

    
}
