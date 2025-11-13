<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

// Test if buttons work
echo "<h2>Button Functionality Test</h2>";

// Test database connection
try {
    $stmt = $pdo->query("SELECT 1");
    echo "<p style='color: green;'>✅ Database connection working</p>";
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Database connection failed: " . $e->getMessage() . "</p>";
}

// Test if user is logged in
if (isLoggedIn()) {
    echo "<p style='color: green;'>✅ User is logged in (ID: {$_SESSION['user_id']})</p>";
} else {
    echo "<p style='color: orange;'>⚠️ User not logged in (some features disabled)</p>";
}

// Test posts existence
$posts = getPosts(1);
if (!empty($posts)) {
    echo "<p style='color: green;'>✅ Posts found in database</p>";
    echo "<pre>First post: " . print_r($posts[0], true) . "</pre>";
} else {
    echo "<p style='color: red;'>❌ No posts found in database</p>";
}

// Test like functionality
if (isLoggedIn() && !empty($posts)) {
    $post_id = $posts[0]['id'];
    $is_liked = isPostLiked($_SESSION['user_id'], $post_id);
    echo "<p>Like status for post $post_id: " . ($is_liked ? 'Liked' : 'Not liked') . "</p>";
}
?>

<div style="margin-top: 20px; padding: 20px; background: #333; border-radius: 10px;">
    <h3>Test Video Card</h3>
    <?php 
    if (!empty($posts)) {
        include 'video_card.php'; 
    } else {
        echo "<p>No posts to display</p>";
    }
    ?>
</div>