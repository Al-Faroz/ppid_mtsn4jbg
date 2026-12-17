<?php

namespace Config;

use CodeIgniter\Settings\Config\Settings as BaseSettings;

/**
 * Keep feature tests independent from the database fixture reset.
 * Runtime environments continue to persist Settings in the database.
 */
class Settings extends BaseSettings
{
    public $handlers = ENVIRONMENT === 'testing' ? ['array'] : ['database'];
}
