<?php
namespace App\Libraries;
class LoginAttemptPolicy
{
    public const MAX_FAILED_ATTEMPTS = 5;
    public const WINDOW_SECONDS = 900;
    public const LOCKOUT_SECONDS = 900;
    public function isLockedOut(int $failedAttempts): bool
    {
        return $failedAttempts >= self::MAX_FAILED_ATTEMPTS;
    }
}
