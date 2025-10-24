<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Auth;

class AuthStatusCommand extends Command
{
    protected $signature = 'auth:status';
    protected $description = 'Check current authentication status';

    public function handle()
    {
        if (Auth::check()) {
            $user = Auth::user();
            $this->info("✓ Currently logged in as:");
            $this->info("Name: {$user->name}");
            $this->info("Username: {$user->username}");
            $this->info("Role: {$user->role}");
            $this->info("Email: {$user->email}");
        } else {
            $this->info("✗ No user currently logged in");
        }

        return Command::SUCCESS;
    }
}