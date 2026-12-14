<?php namespace Config;

use CodeIgniter\Config\BaseConfig;
use CodeIgniter\Session\Handlers\FileHandler;
use CodeIgniter\Session\Handlers\RedisHandler;

class Session extends BaseConfig
{
	public string $driver = '';

	public string $cookieName = 'ci_session';

	public int $expiration = 7200;

	public string $savePath = '';

	public bool $matchIP = false;

	public int $timeToUpdate = 300;

	public bool $regenerateDestroy = false;

	public int $lockRetryInterval = 100_000;

	public int $lockMaxRetries = 300;

	public function __construct()
	{
		parent::__construct();

		$useRedis = extension_loaded('redis');
		$this->driver = (string) env('session.driver', $useRedis ? RedisHandler::class : FileHandler::class);
		$this->savePath = (string) env('session.savePath', $useRedis ? 'tcp://localhost:6379' : WRITEPATH . 'session');
	}
}