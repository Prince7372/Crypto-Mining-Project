<?php
session_start();
require_once 'config/database.php';

// Destroy session
$_SESSION = array();
session_destroy();

// Redirect to login
header('Location: ' . SITE_URL . '/login.php');
exit;
