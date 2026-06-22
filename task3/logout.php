<?php
$root = dirname(__DIR__);
require_once $root . '/includes/config.php';
require_once $root . '/includes/auth.php';

doLogout('t3', BASE_URL . '/task3/login.php');
