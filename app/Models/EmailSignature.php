<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Schema;

class EmailSignature extends Model
{
    protected $fillable = [
        'email',
        'name',
        'position',
        'smtp_username',
        'smtp_password',
        'is_active',
    ];

    protected $hidden = ['smtp_password'];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function setSmtpPasswordAttribute($value)
    {
        $this->attributes['smtp_password'] = $value === null || $value === ''
            ? null
            : Crypt::encryptString($value);
    }

    public function getSmtpPasswordAttribute($value)
    {
        return $value ? Crypt::decryptString($value) : null;
    }

    public static function forAddress($email)
    {
        $email = strtolower(trim((string) $email));

        if (Schema::hasTable('email_signatures')) {
            $profile = static::where('email', $email)->first();
            if ($profile) {
                return $profile->is_active ? $profile : null;
            }
        }

        $defaults = config('email-signatures.profiles', []);
        if (!isset($defaults[$email])) {
            return null;
        }

        return new static(array_merge($defaults[$email], [
            'email' => $email,
            'is_active' => true,
        ]));
    }

    public static function forSending()
    {
        if (Schema::hasTable('email_signatures')) {
            return static::where('is_active', true)->orderBy('name')->get();
        }

        $profiles = [];
        foreach (config('email-signatures.profiles', []) as $email => $profile) {
            $profiles[] = new static(array_merge($profile, [
                'email' => $email,
                'is_active' => true,
            ]));
        }

        return collect($profiles);
    }
}
