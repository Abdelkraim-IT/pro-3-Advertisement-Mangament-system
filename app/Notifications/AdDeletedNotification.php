<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class AdDeletedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $adTitle;

    public function __construct($ad)
    {
        $this->adTitle = $ad->title;
    }

  
    public function via($notifiable)
    {
        return ['database'];
    }

   
    public function toArray($notifiable)
    {
        return [
            'message' => "تم حذف إعلانك '{$this->adTitle}' بسبب انتهاء مدته وعدم الدفع.",
            'ad_title' => $this->adTitle,
        ];
    }
}
