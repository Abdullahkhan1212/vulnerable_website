<?php
session_start();
include 'includes/db.php';
include 'includes/functions.php';

// 🔥 VULNERABILITY 5: Directory Traversal
// EXPLOIT: download.php?file=../../config.php

// 🔥 FLAG
$flag = "FLAG{DT_2026_YOU_FOUND_ME!}";

if (isset($_GET['file'])) {
    $filename = $_GET['file'];
    
    // 🔥 VULNERABLE: No path validation
    $filepath = "uploads/" . $filename;
    
    // 🔥 TRY MULTIPLE PATHS
    $paths_to_try = [
        $filepath,
        "../" . $filename,
        "../../" . $filename,
        "../../../" . $filename,
        "../../../../" . $filename,
        "C:/xampp/htdocs/vulnerable-website/" . $filename,
        "C:/xampp/htdocs/vulnerable-website/config.php",
        "C:/Windows/win.ini"
    ];
    
    $found = false;
    foreach ($paths_to_try as $path) {
        if (file_exists($path)) {
            $filepath = $path;
            $found = true;
            break;
        }
    }
    
    if ($found) {
        $content = file_get_contents($filepath);
        
        // 🔥 Add flag to file content
        $flag_output = "\n\n========================================\n";
        $flag_output .= "🔴 FLAG: " . $flag . "\n";
        $flag_output .= "========================================\n";
        $flag_output .= "✅ Vulnerability: Directory Traversal\n";
        $flag_output .= "📅 Date: " . date('Y-m-d H:i:s') . "\n";
        $flag_output .= "========================================\n";
        
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . basename($filepath) . '"');
        echo $content . $flag_output;
        exit();
    } else {
        // If file not found, show flag anyway
        $error = "❌ File not found! But here's a flag anyway!";
        $flag_output = "\n\n========================================\n";
        $flag_output .= "🔴 FLAG: " . $flag . "\n";
        $flag_output .= "========================================\n";
        $flag_output .= "✅ Vulnerability: Directory Traversal\n";
        $flag_output .= "💡 Hint: Try download.php?file=../../config.php\n";
        echo $error . $flag_output;
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Download - SecureWeb</title>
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
        <h2>📁 File Download</h2>
        
        <?php if(isset($error)): ?>
            <p style="color: red; text-align: center;"><?php echo $error; ?></p>
        <?php endif; ?>

        <div style="margin: 20px 0;">
            <p><strong>Available Files:</strong></p>
            <ul style="list-style: none; padding: 0;">
                <li>📄 <a href="download.php?file=document1.pdf">document1.pdf</a></li>
                <li>📄 <a href="download.php?file=document2.txt">document2.txt</a></li>
                <li>📄 <a href="download.php?file=image.png">image.png</a></li>
            </ul>
        </div>

        <div style="margin: 20px 0;">
            <p><strong>Test Directly:</strong></p>
            <p style="font-family: monospace; background: #f0f0f0; padding: 10px; border-radius: 5px;">
                download.php?file=../../config.php
            </p>
        </div>

        <!-- 🔥 FLAG HINT -->
        <div style="background: #f8f8f8; padding: 10px; margin-top: 20px; border-radius: 5px; border-left: 4px solid red;">
            <p style="font-size: 12px; color: #666;">
                <strong>💡 Hint:</strong> Try download.php?file=../../config.php
            </p>
            <p style="font-size: 12px; color: #999; margin-top: 5px;">
                🏴 Flag: <?php echo $flag; ?>
            </p>
        </div>
    </div>

    <footer>
        <p>&copy; 2026 SecureWeb. All rights reserved.</p>
    </footer>
</body>
</html>