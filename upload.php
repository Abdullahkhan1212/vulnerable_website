<?php
session_start();

// 🔥 FLAG (Only shown after upload)
$flag = "FLAG{FU_2026_YOU_UPLOADED_ME!}";

$upload_message = "";
$upload_success = false;

// Create uploads directory if not exists
$upload_dir = __DIR__ . "/uploads/";
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES['file'])) {
    $target_file = $upload_dir . basename($_FILES['file']['name']);
    
    if (move_uploaded_file($_FILES['file']['tmp_name'], $target_file)) {
        $upload_success = true;
        $upload_message = "✅ File uploaded successfully!";
        $upload_message .= "<br>📂 Path: " . $target_file;
        $upload_message .= "<br>🔗 <a href='uploads/" . basename($_FILES['file']['name']) . "' target='_blank'>View File</a>";
        
        // 🔥 Show flag ONLY after successful upload
        if (pathinfo($target_file, PATHINFO_EXTENSION) == 'php') {
            $upload_message .= "<br><br>========================================<br>";
            $upload_message .= "🔴 FLAG: " . $flag . "<br>";
            $upload_message .= "========================================<br>";
            $upload_message .= "✅ Vulnerability: File Upload (RCE)<br>";
        }
    } else {
        $upload_message = "❌ Upload failed!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Upload - SecureWeb</title>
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

    <div class="upload-container">
        <h2>📤 File Upload</h2>
        
        <?php if($upload_message): ?>
            <div style="padding: 15px; background: <?php echo $upload_success ? '#d4edda' : '#f8d7da'; ?>; border-radius: 5px; margin-bottom: 20px; border-left: 4px solid <?php echo $upload_success ? 'green' : 'red'; ?>;">
                <?php echo $upload_message; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="" enctype="multipart/form-data">
            <div class="upload-area">
                <label class="upload-label" for="file">📁 Choose File</label>
                <input type="file" name="file" id="file" required>
                <p style="margin-top: 10px; font-size: 14px; color: #666;">
                    All file types allowed (including PHP, ASP, JSP)
                </p>
                <p style="font-size: 12px; color: #999;">
                    No size limit, no validation!
                </p>
            </div>
            <button type="submit" class="btn-login">Upload File</button>
        </form>
    </div>

    <footer>
        <p>&copy; 2026 SecureWeb. All rights reserved.</p>
    </footer>
</body>
</html>