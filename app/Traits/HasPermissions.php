<?php

namespace App\Traits;

use App\Models\Role;
use App\Models\Permission;
use App\Models\UserPermissionOverride;

trait HasPermissions
{
    // Relationship: User belongs to a Role
    public function role()
    {
        return $this->belongsTo(Role::class, 'user_role', 'id_role');
    }

    // Relationship: User has many Permission Overrides
    public function permissionOverrides()
    {
        return $this->hasMany(UserPermissionOverride::class, 'upo_id_user', 'id_user');
    }

    /**
     * Check if the user has a specific permission.
     * 
     * Logic:
     * 1. Check for direct override (Grant or Deny).
     * 2. If no override, check Role permissions.
     * 
     * @param string $module
     * @param string $action
     * @return bool
     */
    public function hasPermissionTo($module, $action)
    {
        // 1. Find the permission ID
        $permission = Permission::where('permission_module', $module)
                                ->where('permission_action', $action)
                                ->first();

        if (!$permission) {
            return false; // Permission doesn't exist in DB
        }

        // 2. Check for Overrides
        $override = $this->permissionOverrides()
                         ->where('upo_id_permission', $permission->id_permission)
                         ->first();

        if ($override) {
            return (bool) $override->upo_granted; // Return the override value (true/false)
        }

        // 3. Check Role Permissions
        if ($this->role) {
            return $this->role->permissions()
                        ->where('permissions.id_permission', $permission->id_permission)
                        ->exists();
        }

        return false;
    }

    /**
     * Check if user has a specific role by name.
     */
    public function hasRole($roleName)
    {
        return $this->role && $this->role->role_name === $roleName;
    }
}
