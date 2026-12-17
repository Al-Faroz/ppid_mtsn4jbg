<?php

namespace Config;

use App\Filters\AdminSessionTimeout;
use App\Filters\LoginAttemptThrottle;
use App\Filters\SuperAdminOnly;
use CodeIgniter\Config\Filters as BaseFilters;
use CodeIgniter\Filters\Cors;
use CodeIgniter\Filters\CSRF;
use CodeIgniter\Filters\DebugToolbar;
use CodeIgniter\Filters\ForceHTTPS;
use CodeIgniter\Filters\Honeypot;
use CodeIgniter\Filters\InvalidChars;
use CodeIgniter\Filters\PageCache;
use CodeIgniter\Filters\PerformanceMetrics;
use CodeIgniter\Filters\SecureHeaders;
use CodeIgniter\Shield\Filters\AuthRates;
use CodeIgniter\Shield\Filters\GroupFilter;
use CodeIgniter\Shield\Filters\SessionAuth;

class Filters extends BaseFilters
{
    public array $aliases = [
        'csrf' => CSRF::class,
        'toolbar' => DebugToolbar::class,
        'honeypot' => Honeypot::class,
        'invalidchars' => InvalidChars::class,
        'secureheaders' => SecureHeaders::class,
        'cors' => Cors::class,
        'forcehttps' => ForceHTTPS::class,
        'pagecache' => PageCache::class,
        'performance' => PerformanceMetrics::class,
        'session' => SessionAuth::class,
        'group' => GroupFilter::class,
        'auth-rates' => AuthRates::class,
        'ppidSession' => AdminSessionTimeout::class,
        'loginAttemptThrottle' => LoginAttemptThrottle::class,
        'superadminOnly' => SuperAdminOnly::class,
    ];

    public array $required = [
        'before' => ['forcehttps', 'pagecache'],
        'after' => ['pagecache', 'performance', 'toolbar'],
    ];

    public array $globals = [
        'before' => ['csrf'],
        'after' => ['secureheaders'],
    ];

    public array $methods = [];
    public array $filters = [];
}
