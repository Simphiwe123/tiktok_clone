<?php
require_once 'includes/header.php';
require_once 'includes/functions.php';

// Get trending posts (most liked in last 7 days)
$posts = [];
try {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT p.*, u.username, u.full_name, u.profile_pic 
        FROM posts p 
        JOIN users u ON p.user_id = u.id 
        WHERE p.created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
        ORDER BY p.likes_count DESC, p.comments_count DESC 
        LIMIT 20
    ");
    $stmt->execute();
    $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    error_log("Discover page error: " . $e->getMessage());
}
?>

<div class="header">
    <h1>Discover</h1>
    <div class="search-bar">
    <i class="fas fa-search search-icon"></i>
    <input type="text" placeholder="Search videos, users, hashtags..." id="main-search">
    <button class="search-clear" type="button">
        <i class="fas fa-times"></i>
    </button>
    <!-- Search suggestions would go here -->
    <div class="search-suggestions">
        <div class="search-suggestion" data-search="dance">
            <i class="fas fa-search"></i>
            <span>dance</span>
        </div>
        <div class="search-suggestion" data-search="comedy">
            <i class="fas fa-search"></i>
            <span>comedy</span>
        </div>
        <div class="search-suggestion" data-search="music">
            <i class="fas fa-search"></i>
            <span>music</span>
        </div>
    </div>
</div>
</div>

<div class="discover-container">
    <div class="discover-categories" style="margin-bottom: 20px;">
        <div style="display: flex; gap: 10px; overflow-x: auto; padding: 10px 0;">
            <button class="btn btn-secondary active">Trending</button>
            <button class="btn btn-secondary">Music</button>
            <button class="btn btn-secondary">Gaming</button>
            <button class="btn btn-secondary">Comedy</button>
            <button class="btn btn-secondary">Sports</button>
            <button class="btn btn-secondary">Food</button>
            <button class="btn btn-secondary">Beauty</button>
            <button class="btn btn-secondary">Animals</button>
        </div>
    </div>

    <h3 style="margin-bottom: 15px;">Trending Videos</h3>
    
    <div class="feed">
        <?php if (empty($posts)): ?>
            <div style="text-align: center; padding: 40px; grid-column: 1 / -1;">
                <i class="fas fa-fire" style="font-size: 60px; margin-bottom: 20px; opacity: 0.5;"></i>
                <h3>No trending videos</h3>
                <p>Check back later for popular content!</p>
            </div>
        <?php else: ?>
            <?php foreach ($posts as $post): ?>
                <?php include 'video_card.php'; ?>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<script>
// Search functionality
document.getElementById('discover-search').addEventListener('input', function(e) {
    const searchTerm = e.target.value.toLowerCase();
    const videoCards = document.querySelectorAll('.video-card');
    
    videoCards.forEach(card => {
        const caption = card.querySelector('.video-info p').textContent.toLowerCase();
        const username = card.querySelector('.user-info h3').textContent.toLowerCase();
        
        if (caption.includes(searchTerm) || username.includes(searchTerm)) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
});

// Category filtering
document.querySelectorAll('.discover-categories .btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.discover-categories .btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        // In a real app, you would filter content by category
    });
});
</script>

</div>
</div>
</body>
</html>