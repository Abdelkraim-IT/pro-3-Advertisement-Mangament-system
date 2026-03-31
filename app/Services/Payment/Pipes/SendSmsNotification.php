<?php
namespace App\Services\Payment\Pipes;
use Illuminate\Support\Facades\Mail;
use Closure;

class SendSmsNotification {
    public function handle($state, Closure $next) {
        Mail::raw("OTP: {$state->otp}", function($m) { 
            $m->to("test@example.com")->subject("Payment"); 
        });
        return $next($state);
    }
}