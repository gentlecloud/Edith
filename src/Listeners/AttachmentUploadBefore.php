<?php
namespace Edith\Admin\Listeners;

use Edith\Admin\Events\AttachmentUploadBefore as AttachmentUploadBeforeEvent;
use Edith\Admin\Models\EdithAttachment;
use Illuminate\Support\Facades\Storage;

class AttachmentUploadBefore
{
    /**
     * 处理上传前事件，如果存在阿里云OSS配置，则上传至OSS
     * @param AttachmentUploadBeforeEvent $event
     */
    public function handle(AttachmentUploadBeforeEvent $event): void
    {
        $file = $event->file;
        $md5 = md5_file($file->getRealPath());
        $name = $file->getClientOriginalName();

        if (!! ($attachment = EdithAttachment::where('md5', $md5)->first())) {
            if (str_starts_with($attachment->url, 'http')) {
                $url = $attachment->url;
            } else {
                // 获取文件url，用于外部访问
                $url = Storage::url($attachment->path);
            }

            $event->attachment = [
                'id' => $attachment->id,
                'name' => $name,
                'url' => asset($url),
                'size' => $attachment->size
            ];
        }
    }
}
