<?php
require_once 'includes/header.php';
require_once 'includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isLoggedIn()) {
    if (isset($_POST['like_post'])) {
        likePost($_SESSION['user_id'], $_POST['post_id']);
        header("Location: index.php");
        exit();
    } elseif (isset($_POST['unlike_post'])) {
        unlikePost($_SESSION['user_id'], $_POST['post_id']);
        header("Location: index.php");
        exit();
    } elseif (isset($_POST['comment'])) {
        addComment($_SESSION['user_id'], $_POST['post_id'], $_POST['comment_text']);
        header("Location: index.php");
        exit();
    } elseif (isset($_POST['follow'])) {
        followUser($_SESSION['user_id'], $_POST['user_id']);
        header("Location: index.php");
        exit();
    } elseif (isset($_POST['unfollow'])) {
        unfollowUser($_SESSION['user_id'], $_POST['user_id']);
        header("Location: index.php");
        exit();
    }
}

// Get posts with error handling
try {
    $posts = getPosts(20);
    error_log("Retrieved " . count($posts) . " posts from database");
} catch (Exception $e) {
    error_log("Error getting posts: " . $e->getMessage());
    $posts = [];
}
?>

<div class="header">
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
    <div class="user-actions">
        <?php if (isLoggedIn()): ?>
            <button class="btn" onclick="document.getElementById('upload-modal').style.display='block'">
                <i class="fas fa-plus"></i> Upload
            </button>
            <a href="live.php" class="btn"><i class="fas fa-broadcast-tower"></i> Go Live</a>
        <?php else: ?>
            <a href="login.php" class="btn">Login</a>
            <a href="register.php" class="btn btn-secondary">Register</a>
        <?php endif; ?>
    </div>
</div>

<!-- Video Feed -->
<div class="feed">
    <?php if (empty($posts)): ?>
        <div style="text-align: center; padding: 40px; grid-column: 1 / -1;">
            <i class="fas fa-video" style="font-size: 60px; margin-bottom: 20px; opacity: 0.5;"></i>
            <h3>No videos yet</h3>
            <p>Be the first to upload a video!</p>
            <?php if (isAdmin()): ?>
            <div style="margin-top: 20px;">
                <a href="debug_posts.php" class="btn" style="margin: 5px;">Add Sample Posts</a>
            </div>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <?php foreach ($posts as $post): ?>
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
                        
                        <?php if (isLoggedIn() && $_SESSION['user_id'] != $post['user_id']): ?>
                            <div class="follow-button">
                                <?php if (isFollowing($_SESSION['user_id'], $post['user_id'])): ?>
                                    <form method="POST" class="follow-form">
                                        <input type="hidden" name="user_id" value="<?php echo $post['user_id']; ?>">
                                        <button type="submit" name="unfollow" class="btn btn-secondary">
                                            <i class="fas fa-user-minus"></i> Unfollow
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <form method="POST" class="follow-form">
                                        <input type="hidden" name="user_id" value="<?php echo $post['user_id']; ?>">
                                        <button type="submit" name="follow" class="btn">
                                            <i class="fas fa-user-plus"></i> Follow
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <p class="video-caption"><?php echo htmlspecialchars($post['caption']); ?></p>
                    
                    <!-- ACTION BUTTONS -->
                    <div class="video-actions">
                        <!-- Like Button -->
                        <?php if (isLoggedIn()): ?>
                            <?php 
                            $is_liked = isPostLiked($_SESSION['user_id'], $post['id']);
                            ?>
                            <form method="POST" class="action-form">
                                <input type="hidden" name="post_id" value="<?php echo $post['id']; ?>">
                                <button type="submit" name="<?php echo $is_liked ? 'unlike_post' : 'like_post'; ?>" 
                                        class="action-btn <?php echo $is_liked ? 'liked' : ''; ?>" 
                                        data-post-id="<?php echo $post['id']; ?>">
                                    <i class="<?php echo $is_liked ? 'fas' : 'far'; ?> fa-heart"></i>
                                    <span class="action-count"><?php echo $post['likes_count']; ?></span>
                                </button>
                            </form>
                        <?php else: ?>
                            <div class="action-btn" onclick="showLoginPrompt()">
                                <i class="far fa-heart"></i>
                                <span class="action-count"><?php echo $post['likes_count']; ?></span>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Comment Button -->
                        <button class="action-btn comment-btn" data-post-id="<?php echo $post['id']; ?>">
                            <i class="far fa-comment"></i>
                            <span class="action-count"><?php echo $post['comments_count']; ?></span>
                        </button>
                        
                        <!-- Share Button -->
                        <button class="action-btn share-btn" data-post-id="<?php echo $post['id']; ?>">
                            <i class="far fa-share-square"></i>
                            <span class="action-text">Share</span>
                        </button>
                        
                        <!-- Download Button -->
                        <button class="action-btn download-btn" data-post-id="<?php echo $post['id']; ?>">
                            <i class="far fa-arrow-alt-circle-down"></i>
                            <span class="action-text">Download</span>
                        </button>
                    </div>
                    
                    <!-- Comments Section -->
                    <div id="comments-<?php echo $post['id']; ?>" class="comments-section" style="display: none;">
                        <div class="comments-list">
                            <?php
                            $comments = getPostComments($post['id']);
                            if (empty($comments)): ?>
                                <p class="no-comments">No comments yet. Be the first to comment!</p>
                            <?php else: ?>
                                <?php foreach ($comments as $comment): ?>
                                    <div class="comment">
                                        <strong class="comment-username">@<?php echo htmlspecialchars($comment['username']); ?>:</strong>
                                        <span class="comment-text"><?php echo htmlspecialchars($comment['comment_text']); ?></span>
                                        <small class="comment-time"><?php echo time_elapsed_string($comment['created_at']); ?></small>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                        
                        <?php if (isLoggedIn()): ?>
                        <form method="POST" class="comment-form">
                            <input type="hidden" name="post_id" value="<?php echo $post['id']; ?>">
                            <div class="comment-input-group">
                                <input type="text" name="comment_text" placeholder="Add a comment..." required 
                                       class="comment-input">
                                <button type="submit" name="comment" class="btn comment-submit">
                                    <i class="fas fa-paper-plane"></i>
                                </button>
                            </div>
                        </form>
                        <?php else: ?>
                        <div class="login-to-comment">
                            <a href="login.php" class="btn">Login to comment</a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Upload Modal -->
<div id="upload-modal" class="modal" style="display: none;">
    <div class="modal-content">
        <h2>Upload Video</h2>
        <form action="upload.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Select Video</label>
                <input type="file" name="video" accept="video/*" required>
            </div>
            <div class="form-group">
                <label>Caption</label>
                <textarea name="caption" placeholder="Add a caption..." rows="3"></textarea>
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
document.getElementById('upload-modal').addEventListener('click', function(e) {
    if (e.target === this) {
        this.style.display = 'none';
    }
});

function showLoginPrompt() {
    alert('Please login to like videos!');
    window.location.href = 'login.php';
}
</script>

</div>
</div>
</body>
</html>