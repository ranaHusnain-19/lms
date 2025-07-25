<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\App;

class RealtorWelcomeNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $user;
    public $plainPassword;

    public function __construct($user, $plainPassword)
    {
        $this->user = $user;
        $this->plainPassword = $plainPassword;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $loginUrl = App::environment('production')
            ? 'https://repbond.com/login'
            : 'http://127.0.0.1:8000/login';

        return (new MailMessage)
            ->subject('🎉 Welcome to RepBond LMS')
            ->markdown('emails.realtor-welcome', [
                'name' => $this->user->name,
                'email' => $this->user->email,
                'password' => $this->plainPassword,
                'loginUrl' => $loginUrl,
            ]);
    }
}
