<?php

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

final class SecurityAndAuthTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    public function testLoginPageLoads(): void
    {
        $result = $this->get('/login');
        $result->assertOK();
    }

    public function testLupaPasswordPageLoads(): void
    {
        $result = $this->get('/lupa-password');
        $result->assertOK();
    }

    public function testUserDashboardRedirectsWhenUnauthenticated(): void
    {
        $result = $this->get('/user/dashboard');
        $result->assertRedirectTo('/login');
    }

    public function testAdminDashboardRedirectsWhenUnauthenticated(): void
    {
        $result = $this->get('/admin/dashboard');
        $result->assertRedirectTo('/login');
    }

    public function testUploadHelperRejectsNullFile(): void
    {
        helper('upload');
        $this->assertNull(simpan_upload(null, 'galeri'));
    }
}
