<?php
// ======================================================
// DATABASE CONNECTION - VULNERABLE
// ======================================================

// 🔥 VULNERABILITY: Database connection with hardcoded credentials
// 🔥 VULNERABILITY: No error handling
// 🔥 VULNERABILITY: Using root user with empty password

$db_host = "localhost";
$db_user = "root";
$db_pass = "";  // 🔥 VULNERABLE: Empty password
$db_name = "vulnerable_db";

// 🔥 VULNERABLE: No prepared statements, no PDO
$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

// 🔥 VULNERABLE: Error messages expose database structure
if (!$conn) {
    die("❌ Connection failed: " . mysqli_connect_error());
}

// 🔥 VULNERABLE: Using old MySQL functions
// 🔥 VULNERABILITY: SQL Injection possible everywhere
function query($sql) {
    global $conn;
    return mysqli_query($conn, $sql);
}

// 🔥 VULNERABLE: No input sanitization
function get_user($id) {
    $sql = "SELECT * FROM users WHERE id = $id";  // 🔥 VULNERABLE: Direct input
    return query($sql);
}

// 🔥 VULNERABLE: Exposing database info
echo "<!-- Database: $db_name | User: $db_user -->";
?>