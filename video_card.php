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
        
        <!-- ACTION BUTTONS - FIXED -->
        <div class="video-actions">
            <!-- Like Button -->
            <?php if (isLoggedIn()): ?>
                <?php 
                $is_liked = false;
                try {
                    $is_liked = isPostLiked($_SESSION['user_id'], $post['id']);
                } catch (Exception $e) {
                    error_log("Like check error: " . $e->getMessage());
                }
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
                $comments = [];
                try {
                    $comments = getComments($post['id']);
                } catch (Exception $e) {
                    error_log("Comments error: " . $e->getMessage());
                }
                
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