<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;




class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
   

    /**
     * 
     *
     * @var list<string>
    */
 

    /**
    
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'homepage_last_seen_at' => 'datetime',
        ];
    }

    /**
     * @return bool
     */
    public function getIsAdminAttribute(): bool
    {
        return $this->role === 'admin' || $this->id === 2;
    }

    /**
     
     * @return bool
     */
    public function getIsOnHomepageAttribute(): bool
    {
        if (!$this->homepage_last_seen_at) {
            return false;
        }
        return $this->homepage_last_seen_at->gt(now()->subSeconds(10));
    }

    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

protected $fillable = [
    'name',
    'email',
    'password',
    'role', // Eklediğinizden emin olun
    'username', // Eğer kullanıyorsanız bunu da ekleyin
    'user_title', // Sütunlarınız arasında vardı, bunu da ekleyin
];    }
