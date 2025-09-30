<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SendOTPNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public string $otp;

    public function __construct(string $otp)
    {
        $this->otp = $otp;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
    return ['mail']; //  'database' email + enregistrement dans la base
    }


    public function delay(object $notifiable)
    {
    return now()->addSeconds(5);
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
        ->subject('Votre code OTP')
        ->view('emails.otp-html', [
            'otp' => $this->otp,
            'user' => $notifiable,
    ]);
    }



    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {

        return [
        'otp_preview' => substr($this->otp, 0, 3) . '***',
        'message' => 'Un code OTP vous a été envoyé.',
        ];

    }
}