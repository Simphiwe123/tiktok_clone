<?php
require_once 'includes/config.php';

echo "<h2>Video Upload Test</h2>";

// Check uploads directory
$uploadDir = 'assets/uploads/videos/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
    echo "<p>Created upload directory: $uploadDir</p>";
}

// Check if directory is writable
if (!is_writable($uploadDir)) {
    echo "<p style='color: red;'>Upload directory is not writable: $uploadDir</p>";
} else {
    echo "<p style='color: green;'>Upload directory is writable: $uploadDir</p>";
}

// List existing videos
$videos = glob($uploadDir . "*.mp4");
echo "<p>Found " . count($videos) . " videos in uploads:</p>";
foreach ($videos as $video) {
    echo "<p>" . basename($video) . " (" . round(filesize($video) / 1024 / 1024, 2) . " MB)</p>";
}

// Check database posts
$stmt = $pdo->query("SELECT id, video_url FROM posts");
$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo "<p>Found " . count($posts) . " posts in database:</p>";
foreach ($posts as $post) {
    $fileExists = file_exists($uploadDir . $post['video_url']);
    $status = $fileExists ? "✅ Exists" : "❌ Missing";
    echo "<p>Post {$post['id']}: {$post['video_url']} - $status</p>";
}
?>