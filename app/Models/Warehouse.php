<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Warehouse extends Model
{
    protected $table = 'warehouses';
    protected $primaryKey = 'id_warehouse';
    public $timestamps = false;

    protected $fillable = [
        'warehouse_name',
        'warehouse_nume_firma',
        'warehouse_cui_firma',
        'warehouse_user_responsabil',
        'warehouse_created_at',
        'warehouse_status'
    ];

    // Relationship: Warehouse has a responsible user
    public function responsibleUser()
    {
        return $this->belongsTo(User::class, 'warehouse_user_responsabil', 'id_user');
    }
}
