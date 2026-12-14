<?php

namespace App\Service;

use App\Models\AttachmentModel;
use CodeIgniter\HTTP\Files\UploadedFile;

class AttachmentService extends BaseService
{
    private const MIME_EXTENSIONS = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/gif' => 'gif',
        'image/bmp' => 'bmp',
        'image/x-ms-bmp' => 'bmp',
        'image/x-icon' => 'ico',
        'image/vnd.microsoft.icon' => 'ico',
        'image/vnd.adobe.photoshop' => 'psd',
        'application/pdf' => 'pdf',
        'text/plain' => 'txt',
        'application/msword' => 'doc',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx',
        'application/vnd.ms-excel' => 'xls',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' => 'xlsx',
        'application/zip' => 'zip',
        'application/x-zip-compressed' => 'zip',
        'application/vnd.rar' => 'rar',
        'application/x-rar-compressed' => 'rar',
        'application/x-7z-compressed' => '7z',
        'application/x-tar' => 'tar',
        'audio/mpeg' => 'mp3',
        'audio/ogg' => 'ogg',
        'audio/wav' => 'wav',
        'audio/x-wav' => 'wav',
        'audio/flac' => 'flac',
        'audio/ape' => 'ape',
        'audio/x-ape' => 'ape',
        'audio/x-ms-wma' => 'wma',
        'video/mp4' => 'mp4',
        'video/quicktime' => 'mov',
        'video/x-msvideo' => 'avi',
        'video/x-ms-wmv' => 'wmv',
        'video/x-flv' => 'flv',
        'video/mpeg' => 'mpg',
        'application/x-shockwave-flash' => 'swf',
        'application/vnd.rn-realmedia-vbr' => 'rmvb',
        'video/vnd.rn-realvideo' => 'rmvb',
    ];
    protected $name = 'attachment';
    protected $autoWriteTimestamp = true;

    /**
     * 定义文件类型
     * @var array
     */
    protected $fileType = [
        '图片' => ['jpg', 'bmp', 'png', 'jpeg', 'gif'],
        '文档' => ['txt', 'doc', 'docx', 'xls', 'xlsx', 'pdf'],
        '压缩文件' => ['rar', 'zip', '7z', 'tar'],
        '音视' => ['mp3', 'ogg', 'flac', 'wma', 'ape'],
        '视频' => ['mp4', 'wmv', 'avi', 'rmvb', 'mov', 'mpg']
    ];

    /**
     * 定义文件缩略图
     * @var array
     */
    protected $fileThumb = [
        'picture' => ['jpg', 'bmp', 'png', 'jpeg', 'gif'],
        'txt.svg' => ['txt', 'pdf'],
        'pdf.svg' => ['pdf'],
        'word.svg' => ['doc', 'docx'],
        'excel.svg' => ['xls', 'xlsx'],
        'archives.svg' => ['rar', 'zip', '7z', 'tar'],
        'audio.svg' => ['mp3', 'ogg', 'flac', 'wma', 'ape'],
        'video.svg' => ['mp4', 'wmv', 'avi', 'rmvb', 'mov', 'mpg']
    ];

    public $thumb_path = "";
    public $url = "";
    public $path = "";
    public $validate = [];

    public function __construct()
    {
        parent::__construct();
        //加载url辅助方法
        $attachment = config("Attachment");
        $this->thumb_path = $attachment->thumb_path;
        $this->url = $attachment->url;
        $this->path = $attachment->path;
        $this->validate = $attachment->validate;

        $this->fileThumb = [
            'picture' => ['jpg', 'bmp', 'png', 'jpeg', 'gif'],
            $this->thumb_path . 'txt.svg' => ['txt', 'pdf'],
            $this->thumb_path . 'pdf.svg' => ['pdf'],
            $this->thumb_path . 'word.svg' => ['doc', 'docx'],
            $this->thumb_path . 'excel.svg' => ['xls', 'xlsx'],
            $this->thumb_path . 'archives.svg' => ['rar', 'zip', '7z', 'tar'],
            $this->thumb_path . 'audio.svg' => ['mp3', 'ogg', 'flac', 'wma', 'ape'],
            $this->thumb_path . 'video.svg' => ['mp4', 'wmv', 'avi', 'rmvb', 'mov', 'mpg']
        ];
    }

    /**
     * @title 获取文件大小
     * @param $value
     * @return string
     */
    public function getSizeAttr($value)
    {
        $units = array(' B', ' KB', ' MB', ' GB', ' TB');
        for ($i = 0; $value >= 1024 && $i < 4; $i++) {
            $value /= 1024;
        }
        return round($value, 2) . $units[$i];
    }

    /**
     * @title 获取文件类型
     * @param $value
     * @param $data
     * @return int|string
     */
    public function getFileTypeAttr($value, $data)
    {
        $type = '其他';
        $extension = $data['extension'];
        foreach ($this->fileType as $name => $array) {
            if (in_array($extension, $array)) {
                $type = $name;
                break;
            }
        }
        return $type;
    }


    /**
     * @title 获取文件预览
     * @param $value
     * @param $data
     * @return int|string
     */
    public function getThumbnailAttr($value, $data)
    {
        $thumbnail = $this->thumb_path . 'unknown.svg';
        $extension = $data['extension'];
        foreach ($this->fileThumb as $name => $array) {
            if (in_array($extension, $array)) {
                $thumbnail = $name === 'picture' ? $data['url'] : $name;
                break;
            }
        }
        return $thumbnail;
    }

    /**
     * @title 获取当前的域名地址
     * @param $value
     * @param $data
     * @return string
     */
    public function getFileUrlAttr($value, $data)
    {
        $uri = current_url(true);

        $url_pre = $uri->getScheme() . '://' . $uri->getHost();
        return $url_pre . $data['url'];
    }

    /**
     * @title 单文件上传
     * @param UploadedFile|null $fileObj
     * @param int $a_id
     * @param int $user_id
     * @return string
     * @throws \Exception
     */
    public function upload(?UploadedFile $fileObj, $a_id = 0, $user_id = 0): string
    {
        if ($fileObj === null) {
            throw new \InvalidArgumentException("请选择文件", 100007);
        }

        return $this->storeUploadedFile($fileObj, $a_id, $user_id);
    }


    /**
     * @title 多文件上传
     * @param array $files
     * @param int $a_id
     * @param int $user_id
     * @return array
     * @throws \Exception
     */
    public function uploadMulti($files, $a_id = 0, $user_id = 0)
    {
        $urls = [];

        foreach ($this->flattenUploads($files) as $file) {
            $urls[] = $this->storeUploadedFile($file, $a_id, $user_id);
        }

        if ($urls === []) {
            throw new \InvalidArgumentException("无法获取有效文件", 100007);
        }

        return $urls;
    }

    /**
     * @title 验证文件
     * @param UploadedFile|null $file
     * @return array
     * @throws \Exception
     */
    public function validateFile(?UploadedFile $file): array
    {
        if ($file === null || ! $file->isValid() || $file->hasMoved()) {
            throw new \InvalidArgumentException("无法获取有效文件", 100007);
        }

        $size = $file->getSize();
        if ($size <= 0 || $size > $this->validate['size']) {
            throw new \InvalidArgumentException("文件大小超出上传限制", 100007);
        }

        $mimeType = $file->getMimeType();
        $extension = self::MIME_EXTENSIONS[$mimeType] ?? null;
        $allowedExtensions = array_map('strtolower', explode(',', $this->validate['ext']));

        if ($extension === null || ! in_array($extension, $allowedExtensions, true)) {
            throw new \InvalidArgumentException("非法上传文件", 100007);
        }

        if (str_starts_with($mimeType, 'image/') && $extension !== 'psd') {
            $imageInfo = @getimagesize($file->getTempName());
            if ($imageInfo === false || ($imageInfo['mime'] ?? '') !== $mimeType
                || $imageInfo[0] > 10000 || $imageInfo[1] > 10000
                || $imageInfo[0] * $imageInfo[1] > 40000000) {
                throw new \InvalidArgumentException("图片内容无效或尺寸过大", 100007);
            }
        }

        return [
            'extension' => $extension,
            'mime' => $mimeType,
            'size' => $size,
        ];
    }

    private function flattenUploads($files): array
    {
        if ($files instanceof UploadedFile) {
            return [$files];
        }

        if (! is_array($files)) {
            return [];
        }

        $uploads = [];
        foreach ($files as $file) {
            $uploads = array_merge($uploads, $this->flattenUploads($file));
        }

        return $uploads;
    }

    private function storeUploadedFile(UploadedFile $file, $a_id, $user_id): string
    {
        $metadata = $this->validateFile($file);
        $dayTime = date('Ymd');
        $directory = rtrim($this->path, '/\\') . DIRECTORY_SEPARATOR . $dayTime;

        if (! is_dir($directory) && ! mkdir($directory, 0775, true) && ! is_dir($directory)) {
            throw new \RuntimeException("无法创建上传目录");
        }

        $fileName = bin2hex(random_bytes(16)) . '.' . $metadata['extension'];
        $targetPath = $directory . DIRECTORY_SEPARATOR . $fileName;
        $file->move($directory, $fileName);

        $url = rtrim($this->url, '/') . '/' . $dayTime . '/' . $fileName;
        $fileInfo = [
            'a_id' => $a_id,
            'user_id' => $user_id,
            'save_name' => $fileName,
            'save_path' => $directory . DIRECTORY_SEPARATOR,
            'extension' => $metadata['extension'],
            'mime' => $metadata['mime'],
            'size' => $metadata['size'],
            'url' => $url,
            'created_at' => time(),
        ];

        try {
            $attachmentModel = new AttachmentModel();
            if (! $attachmentModel->addDataForAutoInc('attachment', $fileInfo)) {
                throw new \RuntimeException("附件记录保存失败");
            }
        } catch (\Throwable $exception) {
            if (is_file($targetPath)) {
                unlink($targetPath);
            }

            throw $exception;
        }

        return $url;
    }
}