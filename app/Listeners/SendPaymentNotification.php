<?php

namespace App\Listeners;

use App\Events\PaymentCreated; // تأكد من الاسم الصحيح
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Mail; // ضروري جداً

class SendPaymentNotification implements ShouldQueue 
{
    public function handle(PaymentCreated $event)
    {
        // الوصول للبيانات عبر $event->paymentState
        $otp = $event->paymentState->otp;

        Mail::raw("Your OTP is: {$otp}", function ($message) {
            $message->to("user@example.com")->subject("Payment Verification");
        });
    }
}
