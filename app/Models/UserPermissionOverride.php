<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserPermissionOverride extends Model
{
    protected $table = 'user_permission_overrides';
    protected $primaryKey = 'id_upo';
    public $timestamps = false;

    protected $fillable = [
        'upo_id_user',
        'upo_id_permission',
        'upo_granted'
    ];

    public function permission()
    {
        return $this->belongsTo(Permission::class, 'upo_id_permission', 'id_permission');
    }
}
