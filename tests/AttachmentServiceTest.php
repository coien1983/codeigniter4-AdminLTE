<?php

require_once dirname(__DIR__) . '/app/Service/BaseService.php';
require_once dirname(__DIR__) . '/app/Service/AttachmentService.php';

use App\Service\AttachmentService;
use CodeIgniter\HTTP\Files\UploadedFile;
use PHPUnit\Framework\TestCase;

class AttachmentServiceTest extends TestCase
{
    public function testUsesServerDetectedTypeInsteadOfClientFilename(): void
    {
        [$file, $path] = $this->createUpload('plain text', 'fake.jpg', 'image/jpeg');
        $service = $this->createService();

        try {
            $metadata = $service->validateFile($file);

            $this->assertSame('txt', $metadata['extension']);
            $this->assertSame('text/plain', $metadata['mime']);
        } finally {
            unlink($path);
        }
    }

    public function testRejectsSvgAttachments(): void
    {
        [$file, $path] = $this->createUpload('<svg xmlns="http://www.w3.org/2000/svg"></svg>', 'image.svg', 'image/svg+xml');
        $service = $this->createService();

        try {
            $this->expectException(\InvalidArgumentException::class);
            $service->validateFile($file);
        } finally {
            unlink($path);
        }
    }

    private function createService(): AttachmentService
    {
        $service = (new \ReflectionClass(AttachmentService::class))->newInstanceWithoutConstructor();
        $service->validate = [
            'size' => 1024,
            'ext' => 'txt,jpg,png,svg',
        ];

        return $service;
    }

    private function createUpload(string $contents, string $name, string $mime): array
    {
        $path = tempnam(sys_get_temp_dir(), 'attachment-test-');
        file_put_contents($path, $contents);

        $file = new class($path, $name, $mime, filesize($path), UPLOAD_ERR_OK) extends UploadedFile {
            public function isValid(): bool
            {
                return true;
            }
        };

        return [$file, $path];
    }
}