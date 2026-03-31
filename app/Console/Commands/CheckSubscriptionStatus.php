<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Subscription;
use App\Notifications\SubscriptionExpiredNotification;
class CheckSubscriptionStatus extends Command
{
  
     
    protected $signature = 'app:check-subscription-status';


    protected $description = 'Command description';

  
public function handle()
{
    $today = now()->toDateString();

    $subscriptions = Subscription::where('end_date', '<', $today)
        ->where('is_active', true)
        ->get();

    foreach ($subscriptions as $subscription) {
        
        $subscription->update(['is_active' => false]);

      
        $subscription->user->update(['is_subscribed' => false]);

        
        $subscription->user->notify(new SubscriptionExpiredNotification());
    }
}
}
