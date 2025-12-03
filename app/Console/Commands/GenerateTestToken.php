<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Str;

class GenerateTestToken extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:generate-test-token {email?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate a test token for a user';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');
        
        if ($email) {
            $user = User::where('email', $email)->first();
        } else {
            $user = User::where('role', 'lender')->first();
        }
        
        if (!$user) {
            $this->error('No user found');
            return 1;
        }
        
        $user->test_token = Str::random(32);
        $user->save();
        
        $this->info('Test token generated for user ' . $user->email . ': ' . $user->test_token);
        return 0;
    }
}