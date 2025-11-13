<?php
require_once 'includes/config.php';

echo "<h2>Add Sample Posts</h2>";

try {
    // Add sample posts
    $samplePosts = [
        [2, 'sample1.mp4', 'Check out this amazing dance routine! 💃 #dance #trending', 125, 24],
        [3, 'sample2.mp4', 'Just learned this cool magic trick! 🎩 #magic #tutorial', 89, 17],
        [2, 'sample3.mp4', 'Cooking my favorite recipe! 🍳 #cooking #foodie', 210, 42]
    ];
    
    $added = 0;
    foreach ($samplePosts as $post) {
        $stmt = $pdo->prepare("INSERT IGNORE INTO posts (user_id, video_url, caption, likes_count, comments_count, created_at) VALUES (?, ?, ?, ?, ?, NOW() - INTERVAL ? HOUR)");
        $stmt->execute([$post[0], $post[1], $post[2], $post[3], $post[4], $added * 2]);
        if ($stmt->rowCount() > 0) {
            echo "<p style='color: green;'>✅ Added: {$post[2]}</p>";
            $added++;
        } else {
            echo "<p style='color: orange;'>⚠️ Already exists: {$post[2]}</p>";
        }
    }
    
    echo "<p><strong>Total posts added: $added</strong></p>";
    echo "<p><a href='index.php' class='btn'>Go to Homepage</a></p>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}
?>