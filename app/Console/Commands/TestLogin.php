<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class TestLogin extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:test-login';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate login URL for testing';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $user = \App\Models\User::first();
        
        if (!$user) {
            $this->error('No users found in the database');
            return 1;
        }
        
        // Generate a temporary login URL
        $token = \Illuminate\Support\Str::random(40);
        \Illuminate\Support\Facades\Cache::put('test-login-' . $token, $user->id, 300); // 5 minutes expiry
        
        $loginUrl = url('/test-login/' . $token);
        
        $this->info('Test login URL (valid for 5 minutes):');
        $this->line($loginUrl);
        
        return 0;
    }
}
