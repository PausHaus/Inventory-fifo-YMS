<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;

class CreateUser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'user:create {name} {username} {email} {role} {password}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new user';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $user = User::create([
            'name' => $this->argument('name'),
            'username' => $this->argument('username'),
            'email' => $this->argument('email'),
            'role' => $this->argument('role'),
            'password' => bcrypt($this->argument('password')),
        ]);

        $this->info('User created successfully!');
        $this->info('ID: ' . $user->id);
        $this->info('Name: ' . $user->name);
        $this->info('Username: ' . $user->username);
        $this->info('Email: ' . $user->email);
        $this->info('Role: ' . $user->role);
    }
}
