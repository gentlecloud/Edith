<?php
namespace Edith\Admin\Events;

use Illuminate\Http\UploadedFile;

/**
 * Class AttachmentUploadBefore
 * 上传文件前触发事件
 * @package Edith\Admin\Events
 */
class AttachmentUploadBefore
{
    /**
     * File
     * @var \Illuminate\Http\UploadedFile
     */
    public UploadedFile $file;

    /**
     * 当前平台ID 0为控制台
     * @var int
     */
    public int $platform_id = 0;

    /**
     * 上传文件信息
     * @var array|null
     */
    public ?array $attachment = null;

    /**
     * 构造方法
     * AttachmentUploadBefore constructor.
     * @param UploadedFile $file
     * @param int $platform_id
     * @param bool $remote
     */
    public function __construct(UploadedFile $file, int $platform_id = 0, public bool $remote = true)
    {
        $this->file = $file;
        $this->platform_id = $platform_id;
    }
}
