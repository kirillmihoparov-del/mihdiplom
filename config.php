<?php
// config.php
session_start();

define('DB_HOST', 'localhost');
define('DB_NAME', 'cs2arena');
define('DB_USER', 'root');
define('DB_PASS', '');
define('SITE_NAME', 'CS2 Arena');
define('SITE_URL', 'http://localhost/cs2arena/');

error_reporting(E_ALL);
ini_set('display_errors', 1);
?>