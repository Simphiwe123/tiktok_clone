<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';
require_once 'includes/common.php';

// Get current user data if logged in
$current_user = null;
if (isLoggedIn()) {
    $current_user = getUser($_SESSION['user_id']);
}

// Determine active page
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TikTok Clone - <?php 
        switch($current_page) {
            case 'index.php': echo 'For You'; break;
            case 'discover.php': echo 'Discover'; break;
            case 'following.php': echo 'Following'; break;
            case 'inbox.php': echo 'Inbox'; break;
            case 'profile.php': echo 'Profile'; break;
            case 'admin.php': echo 'Admin Panel'; break;
            case 'live.php': echo 'Live'; break;
            case 'login.php': echo 'Login'; break;
            case 'register.php': echo 'Register'; break;
            default: echo 'TikTok Clone';
        }
    ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/style.css">
</head>
<body>
    <div class="container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="logo">
                <i class="fas fa-play-circle"></i>
                <h1>TikTok</h1>
            </div>
            <ul class="nav-links">
                <li>
                    <a href="<?php echo SITE_URL; ?>/index.php" class="<?php echo $current_page == 'index.php' ? 'active' : ''; ?>">
                        <i class="fas fa-home"></i> 
                        <span>For You</span>
                    </a>
                </li>
                <li>
                    <a href="<?php echo SITE_URL; ?>/discover.php" class="<?php echo $current_page == 'discover.php' ? 'active' : ''; ?>">
                        <i class="fas fa-compass"></i> 
                        <span>Discover</span>
                    </a>
                </li>
                <li>
                    <a href="<?php echo SITE_URL; ?>/following.php" class="<?php echo $current_page == 'following.php' ? 'active' : ''; ?>">
                        <i class="fas fa-users"></i> 
                        <span>Following</span>
                    </a>
                </li>
                <li>
                    <a href="<?php echo SITE_URL; ?>/inbox.php" class="<?php echo $current_page == 'inbox.php' ? 'active' : ''; ?>">
                        <i class="fas fa-comment-dots"></i> 
                        <span>Inbox</span>
                    </a>
                </li>
                <li>
                    <a href="<?php echo SITE_URL; ?>/profile.php" class="<?php echo $current_page == 'profile.php' ? 'active' : ''; ?>">
                        <i class="fas fa-user"></i> 
                        <span>Profile</span>
                    </a>
                </li>
                <?php if (isAdmin()): ?>
                <li>
                    <a href="<?php echo SITE_URL; ?>/admin.php" class="<?php echo $current_page == 'admin.php' ? 'active' : ''; ?>">
                        <i class="fas fa-cog"></i> 
                        <span>Admin Panel</span>
                    </a>
                </li>
                <?php endif; ?>
                <li>
                    <a href="<?php echo SITE_URL; ?>/live.php" class="<?php echo $current_page == 'live.php' ? 'active' : ''; ?>">
                        <i class="fas fa-broadcast-tower"></i> 
                        <span>Live</span>
                    </a>
                </li>
            </ul>
            <div class="profile-section">
                <?php if (isLoggedIn() && $current_user): ?>
                    <div class="profile-info">
                        <div class="profile-img">
                            <?php 
                            if (!empty($current_user['profile_pic']) && $current_user['profile_pic'] !== 'default.jpg') {
                                echo '<img src="assets/uploads/profile_pics/' . htmlspecialchars($current_user['profile_pic']) . '" alt="Profile Picture">';
                            } else {
                                echo strtoupper(substr($current_user['username'], 0, 2));
                            }
                            ?>
                        </div>
                        <div class="user-details">
                            <h3><?php echo htmlspecialchars($current_user['full_name']); ?></h3>
                            <p>@<?php echo htmlspecialchars($current_user['username']); ?></p>
                        </div>
                    </div>
                    <a href="logout.php" class="logout-btn">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                <?php else: ?>
                    <div class="profile-info">
                        <div class="profile-img">G</div>
                        <div class="user-details">
                            <h3>Guest User</h3>
                            <p>@guest</p>
                        </div>
                    </div>
                    <div class="auth-buttons">
                        <a href="login.php" class="btn" style="margin-bottom: 10px; width: 100%; text-align: center;">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </a>
                        <a href="register.php" class="btn btn-secondary" style="width: 100%; text-align: center;">
                            <i class="fas fa-user-plus"></i> Register
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <?php 
            // Display success/error messages from session
            if (isset($_SESSION['success'])): 
            ?>
                <div class="notification success" style="background: #4CAF50; color: white; padding: 12px 20px; border-radius: 8px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                    <i class="fas fa-check-circle"></i>
                    <span><?php echo htmlspecialchars($_SESSION['success']); ?></span>
                    <button onclick="this.parentElement.remove()" style="margin-left: auto; background: none; border: none; color: white; cursor: pointer;">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <?php unset($_SESSION['success']); ?>
            <?php endif; ?>

            <?php if (isset($_SESSION['error'])): ?>
                <div class="notification error" style="background: #f44336; color: white; padding: 12px 20px; border-radius: 8px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                    <i class="fas fa-exclamation-triangle"></i>
                    <span><?php echo htmlspecialchars($_SESSION['error']); ?></span>
                    <button onclick="this.parentElement.remove()" style="margin-left: auto; background: none; border: none; color: white; cursor: pointer;">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>