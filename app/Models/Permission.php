<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    use HasFactory;

     // Defina a relação com as roles
     public function roles()
     {
         return $this->belongsToMany(Role::class, 'role_permission');
     }
}
