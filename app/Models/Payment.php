<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;
     protected $fillable = [
        'uuid', 'method', 'amount', 'transaction_id', 'otp',
         'user_id', 'ad_id', 'subscription_id','phone'
    ];

    

     public function user() {
        return $this->belongsTo(User::class);
    }

    public function ad() {
        return $this->belongsTo(Ad::class);
    }

    public function subscription() {
        return $this->belongsTo(Subscription::class);
    }
}
