<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SubscriptionExpiredNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
   public function via($notifiable)
{
    return ['database'];
}

public function toDatabase($notifiable)
{
    return [
        'title'   => 'انتهى اشتراكك',
        'message' => 'لقد انتهت مدة اشتراكك. الرجاء التجديد للاستمرار.',
        'url'     => url('/subscribe')
    ];
}


}
