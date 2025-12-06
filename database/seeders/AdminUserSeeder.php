<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        if (!User::where('user_email', 'admin@test.ro')->exists()) {
            User::create([
                'user_name' => 'Admin',
                'user_email' => 'admin@test.ro',
                'user_password' => Hash::make('admin@test.ro'),
            ]);
            $this->command->info('User admin@test.ro created successfully.');
        }
    }
}
