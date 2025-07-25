<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\App;
use Carbon\Carbon;

class LeadUnassignedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $lead;

    public function __construct($lead)
    {
        $this->lead = $lead;
    }

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        $appointmentTime = $this->lead->appoint_time
            ? Carbon::parse($this->lead->appoint_time)->timezone('America/New_York')->format('M j, Y g:i A')
            : 'Not scheduled';

        $loginUrl = App::environment('production') 
            ? 'https://repbond.com/login' 
            : 'http://127.0.0.1:8000/login';

          // 👇 This ensures the realtor receiving the email sees their own name
            $realtorName = $notifiable->name ?? 'Realtor';

        return (new MailMessage)
            ->subject('❌ Lead Unassigned from You')
            ->markdown('emails.lead-unassigned', [
                'lead' => $this->lead,
                'appointmentTime' => $appointmentTime,
                'loginUrl' => $loginUrl,
                'realtorName' => $realtorName,
            ]);
    }

    public function toArray($notifiable)
    {
        return [
            'lead_id' => $this->lead->id,
            'lead_name' => $this->lead->name,
            'lead_type' => $this->lead->lead_type,
            'message' => 'Lead unassigned: ' . $this->lead->name,
        ];
    }
}
