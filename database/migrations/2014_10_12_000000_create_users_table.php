<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('users')) {
            DB::statement("
                CREATE TABLE `users` (
                    `id_user` BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
                    `user_name` VARCHAR(55) NULL DEFAULT NULL COLLATE 'utf8mb4_unicode_ci',
                    `user_email` VARCHAR(55) NULL DEFAULT NULL COLLATE 'utf8mb4_unicode_ci',
                    `user_password` VARCHAR(255) NULL DEFAULT NULL COLLATE 'utf8mb4_unicode_ci',
                    `user_role` INT(11) NULL DEFAULT NULL,
                    `user_id_warehouse` INT(11) NULL DEFAULT NULL,
                    `user_created_by` INT(11) NULL DEFAULT NULL,
                    `user_created_at` DATETIME NULL DEFAULT NULL,
                    PRIMARY KEY (`id_user`) USING BTREE,
                    UNIQUE INDEX `users_email_unique` (`user_email`) USING BTREE
                )
                COLLATE='utf8mb4_unicode_ci'
                ENGINE=InnoDB;
            ");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
