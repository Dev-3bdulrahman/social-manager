<?php
namespace Fanzly\SocialManager\Services\Media;
use Fanzly\SocialManager\Models\SocialMediaItem;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
class MediaLibraryService {
 public function store(UploadedFile $file, ?int $userId=null, ?int $workspaceId=null, array $tags=[]): SocialMediaItem { $disk=config('social-manager.media_disk','public'); $dir=trim(config('social-manager.media_path','social-manager'),'/'); $path=$file->storeAs($dir.'/'.date('Y/m'), Str::uuid().'.'.$file->getClientOriginalExtension(), $disk); [$width,$height]=$this->dimensions($file); return SocialMediaItem::query()->create(['user_id'=>$userId,'social_workspace_id'=>$workspaceId,'disk'=>$disk,'path'=>$path,'original_name'=>$file->getClientOriginalName(),'mime_type'=>$file->getMimeType(),'size'=>$file->getSize()?:0,'width'=>$width,'height'=>$height,'type'=>str_starts_with((string)$file->getMimeType(),'image/')?'image':(str_starts_with((string)$file->getMimeType(),'video/')?'video':'file'),'tags'=>$tags,'variants'=>[]]); }
 public function url(SocialMediaItem $item): string { return Storage::disk($item->disk)->url($item->path); }
 private function dimensions(UploadedFile $file): array { if(!str_starts_with((string)$file->getMimeType(),'image/')) return [null,null]; try{$info=getimagesize($file->getRealPath()); return [$info[0]??null,$info[1]??null];}catch(\Throwable){return [null,null];} }
}
