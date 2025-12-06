<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Modules and Actions
        $modules = [
            'Utilizatori',
            'Produse',
            'Comenzi',
            'Integrari',
            'Coduri postale',
            'Inbound'
        ];

        $actions = [
            'Vizualizare',
            'Creare',
            'Editare',
            'Stergere'
        ];

        $warehouseId = 1;

        // Clear existing permissions for this warehouse/modules to avoid duplicates if re-running?
        // Or just use insertOrIgnore / upsert.
        // The user asked to "add again", implying a fresh start or update.
        // Let's truncate to be safe as per "add again" usually implies a reset in this context, 
        // but truncating might break existing role links. 
        // Better to use insertIgnore or check existence.
        
        // However, the user provided CREATE TABLE statements, suggesting they might have dropped tables.
        // But I shouldn't drop tables in a seeder.
        // I will just insert the permissions.

        foreach ($modules as $module) {
            foreach ($actions as $action) {
                DB::table('permissions')->updateOrInsert(
                    [
                        'permission_module' => $module,
                        'permission_action' => $action,
                    ],
                    [
                        'permission_id_warehouse' => $warehouseId,
                        'permission_description' => "Permite {$action} pentru modulul {$module}",
                        'permission_category' => 'General'
                    ]
                );
            }
        }
    }
}
