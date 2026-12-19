<?php

namespace App\Contracts;

interface DriveAccessTokenProviderInterface
{
    /** Return a short-lived OAuth 2.0 bearer token for the Drive API. */
    public function accessToken(): string;
}
