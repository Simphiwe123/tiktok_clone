<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['video'])) {
    $uploadDir = 'assets/uploads/videos/';
    
    // Create upload directory if it doesn't exist
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    
    $fileName = time() . '_' . uniqid() . '.mp4';
    $targetFilePath = $uploadDir . $fileName;
    
    // Check if file is a video
    $videoFileType = strtolower(pathinfo($_FILES['video']['name'], PATHINFO_EXTENSION));
    $allowedTypes = array('mp4', 'avi', 'mov', 'wmv', 'flv', 'webm');
    
    // Check file size (max 50MB)
    if ($_FILES['video']['size'] > 50000000) {
        $_SESSION['error'] = 'File too large. Maximum size is 50MB.';
        header('Location: index.php');
        exit();
    } elseif (in_array($videoFileType, $allowedTypes)) {
        if (move_uploaded_file($_FILES['video']['tmp_name'], $targetFilePath)) {
            // Save to database
            $caption = $_POST['caption'] ?? '';
            require_once 'includes/functions.php';
            if (createPost($_SESSION['user_id'], $fileName, $caption)) {
                $_SESSION['success'] = 'Video uploaded successfully!';
                header('Location: index.php');
                exit();
            } else {
                $_SESSION['error'] = "Failed to save post to database";
                // Delete the uploaded file if database insert failed
                unlink($targetFilePath);
            }
        } else {
            $_SESSION['error'] = "Sorry, there was an error uploading your file.";
        }
    } else {
        $_SESSION['error'] = "Sorry, only video files are allowed. Supported formats: MP4, AVI, MOV, WMV, FLV, WebM";
    }
}

header('Location: index.php');
exit();
?>