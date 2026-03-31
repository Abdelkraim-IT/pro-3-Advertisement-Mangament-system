<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Ad;
use Carbon\Carbon;
use App\Notifications\AdDeletedNotification;

class DeleteExpiredAds extends Command
{
    protected $signature = 'ads:delete-expired';
    protected $description = 'Delete ads that expired and are not paid or subscribed';

    public function handle()
    {
        $ads = Ad::where('expires_at', '<=', now())
            ->where('is_paid', false)
            ->get();

        foreach ($ads as $ad) {
           
            $ad->user->notify(new AdDeletedNotification($ad));

           
            $ad->delete();
        }

        $this->info("Deleted {$ads->count()} expired ads and notified users.");
    }
}

