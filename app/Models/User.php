<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'USERS';
    protected $primaryKey = 'USER_NAME';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['USER_NAME', 'NAME', 'EMAIL', 'PASSWORD'];
    public $timestamps = false;

    public function getAuthIdentifierName()
    {
        return 'USER_NAME';
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
