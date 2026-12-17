<?php
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;
/** @internal */
final class AdminAccessTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    public function testLoginPageIsAvailable(): void
    {
        $result = $this->get('/login');
        $result->assertOK();
    }

    public function testManagerRedirectsAnonymousVisitorsToLogin(): void
    {
        $result = $this->get('/manager');
        $result->assertRedirectTo('/login');
    }
}
