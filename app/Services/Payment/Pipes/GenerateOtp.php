<?php
namespace App\Services\Payment\Pipes;
use Closure;

class GenerateOtp {
    public function handle($state, Closure $next) {
        $state->otp = rand(100000, 999999);
        return $next($state);
    }
}