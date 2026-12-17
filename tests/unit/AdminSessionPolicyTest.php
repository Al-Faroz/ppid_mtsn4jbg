<?php
use App\Libraries\AdminSessionPolicy;
use CodeIgniter\Test\CIUnitTestCase;
/** @internal */
final class AdminSessionPolicyTest extends CIUnitTestCase
{
    public function testSessionRemainsValidBeforeIdleLimit(): void
    {
        $this->assertFalse((new AdminSessionPolicy())->isExpired(1000, 2000, 3799));
    }
    public function testSessionExpiresAtThirtyMinutesOfInactivity(): void
    {
        $this->assertTrue((new AdminSessionPolicy())->isExpired(1000, 2000, 3800));
    }
    public function testSessionExpiresAtEightHoursAbsoluteLifetime(): void
    {
        $this->assertTrue((new AdminSessionPolicy())->isExpired(1000, 29799, 29800));
    }
    public function testInvalidOrFutureSessionTimestampsExpireSafely(): void
    {
        $policy = new AdminSessionPolicy();
        $this->assertTrue($policy->isExpired(0, 2000, 3000));
        $this->assertTrue($policy->isExpired(2000, 2100, 2050));
    }
}
