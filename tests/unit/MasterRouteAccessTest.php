<?php

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

/** @internal */
final class MasterRouteAccessTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    public function testAnonymousUserCannotOpenMasterModule(): void
    {
        $this->get('/manager/master/kategori')->assertRedirectTo('/login');
    }

    public function testAnonymousUserCannotOpenSystemSettings(): void
    {
        $this->get('/manager/master/setting/umum')->assertRedirectTo('/login');
    }
}
