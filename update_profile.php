<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $full_name = trim($_POST['full_name']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $bio = trim($_POST['bio']);
    
    try {
        // Handle profile picture upload
        $profile_pic = null;
        if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = 'assets/uploads/profile_pics/';
            
            // Create directory if it doesn't exist
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            // Validate image
            $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
            $file_info = finfo_open(FILEINFO_MIME_TYPE);
            $file_type = finfo_file($file_info, $_FILES['profile_pic']['tmp_name']);
            finfo_close($file_info);
            
            if (!in_array($file_type, $allowed_types)) {
                throw new Exception('Only JPEG, PNG, GIF, and WebP images are allowed.');
            }
            
            // Check file size (max 5MB)
            if ($_FILES['profile_pic']['size'] > 5 * 1024 * 1024) {
                throw new Exception('Profile picture must be less than 5MB.');
            }
            
            // Generate unique filename
            $file_extension = pathinfo($_FILES['profile_pic']['name'], PATHINFO_EXTENSION);
            $filename = 'profile_' . $user_id . '_' . time() . '.' . $file_extension;
            $target_path = $uploadDir . $filename;
            
            if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], $target_path)) {
                $profile_pic = $filename;
                
                // Delete old profile picture if exists and it's not the default
                $stmt = $pdo->prepare("SELECT profile_pic FROM users WHERE id = ?");
                $stmt->execute([$user_id]);
                $old_pic = $stmt->fetchColumn();
                
                if ($old_pic && $old_pic !== 'default.jpg' && file_exists($uploadDir . $old_pic)) {
                    unlink($uploadDir . $old_pic);
                }
            } else {
                throw new Exception('Failed to upload profile picture.');
            }
        }
        
        // Check if username or email already exists (excluding current user)
        $stmt = $pdo->prepare("SELECT id FROM users WHERE (username = ? OR email = ?) AND id != ?");
        $stmt->execute([$username, $email, $user_id]);
        if ($stmt->fetch()) {
            throw new Exception('Username or email already exists.');
        }
        
        // Update user data
        if ($profile_pic) {
            $stmt = $pdo->prepare("UPDATE users SET full_name = ?, username = ?, email = ?, bio = ?, profile_pic = ? WHERE id = ?");
            $stmt->execute([$full_name, $username, $email, $bio, $profile_pic, $user_id]);
        } else {
            $stmt = $pdo->prepare("UPDATE users SET full_name = ?, username = ?, email = ?, bio = ? WHERE id = ?");
            $stmt->execute([$full_name, $username, $email, $bio, $user_id]);
        }
        
        $_SESSION['success'] = 'Profile updated successfully!';
        
        // Update session data
        $_SESSION['username'] = $username;
        $_SESSION['full_name'] = $full_name;
        $_SESSION['email'] = $email;
        
    } catch (Exception $e) {
        $_SESSION['error'] = 'Error updating profile: ' . $e->getMessage();
    }
    
    header('Location: profile.php');
    exit();
} else {
    // If not POST request, redirect to profile
    header('Location: profile.php');
    exit();
}
?>