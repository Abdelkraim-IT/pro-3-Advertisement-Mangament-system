<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\DatabaseMessage;

class AdPublished extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    protected $ad;

    public function __construct($ad)
    {
        $this->ad = $ad;
    }

    public function via($notifiable)
    {
        return ['database']; 
    }

    /*public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('تم نشر إعلانك!')
            ->line('تم نشر إعلانك: ' . $this->ad->title)
            ->action('عرض الإعلان', url('/ads/' . $this->ad->id))
            ->line('شكراً لاستخدامك موقعنا!');
    }*/

    public function toDatabase($notifiable)
    {
        return [
            'title' => 'تم نشر إعلانك',
            'body' => $this->ad->title,
            'ad_id' => $this->ad->id,
        ];
    }
}


