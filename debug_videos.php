<?php
require_once 'includes/config.php';

echo "<h2>Video Debug Information</h2>";

// Check uploads directory
$uploadDir = 'assets/uploads/videos/';
echo "<h3>Upload Directory: $uploadDir</h3>";

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
    echo "<p style='color: orange;'>Created upload directory</p>";
}

// Check if directory is writable
if (!is_writable($uploadDir)) {
    echo "<p style='color: red;'>❌ Upload directory is NOT writable</p>";
} else {
    echo "<p style='color: green;'>✅ Upload directory is writable</p>";
}

// List existing videos
$videos = glob($uploadDir . "*.mp4");
echo "<h3>Videos in uploads directory (" . count($videos) . "):</h3>";
foreach ($videos as $video) {
    $fileSize = round(filesize($video) / 1024 / 1024, 2);
    echo "<p>📹 " . basename($video) . " ($fileSize MB)</p>";
}

// Check database posts
echo "<h3>Posts in Database:</h3>";
try {
    $stmt = $pdo->query("SELECT id, user_id, video_url, caption FROM posts ORDER BY created_at DESC");
    $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($posts)) {
        echo "<p style='color: red;'>❌ No posts found in database!</p>";
        
        // Add sample posts
        echo "<h3>Adding Sample Posts...</h3>";
        $samplePosts = [
            [2, 'sample1.mp4', 'Check out this amazing dance routine! 💃 #dance'],
            [3, 'sample2.mp4', 'Just learned this cool magic trick! 🎩 #magic'],
            [2, 'sample3.mp4', 'Cooking my favorite recipe! 🍳 #cooking']
        ];
        
        foreach ($samplePosts as $post) {
            $stmt = $pdo->prepare("INSERT INTO posts (user_id, video_url, caption, created_at) VALUES (?, ?, ?, NOW())");
            $stmt->execute($post);
            echo "<p>✅ Added post: {$post[2]}</p>";
        }
    } else {
        foreach ($posts as $post) {
            $fileExists = file_exists($uploadDir . $post['video_url']);
            $status = $fileExists ? "✅ Exists" : "❌ Missing";
            echo "<p>Post {$post['id']}: {$post['video_url']} - $status</p>";
        }
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>Database error: " . $e->getMessage() . "</p>";
}

// Test video file creation
echo "<h3>Creating Test Video Files...</h3>";
$testVideos = ['sample1.mp4', 'sample2.mp4', 'sample3.mp4'];
foreach ($testVideos as $testVideo) {
    $testPath = $uploadDir . $testVideo;
    if (!file_exists($testPath)) {
        // Create a simple text file as placeholder (in real app, use actual videos)
        file_put_contents($testPath, "This is a placeholder video file: $testVideo");
        echo "<p>✅ Created placeholder: $testVideo</p>";
    } else {
        echo "<p>📹 Already exists: $testVideo</p>";
    }
}
?>