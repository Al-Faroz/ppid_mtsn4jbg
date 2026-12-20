<?php

use CodeIgniter\Shield\Entities\User;
use CodeIgniter\Shield\Test\AuthenticationTesting;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;
use Config\Database;

/** @internal */
final class AdminAccessTest extends CIUnitTestCase
{
    use AuthenticationTesting;
    use FeatureTestTrait;

    private $fixtureDb;
    private ?int $operatorId = null;
    private array $fixtureUserIds = [];
    private string $suffix;

    protected function setUp(): void
    {
        parent::setUp();
        $this->fixtureDb = Database::connect('tests');
        $this->suffix = strtolower(bin2hex(random_bytes(5)));
    }

    protected function tearDown(): void
    {
        if (auth()->loggedIn()) {
            auth()->logout();
        }
        $_SESSION = [];
        $this->withSession([]);

        foreach ($this->fixtureUserIds as $fixtureUserId) {
            foreach (['auth_groups_users', 'auth_identities', 'auth_logins', 'auth_remember_tokens', 'auth_token_logins'] as $table) {
                $this->fixtureDb->table($table)->where('user_id', $fixtureUserId)->delete();
            }
            $this->fixtureDb->table('users')->where('id', $fixtureUserId)->delete();
        }

        if ($this->operatorId !== null) {
            foreach (['auth_groups_users', 'auth_identities', 'auth_logins', 'auth_remember_tokens', 'auth_token_logins'] as $table) {
                $this->fixtureDb->table($table)->where('user_id', $this->operatorId)->delete();
            }
            $this->fixtureDb->table('users')->where('id', $this->operatorId)->delete();
        }

        parent::tearDown();
    }

    public function testSuperAdminCountUsesShieldGroupColumnAndIgnoresDeletedOrInactiveUsers(): void
    {
        $controller = (new \\ReflectionClass(\\App\\Controllers\\Manager\\MasterController::class))
            ->newInstanceWithoutConstructor();
        $method = new \\ReflectionMethod($controller, 'countSuperAdmins');
        $baseline = $method->invoke($controller);

        $now = date('Y-m-d H:i:s');
        $fixtures = [
            ['username' => 'active-sa-' . $this->suffix, 'active' => 1, 'deleted_at' => null],
            ['username' => 'deleted-sa-' . $this->suffix, 'active' => 1, 'deleted_at' => $now],
            ['username' => 'inactive-sa-' . $this->suffix, 'active' => 0, 'deleted_at' => null],
        ];

        foreach ($fixtures as $fixture) {
            $this->fixtureDb->table('users')->insert($fixture + [
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $userId = (int) $this->fixtureDb->insertID();
            $this->fixtureUserIds[] = $userId;
            $this->fixtureDb->table('auth_groups_users')->insert([
                'user_id' => $userId,
                'group' => 'superadmin',
                'created_at' => $now,
            ]);
        }

        $controller = (new \ReflectionClass(\App\Controllers\Manager\MasterController::class))
            ->newInstanceWithoutConstructor();
        $method = new \ReflectionMethod($controller, 'countSuperAdmins');
        $this->assertSame(1, $method->invoke($controller));
    }

    public function testLoginPageIsAvailable(): void
    {
        $this->get('/login')->assertOK();
    }

    public function testManagerRedirectsAnonymousVisitorsToLogin(): void
    {
        $this->get('/manager')->assertRedirectTo('/login');
    }

    public function testOperatorCanOpenDashboardAndSeeCmsWorkspaceSummary(): void
    {
        $username = 'dashboard-' . $this->suffix;
        $this->fixtureDb->table('users')->insert([
            'username' => $username,
            'active' => 1,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        $this->operatorId = (int) $this->fixtureDb->insertID();
        $this->fixtureDb->table('auth_groups_users')->insert([
            'user_id' => $this->operatorId,
            'group' => 'operator',
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        $user = new User(['id' => $this->operatorId, 'username' => $username, 'active' => 1]);
        $user->setGroupsCache(['operator']);
        $user->setIdentities([]);
        $this->actingAs($user);
        $this->withSession($_SESSION);

        $response = $this->get('/manager');
        $response->assertOK();
        $response->assertSee('Dashboard');
        $response->assertSee('Library Objek');
        $response->assertSee('Media Library');
        $response->assertSee('Status sinkronisasi');
        $response->assertSee('Aktivitas terbaru');
        $response->assertSee('Buat halaman baru');
        $response->assertDontSee('Lihat seluruh Activity Log');
    }

    public function testOperatorCannotManageUsersMenusOrOpenSystemDashboard(): void
    {
        $username = 'operator-guard-' . $this->suffix;
        $this->fixtureDb->table('users')->insert([
            'username' => $username,
            'active' => 1,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        $this->operatorId = (int) $this->fixtureDb->insertID();
        $this->fixtureDb->table('auth_groups_users')->insert([
            'user_id' => $this->operatorId,
            'group' => 'operator',
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        $user = new User(['id' => $this->operatorId, 'username' => $username, 'active' => 1]);
        $user->setGroupsCache(['operator']);
        $user->setIdentities([]);
        $this->actingAs($user);
        $this->withSession($_SESSION);

        $this->get('/manager/master/users')->assertStatus(403);
        $this->get('/manager/master/users/new')->assertStatus(403);
        $this->get('/manager/master/menu/new')->assertStatus(403);
        $this->get('/manager/master/activity')->assertStatus(403);
        $this->withHeaders([csrf_header() => csrf_hash()]);
        $this->post('/manager/master/activity/purge')->assertStatus(403);
        $this->get('/manager/system')->assertStatus(403);
        $this->get('/manager/master/setting/integrasi')->assertOK();
        $settingsResponse = $this->get('/manager/master/setting/wp');
        $settingsResponse->assertOK();
        $settingsResponse->assertSee('disabled');
    }

}
