<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class AdReaction extends Model
{
    protected $fillable = ['user_id', 'ad_id', 'liked'];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function ad() {
        return $this->belongsTo(Ad::class);
    }
}

