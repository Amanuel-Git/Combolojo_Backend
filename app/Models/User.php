<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'phone_number',
        'phone_country_code',
        'phone_country_iso',
        'phone_verified_at',
        'role',
        'otp_code',
        'otp_expires_at',
        'otp_attempts',
        'otp_last_attempt_at',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'phone_verified_at' => 'datetime',
        'otp_expires_at' => 'datetime',
        'otp_last_attempt_at' => 'datetime',
    ];

    public function canAttemptOTP()
    {
        if ($this->otp_attempts < 5) {
            return true;
        }

        if (! $this->otp_last_attempt_at) {
            return true;
        }

        if ($this->otp_last_attempt_at->diffInMinutes(now()) >= 30) {
            $this->otp_attempts = 0;
            $this->save();
            return true;
        }

        return false;
    }

    public function hasValidOTP()
    {
        return $this->otp_code && $this->otp_expires_at && $this->otp_expires_at->isFuture();
    }

    public function incrementOTPAttempts()
    {
        $this->otp_attempts = $this->otp_attempts + 1;
        $this->otp_last_attempt_at = now();
        $this->save();
    }

    public function clearOTP()
    {
        $this->otp_code = null;
        $this->otp_expires_at = null;
        $this->otp_attempts = 0;
        $this->otp_last_attempt_at = null;
        $this->save();
    }

    public function isProfileComplete()
    {
        return ! empty($this->name) && ! empty($this->password);
    }

    public function isUser()
    {
        return $this->role === 'user' || $this->role === null;
    }

    public function isOwner()
    {
        return $this->role === 'owner';
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isPhoneVerified()
    {
        return !is_null($this->phone_verified_at);
    }

    public function isEmailVerified()
    {
        return ! is_null($this->email_verified_at);
    }
}