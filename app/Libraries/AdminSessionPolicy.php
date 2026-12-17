<?php
namespace App\Libraries;
class AdminSessionPolicy
{
    public const IDLE_TIMEOUT_SECONDS = 1800;
    public const ABSOLUTE_TIMEOUT_SECONDS = 28800;
    public function isExpired(int $startedAt, int $lastActivityAt, int $now): bool
    {
        if ($startedAt <= 0 || $lastActivityAt <= 0 || $now < $startedAt || $now < $lastActivityAt) return true;
        return ($now - $lastActivityAt) >= self::IDLE_TIMEOUT_SECONDS
            || ($now - $startedAt) >= self::ABSOLUTE_TIMEOUT_SECONDS;
    }
}
