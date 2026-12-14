<?php namespace Config;

use CodeIgniter\Config\BaseConfig;

class Security extends BaseConfig
{
	public string $csrfProtection = 'session';

	public bool $tokenRandomize = true;

	public string $tokenName = 'csrf_token_name';

	public string $headerName = 'X-CSRF-TOKEN';

	public string $cookieName = 'csrf_cookie_name';

	public int $expires = 7200;

	public bool $regenerate = false;

	public bool $redirect = false;
}