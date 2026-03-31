<?php
namespace App\Services\Payment\Providers;

use App\Services\Payment\Contracts\PaymentProviderInterface;

class SyriatelCashProvider implements PaymentProviderInterface {
    public function process($amount, $phone): string {
        return "SY-" . rand(1000, 9999); // هنا تضع كود الـ API مستقبلاً
    }
}