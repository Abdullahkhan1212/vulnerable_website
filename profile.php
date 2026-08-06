<?php
session_start();

// 🔥 FLAG
$flag = "FLAG{BAC_2026_YOU_FOUND_ME!}";

$conn = mysqli_connect("localhost", "root", "", "vulnerable_db");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$user_id = isset($_GET['user_id']) ? $_GET['user_id'] : 1;

// 🔥 VULNERABLE: No input validation
$query = "SELECT * FROM users WHERE id = $user_id";
$result = mysqli_query($conn, $query);

if (!$result) {
    $error = "❌ SQL Error: " . mysqli_error($conn);
    $error .= "<br><br>========================================<br>";
    $error .= "🔴 FLAG: " . $flag . "<br>";
    $error .= "========================================<br>";
    $error .= "✅ Vulnerability: SQL Injection / Broken Access Control<br>";
    die($error);
}

$user = mysqli_fetch_assoc($result);

if (!$user) {
    $error = "❌ User not found!";
    $error .= "<br><br>========================================<br>";
    $error .= "🔴 FLAG: " . $flag . "<br>";
    $error .= "========================================<br>";
    $error .= "✅ Vulnerability: Broken Access Control<br>";
    die($error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Profile - SecureWeb</title>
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
        </ul>
    </nav>

    <div class="login-container">
        <h2>👤 Profile</h2>
        
        <?php if($user): ?>
            <div style="text-align: center; padding: 20px;">
                <p><strong>ID:</strong> <?php echo $user['id']; ?></p>
                <p><strong>Username:</strong> <?php echo $user['username']; ?></p>
                <p><strong>Role:</strong> <?php echo $user['role']; ?></p>
                <p><strong>Email:</strong> <?php echo $user['email']; ?></p>
            </div>
            
            <?php if($user['role'] == 'admin'): ?>
                <div style="background: #fff3cd; padding: 15px; border-radius: 5px; border: 2px solid #ffc107; text-align: center;">
                    <p style="font-size: 18px; font-weight: bold; color: #856404;">
                        🎉 You accessed admin profile!
                    </p>
                    <p style="font-size: 16px; color: #dc3545;">
                        <strong>🔴 FLAG: <?php echo $flag; ?></strong>
                    </p>
                    <p style="font-size: 14px; color: #666;">
                        ✅ Vulnerability: Broken Access Control
                    </p>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>

    <footer>
        <p>&copy; 2026 SecureWeb. All rights reserved.</p>
    </footer>
</body>
</html>