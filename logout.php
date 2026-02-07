<?php
// Show errors (only for development)
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

// Remove all session variables
$_SESSION = [];

// Destroy the session
session_destroy();

// Redirect to login page
header("Location: /attendance_system/login.php");
exit;
