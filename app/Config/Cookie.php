<?php namespace Config;

use CodeIgniter\Config\BaseConfig;
use CodeIgniter\Cookie\Cookie as CookieBase;

class Cookie extends BaseConfig
{
	public string $prefix = '';

	public int $expires = 0;

	public string $path = '/';

	public string $domain = '';

	public bool $secure = false;

	public bool $httponly = true;

	public string $samesite = CookieBase::SAMESITE_LAX;

	public bool $raw = false;

	public function __construct()
	{
		parent::__construct();

		$this->secure = filter_var(env('cookie.secure', false), FILTER_VALIDATE_BOOLEAN);
	}
}