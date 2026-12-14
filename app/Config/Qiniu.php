<?php
namespace Config;
use CodeIgniter\Config\BaseConfig;

/**
 * 七牛配置中心
 * Class Qiniu
 * @package Config
 */
class Qiniu extends BaseConfig
{
    public $accessKey = '';
    public $secretKey = '';
    public $bucket = '';
    public $domainUrl = '';

    public function __construct()
    {
        parent::__construct();

        $this->accessKey = env('qiniu.accessKey', '');
        $this->secretKey = env('qiniu.secretKey', '');
        $this->bucket = env('qiniu.bucket', '');
        $this->domainUrl = env('qiniu.domainUrl', '');
    }
}