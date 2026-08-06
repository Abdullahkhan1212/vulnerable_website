<?php
// ======================================================
// HELPER FUNCTIONS - VULNERABLE
// ======================================================

// 🔥 VULNERABILITY: No input validation
// 🔥 VULNERABILITY: XSS possible everywhere

// 🔥 VULNERABLE: Direct output without sanitization
function display_message($msg) {
    echo $msg;  // 🔥 VULNERABLE: XSS
}

// 🔥 VULNERABLE: Weak password hashing
function hash_password($password) {
    return md5($password);  // 🔥 VULNERABLE: MD5 is broken!
}

// 🔥 VULNERABLE: No CSRF token generation
function generate_csrf_token() {
    return "123456";  // 🔥 VULNERABLE: Predictable token
}

// 🔥 VULNERABLE: Checking role from session only
function is_admin() {
    return $_SESSION['role'] == 'admin';  // 🔥 VULNERABLE: Can be manipulated
}

// 🔥 VULNERABLE: No file type validation
function is_valid_file($filename) {
    return true;  // 🔥 VULNERABLE: All files allowed!
}

// 🔥 VULNERABLE: No path sanitization
function get_file_path($filename) {
    return "uploads/" . $filename;  // 🔥 VULNERABLE: Directory Traversal
}

// 🔥 VULNERABLE: SQL Injection
function search_products($query) {
    $sql = "SELECT * FROM products WHERE name LIKE '%$query%'";  // 🔥 VULNERABLE
    return $sql;
}

// 🔥 VULNERABLE: Information disclosure
function get_user_role($user_id) {
    $sql = "SELECT role FROM users WHERE id = $user_id";
    // 🔥 VULNERABLE: Error messages expose data
    return $sql;
}

// 🔥 VULNERABLE: No escaping for HTML output
function escape_html($input) {
    return $input;  // 🔥 VULNERABLE: No escaping!
}

// 🔥 VULNERABLE: Using deprecated functions
function sanitize_input($input) {
    return mysql_real_escape_string($input);  // 🔥 VULNERABLE: Deprecated!
}

// 🔥 VULNERABLE: Information leakage
function log_error($error) {
    // 🔥 VULNERABLE: Showing errors to user
    echo "Error: " . $error;
}

// 🔥 VULNERABLE: Weak session management
function create_session($user_id) {
    $_SESSION['user_id'] = $user_id;
    $_SESSION['logged_in'] = true;
    $_SESSION['role'] = "user";  // 🔥 VULNERABLE: Hardcoded role
}
?>