<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;


class CreateUsersCommand extends Command
{
    protected $signature = 'create:users';
    protected $description = 'Create admin, manager, and sales users';

    public function handle()
    {
        $this->info('Creating users...');

        // Create Admin
        $userAdmin = User::firstOrCreate([
            'username' => 'admin'
        ], [
            'name' => 'Administrator',
            'email' => 'admin@inventory.com',
            'password' => bcrypt('admin123'),
            'role' => 'admin'
        ]);
        $this->info('✓ Admin created (Username: admin, Password: admin123)');

        // Create Manager
        $userManager = User::firstOrCreate([
            'username' => 'manager'
        ], [
            'name' => 'Manager Inventory',
            'email' => 'manager@inventory.com',
            'password' => bcrypt('manager123'),
            'role' => 'manager'
        ]);
        $this->info('✓ Manager created (Username: manager, Password: manager123)');

        // Create Sales
        $userSales = User::firstOrCreate([
            'username' => 'sales'
        ], [
            'name' => 'Sales Staff',
            'email' => 'sales@inventory.com',
            'password' => bcrypt('sales123'),
            'role' => 'sales'
        ]);
        $this->info('✓ Sales created (Username: sales, Password: sales123)');

        $this->info("\n=== Summary ===");
        $this->info("Available accounts:");
        $this->info("1. Admin - Username: admin, Password: admin123");
        $this->info("2. Manager - Username: manager, Password: manager123");
        $this->info("3. Sales - Username: sales, Password: sales123");
        $this->info("\nAll accounts are ready to use!");

        return Command::SUCCESS;
    }
}