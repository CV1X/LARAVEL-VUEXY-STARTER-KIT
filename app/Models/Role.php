<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $table = 'user_roles';
    protected $primaryKey = 'id_role';
    public $timestamps = false; // Custom timestamps handled manually or not at all

    protected $fillable = [
        'role_id_warehouse',
        'role_name',
        'role_is_default',
        'role_created_by',
        'role_created_at'
    ];

    // Relationship: Role has many Permissions through RolePermissions
    public function permissions()
    {
        return $this->belongsToMany(
            Permission::class,
            'role_permissions',
            'rp_id_role',      // Foreign key on pivot table related to parent model
            'rp_id_permission' // Foreign key on pivot table related to related model
        )->withPivot('id_rp');
    }

    public function users()
    {
        return $this->hasMany(User::class, 'user_role', 'id_role');
    }
}
