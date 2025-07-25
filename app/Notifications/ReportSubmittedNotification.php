<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\App;
use Carbon\Carbon;

class ReportSubmittedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $lead;
    public $report;

    public function __construct($lead, $report)
    {
        $this->lead = $lead;
        $this->report = $report;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $realtorName = $this->report->realtor->name ?? 'Realtor';
        $contactTime = Carbon::parse($this->report->contact_date_time)
            ->timezone('America/New_York')
            ->format('M j, Y g:i A');

        $loginUrl = App::environment('production') 
            ? 'https://repbond.com/login' 
            : 'http://127.0.0.1:8000/login';

        return (new MailMessage)
            ->subject('📩 Report Submitted by ' . $realtorName)
            ->markdown('emails.report-submitted', [
                'lead' => $this->lead,
                'report' => $this->report,
                'realtorName' => $realtorName,
                'contactTime' => $contactTime,
                'loginUrl' => $loginUrl,
            ]);
    }
}
