<?php namespace Config;

use CodeIgniter\Config\Routing as BaseRouting;

class Routing extends BaseRouting
{
	public bool $autoRoute = false;

	public bool $translateUriToCamelCase = false;
}