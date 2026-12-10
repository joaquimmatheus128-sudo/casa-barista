<?php

namespace App\Models;

use illuminate\Database\Eloquent\Model;

// Classe do Laravel que permite autenticar um usuário
use Illuminate\Foundation\Auth\User as Authenticable;

// Trait do Sanctum que permite gerar e gerenciar tokens de API
use Laravel\Sanctum\HasApiTokens;

Class Cliente extends Authenticable {
    /*1 - AUTENTICAÇÃO COM LARAVEL SANCTUM
    O HasApiTokens permite que o cliente gere tokens de acesso.
    Esses tokens serão utilizados pelo aplicativo para acessar
    as rotas protegidas da API.

    Exemplo: $cliente->createToken('app-casa-barista')
    */

    use HasApiTokens;
    protected $table = 'tbl_cliente';
    protected $primaryKey = 'id_cliente';
    public $timestamps = true;

    const CREATED_AT = 'data_criacao_cliente';
    const UPDATED_AT = 'data_atualizacao_cliente';

    protected $fillable = [
        'nome_cliente',
        'email_cliente',
        'senha_cliente',
        'foto_cliente',
        'status_cliente',
    ];

    protected $hidden = [
        'senha_cliente',
    ];

    /*O casts permite definir atributos que serão tratados pelo Laravel */
    protected function casts(): array
    {
        return [
            'senha_cliente' => 'hashed',
        ];
    }

    public function getAuthPassword()
    {
        return $this->senha_cliente;
    }

    // Relacionameto um CLIENTE pertence a muitos DEPOIMENTOS
    // hasMany = muitos
    public function ClienteDepoimento(){
        return $this->hasMany(
            Depoimento::class, 
            'id_cliente', 
            'id_cliente');
    }
    
}