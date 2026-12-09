<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Agendamento extends Model
{

    protected $table = 'tbl_agendamento';
    protected $primaryKey = 'id_agendamento';

    public const CREATED_AT = 'data_criacao_agendamento';
    public const UPDATED_AT = 'data_atualizacao_agendamento';

    protected $fillable = [
        'id_cliente',
        'id_servico',
        'id_horario',
        'data_agendamento',
        'id_especialista',
        'id_sala',
        'observacao_agendamento',
        'lembrar_avaliacao_agendamento',
        'qtd_dispensas_avaliacao_agendamento',
        'status_agendamento'
    ];

    public function cliente(){
        return $this->belongsTo(Cliente::class, 'id_cliente', 'id_cliente');
    }
     public function servico(){
        return $this->belongsTo(Servico::class, 'id_servico', 'id_servico');
    }
     public function horario(){
        return $this->belongsTo(Cliente::class, 'id_horario', 'id_horario');
    }
    public function detalhes(){
        return $this->belongsTo(Servico::class, 'id_servico', 'id_servico');
    }
    public function depoimentos(){
        return $this->hasOne(Depoimento::class, 'id_agendamento', 'id_agendamento');
    }
}

