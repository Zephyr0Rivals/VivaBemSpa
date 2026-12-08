<?php

namespace App\Models;

// Classe do Laravel que permite autenticar um usuário
use Illuminate\Foundation\Auth\User as Authenticatable;

// Trait do Sanctum que permite gerar e gerenciar tokes de API
use Laravel\Sanctum\HasApiTokens;
use Override;

class Cliente extends Authenticatable
{
    
 // 1- AUTENTIFICAÇÃO COM LARAVEL SANCTUM

 // o HasApiTokens permite que o cliente gere tokens de acesso.
 // Esses tokes serão utilizados pelo aplicativo para acessar as 
 // rotas protegidas pela API.

 // Exemplo: $cliente->createToken('app-casa-barista')

 use HasApiTokens;

    protected $table = 'tbl_cliente';

    protected $primaryKey = 'id_cliente';

    public const CREATED_AT = 'data_criacao_cliente';
    public const UPDATED_AT = 'data_atualizacao_cliente';

    protected $fillable = [
        'nome_cliente',
        'email_cliente',
        'senha_cliente',
        'telefone_cliente',
        'foto_cliente',
        'genero_cliente',
    ];

    /* O hidden impede que determinados campos sejam exibidos
    quando o Model for convertido em Json ou array.
    A senha não deve ser enviada ao aplicativo.
    */

    protected $hidden = [
        'senha_cliente', // Esconde a senha por segurança
    ];

    /*O casts permite definir como determinados atributos serão tratados pelo Laravel.
    A oção de 'hashed' aplica automaticamente um hash à senha quando um novo valor é atribuído pelo Eloquent.
    Isso protege a senha armazenada no banco de dados.*/

    protected function casts(): array
    {
        return[
            'senha_cliente' => 'hashed',
        ];
    }

 
    public function getAuthPassword(): string
    {
        return $this->senha_cliente;
    }




    public function depoimentos()
    {
        return $this->hasMany(Depoimento::class, 'id_cliente', 'id_cliente');
    }
    public function favoritos(){
        return $this->hasMany(
            Favoritos::class, 
            'id_cliente', 
            'id_cliente'
        );
    }
    public function agendamentos(){
        return $this->hasMany(Agendamento::class, 'id_horario', 'id_horario');
    }
}

