<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class CheckUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::select('id', 'name', 'username', 'role', 'email')->get();
        
        $this->command->info('📋 DAFTAR USER YANG ADA:');
        $this->command->info('========================');
        
        foreach ($users as $user) {
            $this->command->info("ID: {$user->id} | Nama: {$user->name} | Username: {$user->username} | Role: {$user->role} | Email: {$user->email}");
        }
        
        $this->command->info('========================');
        $this->command->info("Total User: " . $users->count());
    }
}