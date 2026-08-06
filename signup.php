<?php
session_start();
include 'includes/db.php';

$message = "";
$success = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $email = $_POST['email'];
    
    // 🔥 Check if username already exists
    $check_query = "SELECT * FROM users WHERE username='$username'";
    $check_result = mysqli_query($conn, $check_query);
    
    if (mysqli_num_rows($check_result) > 0) {
        $message = "❌ Username '<strong>$username</strong>' already exists!";
        $message .= "<br>💡 Please choose a different username.";
    } else {
        // 🔥 VULNERABLE: Password stored as MD5 (Hash hidden)
        $hashed_password = md5($password);
        
        // 🔥 VULNERABLE: SQL Injection possible
        $query = "INSERT INTO users (username, password, email) VALUES ('$username', '$hashed_password', '$email')";
        
        if (mysqli_query($conn, $query)) {
            $success = true;
            $message = "✅ Account created successfully!";
            $message .= "<br>👤 Username: <strong>$username</strong>";
            $message .= "<br>🔐 You can now <a href='login.php'>Login</a>";
        } else {
            $message = "❌ Error: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Signup - SecureWeb</title>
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
        <h2>📝 Create Account</h2>
        
        <?php if($message): ?>
            <div style="padding: 15px; background: <?php echo $success ? '#d4edda' : '#f8d7da'; ?>; border-radius: 5px; margin-bottom: 20px; border-left: 4px solid <?php echo $success ? 'green' : 'red'; ?>;">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" placeholder="Choose username" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Choose password" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="Enter email" required>
            </div>
            <button type="submit" class="btn-login">Create Account</button>
        </form>
        <p style="text-align: center; margin-top: 15px;">
            Already have an account? <a href="login.php">Login</a>
        </p>
    </div>

    <footer>
        <p>&copy; 2026 SecureWeb. All rights reserved.</p>
    </footer>
</body>
</html>