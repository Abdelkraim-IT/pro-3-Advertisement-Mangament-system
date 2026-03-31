<?php

namespace App\Providers;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use App\Services\Payment\Contracts\PaymentProviderInterface;
use App\Services\Payment\Providers\SyriatelCashProvider;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
 
    
    public function register() {
        $this->app->bind(PaymentProviderInterface::class, function ($app) {
            // حالياً سنثبتها على سيريتل كاش لتبسيط التجربة
            return new SyriatelCashProvider();
        });
    }

    /**
     * Bootstrap any application services.
     */
   

public function boot()
{
    if (config('app.env') === 'local') {
        URL::forceRootUrl(config('app.url'));
    }
}
}
