<?php
$root = dirname(__DIR__);
require_once $root . '/includes/config.php';
require_once $root . '/includes/auth.php';

doLogout('t1', BASE_URL . '/task1/login.php');
