<?php
namespace Fanzly\SocialManager\Services\RateLimit;
use Fanzly\SocialManager\Models\SocialRateLimit;
use RuntimeException;
class SocialRateLimiter { public function hit(string $providerKey, string $bucket='publish', int $limit=60, int $windowMinutes=60): void { $row=SocialRateLimit::query()->firstOrCreate(['provider_key'=>$providerKey,'bucket'=>$bucket],['limit'=>$limit,'used'=>0,'resets_at'=>now()->addMinutes($windowMinutes)]); if(!$row->resets_at || $row->resets_at->isPast()){ $row->update(['used'=>0,'limit'=>$limit,'resets_at'=>now()->addMinutes($windowMinutes)]); $row->refresh(); } if($row->used >= $row->limit) throw new RuntimeException("Rate limit exceeded for {$providerKey}/{$bucket}; resets at {$row->resets_at}"); $row->increment('used'); } }
