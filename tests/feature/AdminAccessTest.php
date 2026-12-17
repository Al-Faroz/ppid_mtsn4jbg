<?php

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

/** @internal */
final class AdminAccessTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    public function testLoginPageIsAvailable(): void
    {
        $this->get('/login')->assertOK();
    }

    public function testManagerRedirectsAnonymousVisitorsToLogin(): void
    {
        $this->get('/manager')->assertRedirectTo('/login');
    }
}
