<?php
use App\Libraries\LoginAttemptPolicy;
use CodeIgniter\Test\CIUnitTestCase;
/** @internal */
final class LoginAttemptPolicyTest extends CIUnitTestCase
{
    public function testFourFailuresDoNotLockOut(): void
    {
        $this->assertFalse((new LoginAttemptPolicy())->isLockedOut(4));
    }
    public function testFifthFailureTriggersLockout(): void
    {
        $this->assertTrue((new LoginAttemptPolicy())->isLockedOut(5));
    }
    public function testHigherFailureCountRemainsLockedOut(): void
    {
        $this->assertTrue((new LoginAttemptPolicy())->isLockedOut(9));
    }
}
