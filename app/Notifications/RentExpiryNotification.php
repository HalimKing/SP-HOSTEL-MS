<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Aloha\Twilio\Messages\TwilioMessage;
use Carbon\Carbon;

class RentExpiryNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $tenant;
    public $daysRemaining;
    public $landlord;

    public function __construct($tenant, $daysRemaining, $landlord)
    {
        $this->tenant = $tenant;
        $this->daysRemaining = $daysRemaining;
        $this->landlord = $landlord;
    }

    public function via($notifiable)
    {
        // Base channels
        $channels = ['database', 'mail'];
        
        // Add SMS if enabled and credentials exist
        if ($this->shouldSendSms($notifiable)) {
            $channels[] = 'twilio';
        }
        
        return $channels;
    }

    protected function shouldSendSms($notifiable)
    {
        // Handle anonymous notifications (direct routes)
        if ($notifiable instanceof \Illuminate\Notifications\AnonymousNotifiable) {
            return config('services.twilio.sid') && 
                   config('services.twilio.token') &&
                   config('services.twilio.from');
        }

        // Original logic for User model
        $smsEnabled = $notifiable->is_tenant 
            ? ($notifiable->receives_sms ?? false)
            : ($notifiable->is_landlord && ($notifiable->receives_sms_alerts ?? false));

        return $smsEnabled && config('services.twilio.sid');
    }

    public function toMail($notifiable)
    {
        $mail = (new MailMessage)
            ->from(config('mail.from.address'), config('mail.from.name'));

        // Safely format the expiry date
        $expiryDate = $this->getFormattedExpiryDate();

        if ($this->landlord) {
            return $mail->subject("Tenant Rent Expiry Notice - {$this->tenant->room->name}")
                ->line("Tenant: {$this->tenant->name}")
                ->line("Room: {$this->tenant->room->name}")
                ->line("Rent expires in: {$this->daysRemaining} days")
                ->line("Expiry Date: {$expiryDate}")
                ->action('View Tenant Details', route('tenants.show', $this->tenant->id));
        }

        return $mail->subject("Rent Expiry Reminder - {$this->tenant->room->name}")
            ->greeting("Hello {$this->tenant->name},")
            ->line("This is a reminder that your rent for {$this->tenant->room->name} will expire in {$this->daysRemaining} days.")
            ->line("Current due amount: {$this->tenant->price}")
            ->line("Please renew before the due date to avoid any service interruptions.")
            ->action('Renew Rent', route('tenant.pay_rent'))
            ->line('If you have any questions, please contact your landlord.')
            ->line('Thank you for using our service!')
            ->salutation('Thank you, '.config('app.name'));
    }

    /**
     * Safely format the expiry date to handle various data types
     */
    protected function getFormattedExpiryDate()
    {
        if (!$this->tenant->rent_expiry_date) {
            return 'Not set';
        }

        try {
            // If it's already a Carbon instance
            if ($this->tenant->rent_expiry_date instanceof \Carbon\Carbon) {
                return $this->tenant->rent_expiry_date->format('d-m-Y');
            }
            
            // If it's a string, convert to Carbon first
            if (is_string($this->tenant->rent_expiry_date)) {
                return Carbon::parse($this->tenant->rent_expiry_date)->format('d-m-Y');
            }
            
            // Fallback - convert to string and try to parse
            return Carbon::parse((string) $this->tenant->rent_expiry_date)->format('d-m-Y');
            
        } catch (\Exception $e) {
            // If all parsing fails, return the raw value
            return (string) $this->tenant->rent_expiry_date;
        }
    }

    // public function toTwilio($notifiable)
    // {
    //     if ($this->landlord) {
    //         return (new TwilioMessage())
    //             ->content("Rent Alert: {$this->tenant->name}'s rent for {$this->tenant->room->name} expires in {$this->daysRemaining} days. Contact: {$this->tenant->phone}");
    //     }

    //     return (new TwilioMessage())
    //         ->content("Rent Reminder: Your rent for {$this->tenant->room->name} expires in {$this->daysRemaining} days. Renew: ".route('tenant.pay_rent'));
    // }

    public function toArray($notifiable)
    {
        $notificationData = [
            'type' => 'rent_expiry',
            'days_remaining' => $this->daysRemaining,
            'tenant_id' => $this->tenant->id,
            'tenant_name' => $this->tenant->name,
        ];

        if ($this->landlord) {
            $notificationData['view_url'] = route('tenants.show', $this->tenant->id);
            $notificationData['message'] = "Tenant rent expiry alert";
        } else {
            $notificationData['message'] = "Your rent expiry reminder";
            $notificationData['view_url'] = route('tenant.pay_rent');
        }

        return $notificationData;
    }
}