<?php
use CodeIgniter\Test\CIUnitTestCase;
use Config\Filters;
/** @internal */
final class AdminRouteConfigurationTest extends CIUnitTestCase
{
    public function testManagerRouteRequiresSessionAndAllowedRoles(): void
    {
        $routes = file_get_contents(APPPATH . 'Config/Routes.php');
        $this->assertIsString($routes);
        $this->assertStringContainsString("'filter' => ['session', 'ppidSession', 'group:superadmin,operator']", $routes);
        $this->assertStringContainsString("'filter' => ['session', 'ppidSession', 'superadminOnly']", $routes);
        $this->assertStringContainsString('sync-album', $routes);
    }

    public function testLogoutIsPostOnlyAndLoginUsesThrottle(): void
    {
        $routes = file_get_contents(APPPATH . 'Config/Routes.php');
        $this->assertIsString($routes);
        $this->assertStringContainsString('$routes->post(\'logout\'', $routes);
        $this->assertStringContainsString("'filter' => ['auth-rates', 'loginAttemptThrottle']", $routes);
    }

    public function testShieldFiltersAreExplicitlyRegistered(): void
    {
        $filters = new Filters();
        foreach (['session', 'group', 'auth-rates', 'ppidSession', 'loginAttemptThrottle', 'superadminOnly'] as $alias) {
            $this->assertArrayHasKey($alias, $filters->aliases);
        }
    }
}
