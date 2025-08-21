<?php

namespace App\Console\Commands;

use App\Models\Tenant;
use App\Models\User;
use App\Notifications\RentExpiryNotification;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class CheckExpiringRents extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    // protected $signature = 'app:check-expiring-rents';
    protected $signature = 'rent:check-expiry';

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
        Log::info('Starting rent expiry check');
        
        $tenants = Tenant::where('rent_expiry_date', '<=', now()->addDays(30))// Ensure relationship exists
                    ->get();

        if($tenants->isEmpty()) {
            Log::warning('No tenants found with expiring rent');
        }

        foreach ($tenants as $tenant) {
            Log::info("Processing tenant: {$tenant->id}");
            try {
                $tenant->notify(new RentExpiryNotification($tenant, 30, null));
                Log::info("Notification sent to tenant {$tenant->id}");
            } catch (\Exception $e) {
                Log::error("Failed to notify tenant {$tenant->id}: ".$e->getMessage());
            }
            // Notify landlord
            if ($tenant->user) {
                try {
                    $tenant->user->notify(new RentExpiryNotification($tenant, 30, $tenant->user));
                    Log::info("Notification sent to landlord for tenant {$tenant->id}");
                } catch (\Exception $e) {
                    Log::error("Failed to notify landlord for tenant {$tenant->id}: " . $e->getMessage());
                }
            } else {
                Log::warning("No landlord found for tenant {$tenant->id}");
            }
        }
    }
}
