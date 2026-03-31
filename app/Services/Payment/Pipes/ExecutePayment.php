<?php
namespace App\Services\Payment\Pipes;
use App\Services\Payment\Contracts\PaymentProviderInterface;
use App\Models\Payment;
use Illuminate\Support\Str;
use Closure;

class ExecutePayment {
    public function __construct(protected PaymentProviderInterface $provider) {}

    public function handle($state, Closure $next) {
        $state->transactionId = $this->provider->process($state->inputData['amount'], $state->inputData['phone']);
        
        $state->paymentModel = Payment::create([
            'uuid' => Str::uuid(),
            'method' => $state->inputData['method'],
            'amount' => $state->inputData['amount'],
            'phone' => $state->inputData['phone'],
            'transaction_id' => $state->transactionId,
            'otp' => $state->otp,
            'user_id' => $state->userId,
        ]);
        return $next($state);
    }
}