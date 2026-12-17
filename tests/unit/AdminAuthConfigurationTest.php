<?php
use CodeIgniter\Test\CIUnitTestCase;
use Config\Auth;
use Config\AuthGroups;
/** @internal */
final class AdminAuthConfigurationTest extends CIUnitTestCase
{
    public function testPublicRegistrationAndMagicLinkAreDisabled(): void
    {
        $auth = new Auth();
        $this->assertFalse($auth->allowRegistration);
        $this->assertFalse($auth->allowMagicLinkLogins);
        $this->assertFalse($auth->sessionConfig['allowRemembering']);
    }
    public function testOnlyPpidRolesAreConfigured(): void
    {
        $groups = new AuthGroups();
        $this->assertArrayHasKey('superadmin', $groups->groups);
        $this->assertArrayHasKey('operator', $groups->groups);
        $this->assertSame('operator', $groups->defaultGroup);
        $this->assertContains('admin.access', $groups->matrix['operator']);
    }
}
