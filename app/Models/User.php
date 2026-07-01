<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;


class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'departamento',
        'phone_number',
        'usertype',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // Relação com as roles
    public function roles()
    {
        return $this->belongsToMany(Role::class, 'role_user');
    }

    /**
     * Acessa todas as permissões do usuário através dos papéis.
     */
    public function permissions()
    {
        // Adiciona o relacionamento de muitas permissões para o usuário
        return $this->belongsToMany(Permission::class, 'role_permission')
                    ->withTimestamps();  // Para garantir que o relacionamento use timestamps, se necessário
    }

    /**
     * Verifica se o usuário possui uma permissão específica.
     */
    public function hasPermission($permissionName)
    {
        return $this->roles() // Relacionamento de muitos para muitos entre User e Role
            ->join('role_permission', 'roles.id', '=', 'role_permission.role_id') // Join entre Role e Role_Permission
            ->join('permissions', 'role_permission.permission_id', '=', 'permissions.id') // Join entre Role_Permission e Permissions
            ->where('permissions.name', $permissionName) // Verifica se o nome da permissão corresponde
            ->exists(); // Verifica se a permissão existe para o usuário
    }
}
