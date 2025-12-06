<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    protected $table = 'permissions';
    protected $primaryKey = 'id_permission';
    public $timestamps = false;

    protected $fillable = [
        'permission_module',
        'permission_action',
        'permission_description',
        'permission_category'
    ];
}
