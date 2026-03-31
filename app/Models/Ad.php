<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ad extends Model
{
    use HasFactory;
       protected $fillable = [
        'uuid',
        'title',
        'price',
        'rating',
        'images',
        'description',
        'video_path',
        'user_id',
        'categories_id',
        'is_paid',
        'expires_at'
        
    ];

    public function user()
{
    return $this->belongsTo(User::class);
}

public function category()
{
    return $this->belongsTo(Category::class ,'categories_id');
}

public function payments()
{
    return $this->hasMany(Payment::class);
}
public function images()
{
    return $this->hasMany(Image::class);
}

public function comments()
{
    return $this->hasMany(Comment::class);
}

public function favoritedBy()
{
    return $this->belongsToMany(User::class, 'favorites')->withTimestamps();
}

public function reactions()
{
    return $this->hasMany(AdReaction::class);
}
public function AdReaction()
{
    return $this->hasMany(AdReaction::class);
}
public function ratings()
{
    return $this->hasMany(AdRating::class , 'ad_id');
}

public function averageRating()
{
    return $this->ratings()->avg('rating');
}

}
