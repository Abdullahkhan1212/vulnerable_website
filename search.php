<?php
session_start();

// 🔥 FLAG
$flag = "FLAG{XSS_2026_YOU_SCRIPTED_ME!}";

$search_result = "";
$show_flag = false;

if (isset($_GET['query'])) {
    $query = $_GET['query'];
    
    // 🔥 VULNERABLE: Direct output without sanitization
    $search_result = "You searched for: " . $query;
    
    // 🔥 Check if it contains XSS payload
    if (strpos($query, '<script>') !== false || strpos($query, 'alert') !== false) {
        $show_flag = true;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Search - SecureWeb</title>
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

    <div class="search-container">
        <h2>🔍 Search</h2>
        
        <div class="search-box">
            <form method="GET" action="">
                <input type="text" name="query" placeholder="Search products..." required>
                <button type="submit">🔍</button>
            </form>
        </div>

        <?php if($search_result): ?>
            <!-- 🔥 VULNERABLE: XSS - Unescaped output -->
            <div style="margin-top: 20px; padding: 15px; background: #f0f0f0; border-radius: 5px;">
                <p><strong>Results:</strong></p>
                <p><?php echo $search_result; ?></p>
            </div>
            
            <?php if($show_flag): ?>
                <!-- 🔥 FLAG SHOW ONLY WHEN XSS DETECTED -->
                <div style="margin-top: 15px; padding: 20px; background: #fff3cd; border-radius: 8px; border: 3px solid #ffc107; text-align: center;">
                    <p style="font-size: 20px; font-weight: bold; color: #856404;">
                        🎉 XSS Detected!
                    </p>
                    <p style="font-size: 18px; color: #dc3545;">
                        <strong>🔴 FLAG: <?php echo $flag; ?></strong>
                    </p>
                    <p style="font-size: 14px; color: #666;">
                        ✅ Vulnerability: Cross-Site Scripting (XSS)
                    </p>
                    <p style="font-size: 12px; color: #999;">
                        📅 Date: <?php echo date('Y-m-d H:i:s'); ?>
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