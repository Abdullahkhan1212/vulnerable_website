<?php
session_start();

// 🔥 FLAG
$flag = "FLAG{CRYPTO_2026_WEAK_MD5!}";

$message = "";
$show_flag = false;
$encrypted = "";
$decrypted = "";
$text = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $text = $_POST['text'];
    $action = $_POST['action'];
    
    // 🔥 VULNERABLE: Using weak encryption (MD5)
    if ($action == 'encrypt') {
        $encrypted = md5($text);
        $message = "✅ Text encrypted using MD5!";
        $show_flag = true;  // Show flag after encryption
    } else if ($action == 'decrypt') {
        // 🔥 VULNERABLE: MD5 can't be decrypted
        $decrypted = "❌ MD5 is one-way, cannot decrypt!";
        $message = "❌ Cryptographic Failure: MD5 cannot be decrypted!";
        $show_flag = true;  // Show flag on failure too
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Crypto - SecureWeb</title>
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

    <div class="crypto-container">
        <h2>🔑 Cryptographic Operations</h2>
        
        <?php if($message): ?>
            <div style="padding: 15px; background: <?php echo $show_flag ? '#fff3cd' : '#f8d7da'; ?>; border-radius: 5px; margin-bottom: 20px; border-left: 4px solid <?php echo $show_flag ? '#ffc107' : 'red'; ?>;">
                <?php echo $message; ?>
                
                <?php if($show_flag): ?>
                    <!-- 🔥 FLAG SHOW -->
                    <div style="margin-top: 15px; padding: 20px; background: #fff3cd; border-radius: 8px; border: 3px solid #ffc107; text-align: center;">
                        <p style="font-size: 20px; font-weight: bold; color: #856404;">
                            🎉 Cryptographic Failure Detected!
                        </p>
                        <p style="font-size: 18px; color: #dc3545;">
                            <strong>🔴 FLAG: <?php echo $flag; ?></strong>
                        </p>
                        <p style="font-size: 14px; color: #666;">
                            ✅ Vulnerability: Cryptographic Failures (MD5)
                        </p>
                        <p style="font-size: 12px; color: #999;">
                            📅 Date: <?php echo date('Y-m-d H:i:s'); ?>
                        </p>
                        <p style="font-size: 12px; color: #999;">
                            💡 MD5 is weak! Use bcrypt or Argon2 instead.
                        </p>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label>Text</label>
                <textarea name="text" placeholder="Enter text to encrypt/decrypt"><?php echo htmlspecialchars($text); ?></textarea>
            </div>
            <div style="display: flex; gap: 10px;">
                <button type="submit" name="action" value="encrypt" class="btn-login" style="background: #28a745;">🔒 Encrypt</button>
                <button type="submit" name="action" value="decrypt" class="btn-login" style="background: #dc3545;">🔓 Decrypt</button>
            </div>
        </form>

        <?php if($encrypted): ?>
            <div style="margin-top: 20px; padding: 15px; background: #f0f0f0; border-radius: 5px; border-left: 4px solid #28a745;">
                <p><strong>🔒 Encrypted (MD5):</strong></p>
                <p style="font-family: monospace; word-break: break-all;"><?php echo $encrypted; ?></p>
            </div>
        <?php endif; ?>

        <?php if($decrypted): ?>
            <div style="margin-top: 20px; padding: 15px; background: #f0f0f0; border-radius: 5px; border-left: 4px solid #dc3545;">
                <p><strong>🔓 Decrypted:</strong></p>
                <p><?php echo $decrypted; ?></p>
            </div>
        <?php endif; ?>
    </div>

    <footer>
        <p>&copy; 2026 SecureWeb. All rights reserved.</p>
    </footer>
</body>
</html>