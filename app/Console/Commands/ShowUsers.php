<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class ShowUsers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:show-users';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Show all users in the database';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $users = \App\Models\User::all();
        
        if ($users->isEmpty()) {
            $this->info('No users found in the database');
            return 0;
        }
        
        $this->info('Users in database:');
        foreach ($users as $user) {
            $this->line('ID: ' . $user->id . ' | Name: ' . $user->name . ' | Email: ' . $user->email . ' | Role: ' . $user->role);
        }
        
        return 0;
    }
}
