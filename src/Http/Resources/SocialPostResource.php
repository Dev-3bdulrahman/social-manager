<?php

namespace Fanzly\SocialManager\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SocialPostResource extends JsonResource
{
    public function toArray($request): array
    {
        return ['id'=>$this->id,'provider_key'=>$this->provider_key,'status'=>$this->status,'caption'=>$this->caption,'scheduled_at'=>$this->scheduled_at,'published_at'=>$this->published_at,'metrics'=>$this->whenLoaded('metrics')];
    }
}
