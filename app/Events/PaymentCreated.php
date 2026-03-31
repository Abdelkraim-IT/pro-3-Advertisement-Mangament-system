<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

// app/Events/PaymentCreated.php

class PaymentCreated
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    // تعريف المتغير ليكون متاحاً للمستمعين
    public function __construct(public $paymentState) 
    {
        // هنا استقبلنا الـ DTO أو الـ Model
    }

    // إذا أردت بث الحدث مباشرة للمتصفح (Real-time)
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('admin-notifications'),
        ];
    }
}
