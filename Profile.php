<?php
require_once 'includes/header.php';
require_once 'includes/functions.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit();
}

$current_user = getUser($_SESSION['user_id']);

// Get user's posts
global $pdo;
$stmt = $pdo->prepare("
    SELECT p.*, u.username, u.full_name, u.profile_pic 
    FROM posts p 
    JOIN users u ON p.user_id = u.id 
    WHERE p.user_id = ?
    ORDER BY p.created_at DESC
");
$stmt->execute([$_SESSION['user_id']]);
$user_posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="header">
    <h1>My Profile</h1>
</div>

<div class="profile-container" style="background: var(--card-bg); border-radius: 10px; padding: 20px; margin-bottom: 20px;">
    <div class="profile-header" style="display: flex; align-items: center; margin-bottom: 20px;">
        <div class="profile-img-large" style="width: 80px; height: 80px; border-radius: 50%; background: var(--primary-color); display: flex; align-items: center; justify-content: center; font-size: 24px; font-weight: bold; margin-right: 20px; overflow: hidden;">
            <?php 
            if (!empty($current_user['profile_pic']) && $current_user['profile_pic'] !== 'default.jpg') {
                echo '<img src="assets/uploads/profile_pics/' . htmlspecialchars($current_user['profile_pic']) . '" style="width: 100%; height: 100%; object-fit: cover;">';
            } else {
                echo strtoupper(substr($current_user['username'], 0, 2));
            }
            ?>
        </div>
        <div>
            <h2><?php echo htmlspecialchars($current_user['full_name']); ?></h2>
            <p style="color: var(--gray-color);">@<?php echo htmlspecialchars($current_user['username']); ?></p>
            <div style="display: flex; gap: 20px; margin-top: 10px;">
                <div>
                    <strong><?php echo $current_user['followers_count']; ?></strong>
                    <span style="color: var(--gray-color);">Followers</span>
                </div>
                <div>
                    <strong><?php echo $current_user['following_count']; ?></strong>
                    <span style="color: var(--gray-color);">Following</span>
                </div>
                <div>
                    <strong><?php echo count($user_posts); ?></strong>
                    <span style="color: var(--gray-color);">Posts</span>
                </div>
            </div>
        </div>
    </div>

    <?php if (!empty($current_user['bio'])): ?>
        <div class="profile-bio" style="margin-bottom: 20px; padding: 15px; background: #333; border-radius: 8px;">
            <p style="margin: 0; line-height: 1.5;"><?php echo htmlspecialchars($current_user['bio']); ?></p>
        </div>
    <?php endif; ?>

    <div class="profile-actions">
        <button class="btn" onclick="document.getElementById('edit-profile-modal').style.display='block'">
            <i class="fas fa-edit"></i> Edit Profile
        </button>
    </div>
</div>

<div class="profile-posts">
    <h3 style="margin-bottom: 15px;">My Posts</h3>
    <?php if (empty($user_posts)): ?>
        <div style="text-align: center; padding: 40px; background: var(--card-bg); border-radius: 10px;">
            <i class="fas fa-video" style="font-size: 60px; margin-bottom: 20px; opacity: 0.5;"></i>
            <h4>No posts yet</h4>
            <p>Share your first video to get started!</p>
            <button class="btn" onclick="document.getElementById('upload-modal').style.display='block'" style="margin-top: 15px;">
                <i class="fas fa-plus"></i> Upload Video
            </button>
        </div>
    <?php else: ?>
        <div class="feed">
            <?php foreach ($user_posts as $post): ?>
                <div class="video-card">
                    <div class="video-thumbnail" data-video-src="<?php echo htmlspecialchars($post['video_url']); ?>">
                        <!-- Video player will be inserted here by JavaScript -->
                        <div class="video-placeholder" style="width: 100%; height: 100%; background: linear-gradient(45deg, #ff0050, #00f2ea); display: flex; align-items: center; justify-content: center; color: white; border-radius: 10px;">
                            <div style="text-align: center;">
                                <i class="fas fa-play-circle" style="font-size: 40px; margin-bottom: 10px;"></i>
                                <br>
                                <span style="font-size: 12px;">Loading video...</span>
                            </div>
                        </div>
                    </div>
                    <div class="video-info">
                        <div class="video-header">
                            <div class="user-avatar">
                                <?php echo strtoupper(substr($post['username'], 0, 2)); ?>
                            </div>
                            <div class="user-info">
                                <h3><?php echo htmlspecialchars($post['full_name']); ?></h3>
                                <p>@<?php echo htmlspecialchars($post['username']); ?> · <?php echo time_elapsed_string($post['created_at']); ?></p>
                            </div>
                        </div>
                        <p><?php echo htmlspecialchars($post['caption']); ?></p>
                        <div class="video-actions">
                            <div class="action-btn">
                                <i class="far fa-heart"></i>
                                <span><?php echo $post['likes_count']; ?></span>
                            </div>
                            <div class="action-btn">
                                <i class="far fa-comment"></i>
                                <span><?php echo $post['comments_count']; ?></span>
                            </div>
                            <div class="action-btn">
                                <i class="far fa-share-square"></i>
                                <span>Share</span>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<!-- Edit Profile Modal -->
<div id="edit-profile-modal" class="modal" style="display: none;">
    <div class="modal-content">
        <h2>Edit Profile</h2>
        <form action="update_profile.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Profile Picture</label>
                <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px;">
                    <div class="profile-img-large" style="width: 80px; height: 80px; border-radius: 50%; background: var(--primary-color); display: flex; align-items: center; justify-content: center; font-size: 24px; font-weight: bold; overflow: hidden;">
                        <?php 
                        if (!empty($current_user['profile_pic']) && $current_user['profile_pic'] !== 'default.jpg') {
                            echo '<img src="assets/uploads/profile_pics/' . htmlspecialchars($current_user['profile_pic']) . '" style="width: 100%; height: 100%; object-fit: cover;">';
                        } else {
                            echo strtoupper(substr($current_user['username'], 0, 2));
                        }
                        ?>
                    </div>
                    <div style="flex: 1;">
                        <input type="file" name="profile_pic" accept="image/*" style="color: var(--light-color); width: 100%; padding: 8px; border-radius: 5px; border: 1px solid #444; background: #333;">
                        <small style="color: var(--gray-color); display: block; margin-top: 5px;">Max 5MB, JPG, PNG, GIF, WebP</small>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="full_name" value="<?php echo htmlspecialchars($current_user['full_name']); ?>" required>
            </div>
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" value="<?php echo htmlspecialchars($current_user['username']); ?>" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="<?php echo htmlspecialchars($current_user['email']); ?>" required>
            </div>
            <div class="form-group">
                <label>Bio</label>
                <textarea name="bio" rows="3" placeholder="Tell us about yourself..." style="width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #444; background: #333; color: white;"><?php echo htmlspecialchars($current_user['bio'] ?? ''); ?></textarea>
            </div>
            <div class="form-group" style="display: flex; gap: 10px;">
                <button type="submit" class="btn">Update Profile</button>
                <button type="button" class="btn btn-secondary" onclick="document.getElementById('edit-profile-modal').style.display='none'">Cancel</button>
            </div>
        </form>
    </div>
</div>

<!-- Upload Modal -->
<div id="upload-modal" class="modal" style="display: none;">
    <div class="modal-content">
        <h2>Upload Video</h2>
        <form action="upload.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Select Video</label>
                <input type="file" name="video" accept="video/*" required style="color: var(--light-color);">
            </div>
            <div class="form-group">
                <label>Caption</label>
                <textarea name="caption" placeholder="Add a caption..." rows="3" style="width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #444; background: #333; color: white;"></textarea>
            </div>
            <div class="form-group" style="display: flex; gap: 10px;">
                <button type="submit" class="btn">Upload</button>
                <button type="button" class="btn btn-secondary" onclick="document.getElementById('upload-modal').style.display='none'">Cancel</button>
            </div>
        </form>
    </div>
</div>

<script src="<?php echo SITE_URL; ?>/assets/js/script.js"></script>
<script>
// Simple modal close functionality
document.getElementById('edit-profile-modal').addEventListener('click', function(e) {
    if (e.target === this) {
        this.style.display = 'none';
    }
});

document.getElementById('upload-modal').addEventListener('click', function(e) {
    if (e.target === this) {
        this.style.display = 'none';
    }
});

// Profile picture preview
document.querySelector('input[name="profile_pic"]').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const profileImg = document.querySelector('.profile-img-large');
            profileImg.innerHTML = `<img src="${e.target.result}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">`;
        }
        reader.readAsDataURL(file);
    }
});
</script>

</div>
</div>
</body>
</html>