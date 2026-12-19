<?php

namespace Config;

use CodeIgniter\Database\Config;

class Database extends Config
{
    public string $filesPath = APPPATH . 'Database' . DIRECTORY_SEPARATOR;

    public string $defaultGroup = 'default';

    /**
     * Main local/production database connection.
     *
     * Values are read from .env; never commit credentials.
     *
     * @var array<string, mixed>
     */
    public array $default = [
        'DSN'          => '',
        'hostname'     => '127.0.0.1',
        'username'     => '',
        'password'     => '',
        'database'     => 'ppid',
        'DBDriver'     => 'MySQLi',
        'DBPrefix'     => '',
        'pConnect'     => false,
        'DBDebug'      => ENVIRONMENT !== 'production',
        'charset'      => 'utf8mb4',
        'DBCollat'     => 'utf8mb4_unicode_ci',
        'swapPre'      => '',
        'encrypt'      => false,
        'compress'     => false,
        'strictOn'     => true,
        'failover'     => [],
        'port'         => 3306,
        'numberNative' => false,
        'foundRows'    => false,
        'dateFormat'   => [
            'date'     => 'Y-m-d',
            'datetime' => 'Y-m-d H:i:s',
            'time'     => 'H:i:s',
        ],
    ];

    /**
     * PHPUnit must use a separate database, never the application database.
     *
     * Create it with scripts/db-reset.ps1 -Test.
     *
     * @var array<string, mixed>
     */
    public array $tests = [
        'DSN'         => '',
        'hostname'    => '127.0.0.1',
        'username'    => '',
        'password'    => '',
        'database'    => 'ppid_test',
        'DBDriver'    => 'MySQLi',
        'DBPrefix'    => '',
        'pConnect'    => false,
        'DBDebug'     => true,
        'charset'     => 'utf8mb4',
        'DBCollat'    => 'utf8mb4_unicode_ci',
        'swapPre'     => '',
        'encrypt'     => false,
        'compress'    => false,
        'strictOn'    => true,
        'failover'    => [],
        'port'        => 3306,
        'dateFormat'  => [
            'date'     => 'Y-m-d',
            'datetime' => 'Y-m-d H:i:s',
            'time'     => 'H:i:s',
        ],
    ];

    public function __construct()
    {
        parent::__construct();

        $this->default['hostname'] = env('database.default.hostname', $this->default['hostname']);
        $this->default['username'] = env('database.default.username', $this->default['username']);
        $this->default['password'] = env('database.default.password', $this->default['password']);
        $this->default['database'] = env('database.default.database', $this->default['database']);
        $this->default['DBDriver'] = env('database.default.DBDriver', $this->default['DBDriver']);
        $this->default['DBDebug'] = (bool) env('database.default.DBDebug', $this->default['DBDebug']);
        $this->default['port'] = (int) env('database.default.port', $this->default['port']);

        $this->tests['hostname'] = env('database.tests.hostname', $this->tests['hostname']);
        $this->tests['username'] = env('database.tests.username', env('database.default.username', $this->tests['username']));
        $this->tests['password'] = env('database.tests.password', env('database.default.password', $this->tests['password']));
        $this->tests['database'] = env('database.tests.database', $this->tests['database']);
        $this->tests['DBDriver'] = env('database.tests.DBDriver', $this->tests['DBDriver']);
        $this->tests['port'] = (int) env('database.tests.port', $this->tests['port']);

        // Explicit test-seed target takes precedence for isolated maintenance scripts.
        // This prevents Spark seeders that call db_connect() from writing to ppid.
        if (getenv('PPID_DB_GROUP') === 'tests' || ENVIRONMENT === 'testing') {
            $this->defaultGroup = 'tests';
        }
    }
}
