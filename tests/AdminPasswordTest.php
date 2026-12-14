<?php

require_once dirname(__DIR__) . '/app/Service/AdminPassword.php';

use App\Service\AdminPassword;
use PHPUnit\Framework\TestCase;

class AdminPasswordTest extends TestCase
{
    public function testHashesAndVerifiesNewPasswords(): void
    {
        $hash = AdminPassword::hash('correct horse battery staple');

        $this->assertNotSame('correct horse battery staple', $hash);
        $this->assertTrue(AdminPassword::verify('correct horse battery staple', $hash));
        $this->assertFalse(AdminPassword::needsRehash($hash));
    }

    public function testVerifiesLegacyPasswordAndRequestsMigration(): void
    {
        $password = ' legacy password ';
        $salt = 'abc12';
        $legacyHash = md5(md5(trim($password) . $salt));

        $this->assertTrue(AdminPassword::verify($password, $legacyHash, $salt));
        $this->assertTrue(AdminPassword::needsRehash($legacyHash));
    }

    public function testRejectsWrongPassword(): void
    {
        $hash = AdminPassword::hash('correct password');

        $this->assertFalse(AdminPassword::verify('wrong password', $hash));
    }
}