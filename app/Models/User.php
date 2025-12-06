<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Traits\HasPermissions;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasPermissions;

    // Custom Table Mapping
    protected $table = 'users';
    protected $primaryKey = 'id_user';

    // Custom Timestamps
    const CREATED_AT = 'user_created_at';
    const UPDATED_AT = null;

    protected $fillable = [
        'user_name',
        'user_email',
        'user_password',
        'user_role',
        'user_id_warehouse',
        'user_created_by',
    ];

    protected $hidden = [
        'user_password',
        'remember_token',
    ];

    // Auth Overrides
    public function getAuthPassword()
    {
        return $this->user_password;
    }

    public function getEmailForPasswordReset()
    {
        return $this->user_email;
    }

    public function role()
    {
        return $this->belongsTo(Role::class, 'user_role', 'id_role');
    }
}
