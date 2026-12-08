<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;


Class Cliente extends Authenticatable{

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

    protected function casts(): array
    {
        return[
            'senha_cliente' => 'hashed',
        ];
    }

    // Informa qual campo guarda a senha do cliente
    public function getAuthPasswordName(): string
    {
        return 'senha_cliente';
    }

    // Busca a senha do cliente
    public function getAuthPassword()
    {
        return $this->senha_cliente;
    }

    // Mostra os depoimentos relacionados ao cliente
    // Relacionameto um CLIENTE pertence a muitos DEPOIMENTOS
    // hasMany = muitos
    public function ClienteDepoimento(){
        return $this->hasMany(Depoimento::class, 
        'id_cliente', 
        'id_cliente'
    );
    }
}