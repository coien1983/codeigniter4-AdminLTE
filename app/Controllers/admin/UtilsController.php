<?php
namespace App\Controllers\admin;
use App\Service\UtilsService;
use CodeIgniter\HTTP\Files\UploadedFile;

/**
 * 辅助接口
 * Class UtilsController
 * @package App\Controllers\admin
 */
class UtilsController extends AdminController
{
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * @title 图片上传
     */
    public function imgUpload()
    {
        $file = $this->request->getFile("c_image");

        if (! $file instanceof UploadedFile) {
            jsonMessage(false, "请上传图片");
            return;
        }

        try {

            $utils_service = new UtilsService();
            $url = $utils_service->imgUpload($file);

            jsonMessage(true,"操作成功",$url);

        } catch (\InvalidArgumentException $e) {
            jsonMessage(false,$e->getMessage());
        } catch (\Throwable $e) {
            log_message('error', 'Image upload failed: ' . $e->getMessage());
            jsonMessage(false, '图片上传失败');
        }
    }
}