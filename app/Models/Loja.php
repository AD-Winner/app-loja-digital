<?php

namespace App\Models;

use App\Models\Colaborador;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Loja extends Model
{
    /** @use HasFactory<\Database\Factories\LojaFactory> */
    use HasFactory, SoftDeletes;
    protected   $fillable = [
        'cod_loja',
        'descricao_loja',
        'bairro_loja',
        'tel_loja',
        'is_active',

        'colaborador_id',
        'gerente_id',
        'tipo_id',

        'regiao_id',
        'sector_id',

        'inserted_by',
        'updated_by',
        'deleted_by'
    ];



    public  static function gerarCodigoLoja( $regiao_id, $sector_id, $colaborador_id){
        //Buscar .codigos reais por regiao, sector e colaborador
        $regiao = Regiao::find($regiao_id)->cod_regiao;
        $sector = Sector::find($sector_id)->cod_sector;

        //2. Contar quantas lojas existe do colaborador por id de colaborador
        $countLojas = Loja::where('colaborador_id', $colaborador_id)->count() + 1; // +1 para o próximo código
        //3. Sequencia de 2 dígitos para o número da loja
        $sequencia = str_pad($countLojas, 2, '0', STR_PAD_LEFT); //01, 02, ..., 10, 11, ...
        //4. Gerar o código da loja final no formato REGIAO-SECTOR-SEQUENCIA
        $prefixo = $regiao . $sector; //0111
        $sufixo = $colaborador_id . $sequencia; //101, 102, ...

        return $prefixo . '-' . $sufixo; // Exemplo: 0111-101

    }

    public function produtos(){
        return $this->hasMany(Produto::class);
    }

        public function colaborador()
        {
            return $this->belongsTo(Colaborador::class);
        }

        public function gerente()
        {
            return $this->belongsTo(User::class, 'gerente_id');
        }

        public function despesas(){
            return $this->hasMany(Despesa::class);
        }
    public function regiao()
    {
        return $this->belongsTo(Regiao::class);
    }

    public function sector()
    {
        return $this->belongsTo(Sector::class);
    }

    /** Auditoria */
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

    public function tipo()
    {
        return $this->belongsTo(TipoLoja::class, 'tipo_id');
    }
}
