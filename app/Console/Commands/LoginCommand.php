<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class LoginCommand extends Command
{
    protected $signature = 'login:user {username}';
    protected $description = 'Login as specific user';

    public function handle()
    {
        $username = $this->argument('username');
        
        $user = User::where('username', $username)->first();
        
        if (!$user) {
            $this->error("User dengan username '{$username}' tidak ditemukan");
            
            $this->info("Available users:");
            $users = User::select('username', 'name', 'role')->get();
            foreach ($users as $u) {
                $this->info("- Username: {$u->username} | Name: {$u->name} | Role: {$u->role}");
            }
            return Command::FAILURE;
        }

        Auth::login($user);
        
        $this->info("✓ Berhasil login sebagai: {$user->name}");
        $this->info("Username: {$user->username}");
        $this->info("Role: {$user->role}");
        $this->info("Email: {$user->email}");

        return Command::SUCCESS;
    }
}