<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Notifications\ResetPasswordApiNotification;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'uuid',
        'name',
        'email',
        'password',
        'phone',
        'is_subscribed',
        'account_type',
        'role_id'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
  

public function sendPasswordResetNotification($token)
{
    $this->notify(new ResetPasswordApiNotification($token));
}

public function ads()
{
    return $this->hasMany(Ad::class);
}

public function payments()
{
    return $this->hasMany(Payment::class);
}

public function comments()
{
    return $this->hasMany(Comment::class);
}
/*
public function favorites()
{
    return $this->belongsToMany(Ad::class, 'favorites')->withTimestamps();
}
*/
public function favorites()
{
    return $this->belongsToMany(Ad::class, 'favorites')
                ->using(\App\Models\Favorite::class)
                ->withPivot('uuid')
                ->withTimestamps();
}

public function role()
{
    return $this->belongsTo(Role::class);
}
public function adReactions() {
    return $this->hasMany(AdReaction::class);
}

public function subscription()
{
    return $this->hasOne(Subscription::class);
}
public function Report()
{
    return $this->hasMany(Report::class);
}

    public function following()
    {
        return $this->belongsToMany(User::class, 'follows', 'follower_id', 'followed_id');
    }

   
    public function followers()
    {
        return $this->belongsToMany(User::class, 'follows', 'followed_id', 'follower_id');
    }
}
