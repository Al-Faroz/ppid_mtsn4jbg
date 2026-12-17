<?php
namespace Config;
use CodeIgniter\Shield\Config\Auth as ShieldAuth;
class Auth extends ShieldAuth
{
    public array $views = ['login' => '\\App\\Views\\Auth\\login', 'layout' => '\\App\\Views\\Auth\\layout'];
    public array $redirects = ['register' => 'login', 'login' => 'manager', 'logout' => 'login', 'force_reset' => 'login', 'permission_denied' => 'manager', 'group_denied' => 'manager'];
    public bool $allowRegistration = false;
    public bool $allowMagicLinkLogins = false;
    public array $sessionConfig = ['field' => 'user', 'allowRemembering' => false, 'rememberCookieName' => 'remember', 'rememberLength' => 30 * DAY];
}
