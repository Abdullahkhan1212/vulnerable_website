<?php
// 🔥 VULNERABILITY: Security Misconfiguration (OWASP #5)
// 🔥 VULNERABLE: Hardcoded credentials visible
session_start();
include 'includes/db.php';
include 'includes/functions.php';

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', ''); // 🔥 VULNERABLE: Empty password
define('DB_NAME', 'vulnerable_db');

// 🔥 VULNERABLE: Debug mode enabled in production
define('DEBUG_MODE', true);

// 🔥 VULNERABLE: Exposing sensitive information in error messages
error_reporting(E_ALL);
ini_set('display_errors', 1);

// 🔥 VULNERABLE: Default admin credentials
// 🔥 VULNERABLE: Information Disclosure
$admin_username = "admin";
$admin_password = "admin123"; // 🔥 VULNERABLE: Weak credentials

// 🔥 VULNERABLE: Exposing database credentials
// This file can be read via Directory Traversal
?>