<?php
define('_DIR_ROOT', __DIR__);

$scriptDir = dirname($_SERVER['SCRIPT_NAME'] ?? '/');
if ($scriptDir === '/' || $scriptDir === '\\' || $scriptDir === '.') {
    define('BASE_URL', '');
} else {
    define('BASE_URL', rtrim($scriptDir, '/'));
}

require_once _DIR_ROOT . '/core/Database.php';
require_once _DIR_ROOT . '/core/helpers.php';

require_once 'configs/routes.php';
require_once 'app/App.php';
require_once 'core/Controller.php';
require_once 'app/models/config.php';
