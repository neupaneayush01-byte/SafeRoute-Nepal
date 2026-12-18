<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SafeRouteEmailVerificationNotification extends Notification
{
    use Queueable;

    protected string $verificationUrl;
    protected string $verificationCode;

    public function __construct(string $verificationUrl, string $verificationCode)
    {
        $this->verificationUrl = $verificationUrl;
        $this->verificationCode = $verificationCode;
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Verify Your Email - SafeRoute Nepal')
            ->view('emails.email-verification', [
                'user' => $notifiable,
                'verificationUrl' => $this->verificationUrl,
                'verificationCode' => $this->verificationCode,
                'expiryMinutes' => 10,
                'logoUrl' => asset('Images/SafeRouteNepal_logo.png'),
            ]);
    }
}
