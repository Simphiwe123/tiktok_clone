<?php
require_once 'includes/header.php';
require_once 'includes/functions.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit();
}

// Get posts from users that the current user is following
$posts = [];
try {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT p.*, u.username, u.full_name, u.profile_pic 
        FROM posts p 
        JOIN users u ON p.user_id = u.id 
        JOIN follows f ON p.user_id = f.following_id 
        WHERE f.follower_id = ?
        ORDER BY p.created_at DESC 
        LIMIT 20
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    error_log("Following page error: " . $e->getMessage());
}
?>

<div class="header">
    <h1>Following</h1>
</div>

<div class="following-container">
    <?php if (empty($posts)): ?>
        <div style="text-align: center; padding: 40px;">
            <i class="fas fa-users" style="font-size: 60px; margin-bottom: 20px; opacity: 0.5;"></i>
            <h3>No posts from followed users</h3>
            <p>Follow some users to see their content here!</p>
            <a href="discover.php" class="btn" style="margin-top: 15px;">Discover Users</a>
        </div>
    <?php else: ?>
        <div class="feed">
            <?php foreach ($posts as $post): ?>
                <?php include 'video_card.php'; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

</div>
</div>
</body>
</html>