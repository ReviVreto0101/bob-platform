<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use Cartalyst\Sentinel\Laravel\Facades\Sentinel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Relations\HasMany;

use Cartalyst\Sentinel\Users\EloquentUser;


class User extends EloquentUser
{
    use HasApiTokens, HasFactory, Notifiable;


    const DEACTIVE = 0;
    const ACTIVE = 1;

    /**
     * The attributes that are mass assign
     * able.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'full_name',
        'password',
        'provider_id',
        'provider_type',
        'provider_token',
        'phone',
        'address',
        'status',
        'temporary_password',
        'id_card_path'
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
        'password' => 'hashed',
    ];

    public function role()
    {
        return $this->belongsToMany(Role::class, 'role_users', 'user_id', 'role_id');
    }


    public function businesses()
{
    return $this->belongsToMany(Business::class, 'business_users', 'user_id', 'business_id')->withPivot('permissions','role');
}


    public function beaches()
    {
        return $this->belongsToMany(Beach::class, 'business_users', 'user_id', 'beach_id');
    }
    
    public function favorites(): HasMany
    {
        return $this->hasMany(Favorite::class);
    }
}
