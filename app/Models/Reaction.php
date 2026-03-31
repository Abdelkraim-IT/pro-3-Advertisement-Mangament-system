<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reaction extends Model
{
    use HasFactory;

         protected $fillable = [
        'user_id', 'ad_id', 'uuid','type'
    ];
    
    public function user()
{
    return $this->belongsTo(User::class);
}
}
