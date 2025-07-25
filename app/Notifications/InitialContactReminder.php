<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\App;
use Carbon\Carbon;

class InitialContactReminder extends Notification implements ShouldQueue
{
    use Queueable;

    public $lead;
    public $appointmentTime;
    public $loginUrl;
    public $realtorName;

    public function __construct($lead)
    {
        $this->lead = $lead;
        $this->appointmentTime = Carbon::parse($this->lead->appoint_time)
            ->timezone('America/New_York')
            ->format('M j, Y g:i A');
        $this->loginUrl = App::environment('production') 
            ? 'https://repbond.com/login' 
            : 'http://127.0.0.1:8000/login';

        $this->realtorName = $this->lead->realtor->name ?? 'Realtor';
    }

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('🔔 Initial Contact Report Reminder')
            ->markdown('emails.initial-contact-reminder', [
                'lead' => $this->lead,
                'appointmentTime' => $this->appointmentTime,
                'loginUrl' => $this->loginUrl,
                'realtorName' => $this->realtorName,
            ]);
    }

    public function toArray($notifiable)
    {
        return [
            'lead_id' => $this->lead->id,
            'lead_name' => $this->lead->name,
            'lead_type' => $this->lead->lead_type,
            'message' => 'Initial contact report reminder for lead: ' . $this->lead->name,
            'action_url' => '/leads/' . $this->lead->id . '/reports/create',
        ];
    }
}