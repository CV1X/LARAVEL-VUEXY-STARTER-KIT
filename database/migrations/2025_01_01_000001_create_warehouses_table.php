<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('warehouses')) {
            Schema::create('warehouses', function (Blueprint $table) {
                $table->integer('id_warehouse')->autoIncrement();
                $table->string('warehouse_name', 50)->nullable();
                $table->string('warehouse_nume_firma', 50)->nullable();
                $table->string('warehouse_cui_firma', 50)->nullable();
                $table->integer('warehouse_user_responsabil')->nullable();
                $table->dateTime('warehouse_created_at')->nullable();
                
                $table->index('id_warehouse');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('warehouses');
    }
};
