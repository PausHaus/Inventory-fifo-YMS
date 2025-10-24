<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Auth;

class LogoutCommand extends Command
{
    protected $signature = 'auth:logout';
    protected $description = 'Logout current user';

    public function handle()
    {
        if (Auth::check()) {
            $user = Auth::user();
            Auth::logout();
            $this->info("✓ Successfully logged out from: {$user->name}");
        } else {
            $this->info("✗ No user currently logged in");
        }

        return Command::SUCCESS;
    }
}