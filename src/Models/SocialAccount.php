<?php

namespace Fanzly\SocialManager\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;

class SocialAccount extends Model
{
    protected $fillable = ['user_id','provider_key','account_type','provider_account_id','name','username','avatar','access_token','refresh_token','expires_at','scopes','metadata','status'];
    protected $casts = ['expires_at' => 'datetime', 'scopes' => 'array', 'metadata' => 'array'];

    public function posts() { return $this->hasMany(SocialPost::class, 'social_account_id'); }
    public function logs() { return $this->morphMany(SocialActivityLog::class, 'loggable'); }

    public function setAccessTokenAttribute(?string $value): void { $this->attributes['access_token'] = $value ? Crypt::encryptString($value) : null; }
    public function getAccessTokenAttribute(?string $value): ?string { return $this->decryptNullable($value); }
    public function setRefreshTokenAttribute(?string $value): void { $this->attributes['refresh_token'] = $value ? Crypt::encryptString($value) : null; }
    public function getRefreshTokenAttribute(?string $value): ?string { return $this->decryptNullable($value); }

    protected function decryptNullable(?string $value): ?string
    {
        if (!$value) return null;
        try { return Crypt::decryptString($value); } catch (\Throwable) { return $value; }
    }

    public function isExpired(int $graceSeconds = 300): bool
    {
        return $this->expires_at !== null && $this->expires_at->lte(now()->addSeconds($graceSeconds));
    }

    public function displayName(): string
    {
        return $this->name ?: ($this->username ?: Str::title($this->provider_key));
    }
}
