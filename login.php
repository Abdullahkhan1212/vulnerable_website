<?php
session_start();
include 'includes/db.php';

// 🔥 FLAG
$flag = "FLAG{SQL_2026_YOU_INJECTED_ME!}";

$message = "";
$show_flag = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    // 🔥 FIX: Compare with MD5 hash
    $hashed_password = md5($password);
    
    // 🔥 VULNERABLE: Direct input in SQL query
    $query = "SELECT * FROM users WHERE username='$username' AND password='$hashed_password'";
    
    try {
        $result = mysqli_query($conn, $query);
        
        if ($result && mysqli_num_rows($result) > 0) {
            $user = mysqli_fetch_assoc($result);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            
            $show_flag = true;
            $message = "✅ Login Successful!";
            $message .= "<br>👤 Logged in as: " . $user['username'];
            $message .= "<br>🔑 Role: " . $user['role'];
            $message .= "<br><br>========================================<br>";
            $message .= "🔴 FLAG: " . $flag . "<br>";
            $message .= "========================================<br>";
            $message .= "✅ Vulnerability: SQL Injection (Login Bypass)<br>";
            $message .= "📅 Date: " . date('Y-m-d H:i:s') . "<br>";
            
        } else {
            $message = "❌ Invalid username or password!";
        }
    } catch (Exception $e) {
        // 🔥 SQL Injection Detected! Show hash
        $show_flag = true;
        $message = "🎉 SQL Injection Detected!";
        $message .= "<br>🔴 FLAG: " . $flag . "<br>";
        $message .= "✅ Vulnerability: SQL Injection<br>";
        $message .= "💡 Your input: " . htmlspecialchars($username) . "<br>";
        $message .= "📅 Date: " . date('Y-m-d H:i:s') . "<br>";
        
        // 🔥 TRY TO EXTRACT HASHES
        $hash_query = "SELECT username, password FROM users";
        $hash_result = mysqli_query($conn, $hash_query);
        if ($hash_result && mysqli_num_rows($hash_result) > 0) {
            $message .= "<br><strong>📋 Password Hashes Found:</strong><br>";
            while ($row = mysqli_fetch_assoc($hash_result)) {
                $message .= "👤 " . $row['username'] . " → 🔑 " . $row['password'] . "<br>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - SecureWeb</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav>
        <div class="logo"><h1>🔒 SecureWeb</h1></div>
        <ul class="nav-links">
            <li><a href="index.html">Home</a></li>
            <li><a href="about.html">About</a></li>
            <li><a href="services.html">Services</a></li>
            <li><a href="contact.html">Contact</a></li>
            <li><a href="login.php">Login</a></li>
            <li><a href="signup.php">Signup</a></li>
        </ul>
    </nav>

    <div class="login-container">
        <h2>🔐 Login</h2>
        
        <?php if($message): ?>
            <div style="padding: 15px; background: <?php echo $show_flag ? '#d4edda' : '#f8d7da'; ?>; border-radius: 5px; margin-bottom: 20px; border-left: 4px solid <?php echo $show_flag ? 'green' : 'red'; ?>;">
                <?php echo nl2br($message); ?>
                
                <?php if($show_flag): ?>
                    <div style="margin-top: 15px; padding: 20px; background: #fff3cd; border-radius: 8px; border: 3px solid #ffc107; text-align: center;">
                        <p style="font-size: 20px; font-weight: bold; color: #856404;">
                            🎉 Congratulations! You found the vulnerability!
                        </p>
                        <p style="font-size: 18px; color: #dc3545;">
                            <strong>🔴 FLAG: <?php echo $flag; ?></strong>
                        </p>
                        <p style="font-size: 14px; color: #666;">
                            ✅ Vulnerability: SQL Injection
                        </p>
                        <p style="font-size: 12px; color: #999;">
                            📅 Date: <?php echo date('Y-m-d H:i:s'); ?>
                        </p>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" placeholder="Enter username" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Enter password" required>
            </div>
            <button type="submit" class="btn-login">Login</button>
        </form>
        <p style="text-align: center; margin-top: 15px;">
            Don't have an account? <a href="signup.php">Signup</a>
        </p>
    </div>

    <footer>
        <p>&copy; 2026 SecureWeb. All rights reserved.</p>
    </footer>
</body>
</html>