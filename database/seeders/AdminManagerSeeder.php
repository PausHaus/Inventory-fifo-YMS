<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminManagerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Admin User
        User::create([
            'name' => 'Administrator',
            'username' => 'admin',
            'email' => 'admin@yakinsukses.com',
            'role' => 'admin',
            'password' => Hash::make('admin123'),
            'email_verified_at' => now(),
        ]);

        // Create Manager User
        User::create([
            'name' => 'Manager Inventory',
            'username' => 'manager',
            'email' => 'manager@yms.com', 
            'role' => 'manager',
            'password' => Hash::make('manager123'),
            'email_verified_at' => now(),
        ]);

        // Create sales User (optional)
        User::create([
            'name' => 'Salse yms',
            'username' => 'sales',
            'email' => 'sales@yms.com',
            'role' => 'sales',
            'password' => Hash::make('sales123'),
            'email_verified_at' => now(),
        ]);

        $this->command->info('✅ Admin, Manager, dan Supervisor berhasil dibuat!');
        $this->command->info('📋 Detail Login:');
        $this->command->info('   👤 Admin - Username: admin, Password: admin123');
        $this->command->info('   👤 Manager - Username: manager, Password: manager123');
        $this->command->info('   👤 sales - Username: sales, Password: sales123');
    }
}