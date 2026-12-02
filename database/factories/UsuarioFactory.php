<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Define explicitamente a tabela correta no banco de dados
    protected $table = 'usuarios';

    // Define a chave primária personalizada
    protected $primaryKey = 'id_usuario';

    // Campos permitidos para salvamento em massa
    protected $fillable = [
        'nome_usuario',
        'email_usuario',
        'telefone_usuario',
        'matricula_usuario',
        'senha_usuario',
        'tipo_usuario',
        'status_usuario',
        'id_adm_cadastro',
        'data_cadastro',
        'avatar', // Adicione aqui se já tiver criado a coluna na base de dados
    ];

    // Ocultar o campo de senha em arrays/JSON
    protected $hidden = [
        'senha_usuario',
    ];

    // Informa ao Laravel que a senha usa a coluna customizada 'senha_usuario'
    public function getAuthPassword()
    {
        return $this->senha_usuario;
    }
}