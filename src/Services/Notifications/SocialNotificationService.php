<?php
namespace Fanzly\SocialManager\Services\Notifications;
use Fanzly\SocialManager\Models\SocialNotification;
class SocialNotificationService { public function create(?int $userId, string $type, string $title, ?string $body=null, array $data=[]): SocialNotification { return SocialNotification::query()->create(['user_id'=>$userId,'type'=>$type,'title'=>$title,'body'=>$body,'data'=>$data]); } }
