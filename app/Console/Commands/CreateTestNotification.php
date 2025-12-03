<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class CreateTestNotification extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:create-test-notification';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a test notification for the first user';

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
        
        $notification = \App\Models\Notification::create([
            'user_id' => $user->id,
            'title' => 'Test Notification',
            'message' => 'This is a test notification created for testing purposes',
            'type' => 'info',
            'icon' => 'fa-info-circle',
            'is_read' => false
        ]);
        
        $this->info('Notification created successfully for user: ' . $user->name);
        $this->info('Notification ID: ' . $notification->id);
        
        return 0;
    }
}
