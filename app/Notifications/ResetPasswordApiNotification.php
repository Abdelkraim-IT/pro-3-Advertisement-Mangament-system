<?php
namespace App\Notifications;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class ResetPasswordOtpNotification extends Notification
{
    public $otp;

    public function __construct($otp)
    {
        $this->otp = $otp;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Reset Password Code')
            ->line("Use the code below to reset your password:")
            ->line("🔑 Code: {$this->otp}")
            ->line("This code will expire in 10 minutes.")
            ->line('If you didn\'t request a password reset, please ignore this message.');
    }
}

