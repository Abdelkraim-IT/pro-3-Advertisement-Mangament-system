<?php
namespace App\Services\Payment\DTO;

class PaymentState {
    public ?string $otp = null;
    public ?string $transactionId = null;
    public $paymentModel = null;

    public function __construct(public array $inputData, public int $userId) {}
}