<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Permissions Table
        if (!Schema::hasTable('permissions')) {
            Schema::create('permissions', function (Blueprint $table) {
                $table->integer('id_permission')->autoIncrement();
                $table->string('permission_module', 50)->nullable(); // e.g., 'products', 'orders'
                $table->string('permission_action', 50)->nullable(); // e.g., 'create', 'read', 'update', 'delete'
                $table->string('permission_description', 255)->nullable();
                $table->string('permission_category', 50)->nullable(); // e.g., 'General', 'System'
                
                $table->unique(['permission_module', 'permission_action'], 'unique_permission');
            });
        }

        // 2. Roles Table
        if (!Schema::hasTable('user_roles')) {
            Schema::create('user_roles', function (Blueprint $table) {
                $table->integer('id_role')->autoIncrement();
                $table->integer('role_id_warehouse')->nullable();
                $table->string('role_name', 50)->nullable();
                $table->boolean('role_is_default')->default(0);
                $table->integer('role_created_by')->nullable();
                $table->dateTime('role_created_at')->nullable();
            });
        }

        // 3. Role Permissions (Pivot)
        if (!Schema::hasTable('role_permissions')) {
            Schema::create('role_permissions', function (Blueprint $table) {
                $table->integer('id_rp')->autoIncrement();
                $table->integer('rp_id_role');
                $table->integer('rp_id_permission');
                
                $table->unique(['rp_id_role', 'rp_id_permission'], 'unique_role_permission');
                
                // Optional: Add Foreign Keys if you want strict integrity
                // $table->foreign('rp_id_role')->references('id_role')->on('user_roles')->onDelete('cascade');
                // $table->foreign('rp_id_permission')->references('id_permission')->on('permissions')->onDelete('cascade');
            });
        }

        // 4. User Permission Overrides
        if (!Schema::hasTable('user_permission_overrides')) {
            Schema::create('user_permission_overrides', function (Blueprint $table) {
                $table->integer('id_upo')->autoIncrement();
                $table->integer('upo_id_user'); // Links to users.id_user
                $table->integer('upo_id_permission'); // Links to permissions.id_permission
                $table->boolean('upo_granted'); // 1 = Allow, 0 = Deny (Override)
                
                $table->unique(['upo_id_user', 'upo_id_permission'], 'unique_user_permission');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('user_permission_overrides');
        Schema::dropIfExists('role_permissions');
        Schema::dropIfExists('user_roles');
        Schema::dropIfExists('permissions');
    }
};
