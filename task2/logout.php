<?php
$root = dirname(__DIR__);
require_once $root . '/includes/config.php';
require_once $root . '/includes/auth.php';

doLogout('t2', BASE_URL . '/task2/login.php');
