<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Notification;
use App\Notifications\TestSmsNotification;

class TestSmsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sms:test';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
{
    $number = '+233546399552'; // Replace with your test number
    $message = 'Test SMS from Hostel System';
    
    try {
        Notification::route('twilio', $number)
            ->notify(new TestSmsNotification($message));
        
        $this->info("SMS sent to $number");
    } catch (\Exception $e) {
        $this->error("Failed: ".$e->getMessage());
    }
}
}
