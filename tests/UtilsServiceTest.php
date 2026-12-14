<?php

require_once dirname(__DIR__) . '/app/Service/BaseService.php';
require_once dirname(__DIR__) . '/app/Service/UtilsService.php';

use App\Service\UtilsService;
use CodeIgniter\HTTP\Files\UploadedFile;
use PHPUnit\Framework\TestCase;

class UtilsServiceTest extends TestCase
{
    public function testRejectsFakeImageWithImageMimeAndFilename(): void
    {
        $path = tempnam(sys_get_temp_dir(), 'upload-test-');
        file_put_contents($path, 'not an image');

        $file = new class($path, 'fake.jpg', 'image/jpeg', filesize($path), UPLOAD_ERR_OK) extends UploadedFile {
            public function isValid(): bool
            {
                return true;
            }
        };
        $service = (new \ReflectionClass(UtilsService::class))->newInstanceWithoutConstructor();

        try {
            $this->expectException(\InvalidArgumentException::class);
            $service->imgUpload($file);
        } finally {
            unlink($path);
        }
    }
}