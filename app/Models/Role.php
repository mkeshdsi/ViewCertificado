<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', // Adicione o campo name aqui
        'permissions', // Certifique-se de incluir todos os campos necessários
    ];

     // Defina a relação com as permissões
     public function permissions()
     {
         return $this->belongsToMany(Permission::class, 'role_permission');
     }
}
