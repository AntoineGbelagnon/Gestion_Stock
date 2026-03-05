<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TwoFactorAuthentication extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'otp_code',
        'email_verified_at',
        'phone_verified_at',
        'phone_number',
        'authenticator_app_secret',
        'backup_codes',
        'otp_expires_at',
        'attempts',
        'is_enabled',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'phone_verified_at' => 'datetime',
        'otp_expires_at' => 'datetime',
        'is_enabled' => 'boolean',
    ];

    /**
     * Get the user that owns this two-factor authentication.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
