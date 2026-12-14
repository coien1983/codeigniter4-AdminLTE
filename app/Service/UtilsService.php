<?php

namespace App\Service;

use CodeIgniter\HTTP\Files\UploadedFile;
use Qiniu\Auth;
use Qiniu\Storage\UploadManager;

class UtilsService extends BaseService
{
    private const IMAGE_EXTENSIONS = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/gif' => 'gif',
    ];
    /**
     * 文件上传
     * @param UploadedFile $file
     * @return mixed
     * @throws \Exception
     */
    public function imgUpload(UploadedFile $file): string
    {
        if (! $file->isValid() || $file->hasMoved()) {
            throw new \InvalidArgumentException('上传文件无效', 100007);
        }

        if ($file->getSize() > 5 * 1024 * 1024) {
            throw new \InvalidArgumentException('图片不能超过 5 MB', 100007);
        }

        $mimeType = $file->getMimeType();
        if (! isset(self::IMAGE_EXTENSIONS[$mimeType])) {
            throw new \InvalidArgumentException('仅支持 JPG、PNG 或 GIF 图片', 100007);
        }

        $imageInfo = @getimagesize($file->getTempName());
        if ($imageInfo === false || ($imageInfo['mime'] ?? '') !== $mimeType
            || $imageInfo[0] > 10000 || $imageInfo[1] > 10000
            || $imageInfo[0] * $imageInfo[1] > 40000000) {
            throw new \InvalidArgumentException('图片内容无效或尺寸过大', 100007);
        }

        $qiniu = config("Qiniu");
        if (empty($qiniu->accessKey) || empty($qiniu->secretKey)
            || empty($qiniu->bucket) || empty($qiniu->domainUrl)) {
            throw new \RuntimeException('图片存储服务尚未配置');
        }

        $auth = new Auth($qiniu->accessKey, $qiniu->secretKey);
        $token = $auth->uploadToken($qiniu->bucket);
        $uploadMgr = new UploadManager();
        $fileName = bin2hex(random_bytes(16)) . '.' . self::IMAGE_EXTENSIONS[$mimeType];
        [, $error] = $uploadMgr->putFile($token, $fileName, $file->getTempName());

        if ($error !== null) {
            throw new \RuntimeException('图片上传失败');
        }

        return rtrim($qiniu->domainUrl, '/') . '/' . $fileName;
    }
}