<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\App;
use Carbon\Carbon;

class WeeklyFollowupReminder extends Notification implements ShouldQueue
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
        $appointmentTime = Carbon::parse($this->lead->appoint_time)
            ->timezone('America/New_York')
            ->format('M j, Y g:i A');

        $loginUrl = App::environment('production') 
            ? 'https://repbond.com/login' 
            : 'http://127.0.0.1:8000/login';

        $realtorName = $this->lead->realtor->name ?? 'Realtor';

        return (new MailMessage)
            ->subject('📅 Weekly Follow-up Report Reminder')
            ->markdown('emails.weekly-followup-reminder', [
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
            'message' => 'Weekly follow-up report reminder for lead: ' . $this->lead->name,
            'action_url' => '/leads/' . $this->lead->id . '/reports/create',
        ];
    }
}
