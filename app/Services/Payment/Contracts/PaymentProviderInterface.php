<?php
namespace App\Services\Payment\Contracts;

interface PaymentProviderInterface {
    public function process(int $amount, string $phone): string;
}