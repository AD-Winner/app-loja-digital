<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Colaborador extends Model
{
    /** @use HasFactory<\Database\Factories\ColaboradorFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'sigla',
        'denominacao',
        'contacto',
        'email',
        'logo',
        'nif',
        'is_active',
        'observacao',

        'tipo_id', //Empresa ou Individual

        'regiao_id',
        'sector_id',

        'inserted_by',
        'updated_by',
        'deleted_by'
    ];


    //Relacionamento com a tabela de tipo de colaborador
    public function tipo()
    {
        return $this->belongsTo(TipoColaborador::class, 'tipo_id');
    }

    //Permite a um colaborador ter muitas lojas
    public function lojas()
    {
        return $this->hasMany(Loja::class);
    }

    // Relacionamento com tabela regiao

    public function regiao(){
        return $this->belongsTo(Regiao::class, 'regiao_id');
    }

    public function sector(){
        return $this->belongsTo(Sector::class, 'sector_id');
    }


    //Relacionamento com a tabela de auditoria de usuario que inseriu o colaborador
    public function insertedBy()
    {
        return $this->belongsTo(User::class, 'inserted_by');
    }

    //Relacionamento com a tabela de auditoria de usuario que atualizou o colaborador
    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    //Relacionamento com a tabela de auditoria de usuario que  deletou o colaborador
    public function deletedBy()
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }


}
