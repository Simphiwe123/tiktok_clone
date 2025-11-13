<?php
require_once 'config.php';

// Post functions
function createPost($user_id, $video_url, $caption) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("INSERT INTO posts (user_id, video_url, caption) VALUES (?, ?, ?)");
        return $stmt->execute([$user_id, $video_url, $caption]);
    } catch (PDOException $e) {
        error_log("Error creating post: " . $e->getMessage());
        return false;
    }
}

function getPosts($limit = 10, $offset = 0) {
    global $pdo;
    
    // Convert parameters to integers to ensure proper binding
    $limit = (int)$limit;
    $offset = (int)$offset;
    
    try {
        $stmt = $pdo->prepare("
            SELECT p.*, u.username, u.full_name, u.profile_pic 
            FROM posts p 
            JOIN users u ON p.user_id = u.id 
            ORDER BY p.created_at DESC 
            LIMIT :limit OFFSET :offset
        ");
        
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error getting posts: " . $e->getMessage());
        return [];
    }
}

function likePost($user_id, $post_id) {
    global $pdo;
    
    try {
        // Check if already liked
        $stmt = $pdo->prepare("SELECT id FROM likes WHERE user_id = ? AND post_id = ?");
        $stmt->execute([$user_id, $post_id]);
        
        if (!$stmt->fetch()) {
            $stmt = $pdo->prepare("INSERT INTO likes (user_id, post_id) VALUES (?, ?)");
            $stmt->execute([$user_id, $post_id]);
            
            // Update likes count
            $stmt = $pdo->prepare("UPDATE posts SET likes_count = likes_count + 1 WHERE id = ?");
            $stmt->execute([$post_id]);
            
            return true;
        }
        return false;
    } catch (PDOException $e) {
        error_log("Error liking post: " . $e->getMessage());
        return false;
    }
}

function unlikePost($user_id, $post_id) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("DELETE FROM likes WHERE user_id = ? AND post_id = ?");
        $stmt->execute([$user_id, $post_id]);
        
        // Update likes count
        $stmt = $pdo->prepare("UPDATE posts SET likes_count = likes_count - 1 WHERE id = ?");
        $stmt->execute([$post_id]);
        
        return true;
    } catch (PDOException $e) {
        error_log("Error unliking post: " . $e->getMessage());
        return false;
    }
}

function addComment($user_id, $post_id, $comment_text) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("INSERT INTO comments (user_id, post_id, comment_text) VALUES (?, ?, ?)");
        $stmt->execute([$user_id, $post_id, $comment_text]);
        
        // Update comments count
        $stmt = $pdo->prepare("UPDATE posts SET comments_count = comments_count + 1 WHERE id = ?");
        $stmt->execute([$post_id]);
        
        return $pdo->lastInsertId();
    } catch (PDOException $e) {
        error_log("Error adding comment: " . $e->getMessage());
        return false;
    }
}

function getComments($post_id) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("
            SELECT c.*, u.username, u.full_name, u.profile_pic 
            FROM comments c 
            JOIN users u ON c.user_id = u.id 
            WHERE c.post_id = ? 
            ORDER BY c.created_at DESC
        ");
        $stmt->execute([$post_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error getting comments: " . $e->getMessage());
        return [];
    }
}

// Follow functions
function followUser($follower_id, $following_id) {
    global $pdo;
    
    try {
        // Check if already following
        $stmt = $pdo->prepare("SELECT id FROM follows WHERE follower_id = ? AND following_id = ?");
        $stmt->execute([$follower_id, $following_id]);
        
        if (!$stmt->fetch()) {
            $stmt = $pdo->prepare("INSERT INTO follows (follower_id, following_id) VALUES (?, ?)");
            $stmt->execute([$follower_id, $following_id]);
            
            // Update counts
            $stmt = $pdo->prepare("UPDATE users SET followers_count = followers_count + 1 WHERE id = ?");
            $stmt->execute([$following_id]);
            
            $stmt = $pdo->prepare("UPDATE users SET following_count = following_count + 1 WHERE id = ?");
            $stmt->execute([$follower_id]);
            
            return true;
        }
        return false;
    } catch (PDOException $e) {
        error_log("Error following user: " . $e->getMessage());
        return false;
    }
}

function unfollowUser($follower_id, $following_id) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("DELETE FROM follows WHERE follower_id = ? AND following_id = ?");
        $stmt->execute([$follower_id, $following_id]);
        
        // Update counts
        $stmt = $pdo->prepare("UPDATE users SET followers_count = followers_count - 1 WHERE id = ?");
        $stmt->execute([$following_id]);
        
        $stmt = $pdo->prepare("UPDATE users SET following_count = following_count - 1 WHERE id = ?");
        $stmt->execute([$follower_id]);
        
        return true;
    } catch (PDOException $e) {
        error_log("Error unfollowing user: " . $e->getMessage());
        return false;
    }
}

function isFollowing($follower_id, $following_id) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT id FROM follows WHERE follower_id = ? AND following_id = ?");
        $stmt->execute([$follower_id, $following_id]);
        return $stmt->fetch() ? true : false;
    } catch (PDOException $e) {
        error_log("Error checking follow status: " . $e->getMessage());
        return false;
    }
}

function isPostLiked($user_id, $post_id) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT id FROM likes WHERE user_id = ? AND post_id = ?");
        $stmt->execute([$user_id, $post_id]);
        return $stmt->fetch() ? true : false;
    } catch (PDOException $e) {
        error_log("Error checking like status: " . $e->getMessage());
        return false;
    }
}

// Message functions
function sendMessage($sender_id, $receiver_id, $message_text) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("INSERT INTO messages (sender_id, receiver_id, message_text) VALUES (?, ?, ?)");
        return $stmt->execute([$sender_id, $receiver_id, $message_text]);
    } catch (PDOException $e) {
        error_log("Error sending message: " . $e->getMessage());
        return false;
    }
}

function getConversation($user1_id, $user2_id) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("
            SELECT m.*, u.username as sender_username 
            FROM messages m 
            JOIN users u ON m.sender_id = u.id 
            WHERE (sender_id = ? AND receiver_id = ?) OR (sender_id = ? AND receiver_id = ?) 
            ORDER BY m.created_at ASC
        ");
        $stmt->execute([$user1_id, $user2_id, $user2_id, $user1_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error getting conversation: " . $e->getMessage());
        return [];
    }
}

function getConversationUsers($user_id) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("
            SELECT DISTINCT u.id, u.username, u.full_name, u.profile_pic 
            FROM users u 
            JOIN messages m ON (u.id = m.sender_id OR u.id = m.receiver_id) 
            WHERE (m.sender_id = ? OR m.receiver_id = ?) AND u.id != ?
            ORDER BY m.created_at DESC
        ");
        $stmt->execute([$user_id, $user_id, $user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error getting conversation users: " . $e->getMessage());
        return [];
    }
}

// Admin functions
function createAd($title, $description, $image_url, $target_url, $created_by) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("INSERT INTO ads (title, description, image_url, target_url, created_by) VALUES (?, ?, ?, ?, ?)");
        return $stmt->execute([$title, $description, $image_url, $target_url, $created_by]);
    } catch (PDOException $e) {
        error_log("Error creating ad: " . $e->getMessage());
        return false;
    }
}

function getAds($active_only = true) {
    global $pdo;
    try {
        if ($active_only) {
            $stmt = $pdo->prepare("SELECT * FROM ads WHERE is_active = TRUE ORDER BY created_at DESC");
        } else {
            $stmt = $pdo->prepare("SELECT * FROM ads ORDER BY created_at DESC");
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error getting ads: " . $e->getMessage());
        return [];
    }
}

function getAllUsers() {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT id, username, email, full_name, profile_pic, followers_count, created_at FROM users ORDER BY created_at DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error getting users: " . $e->getMessage());
        return [];
    }
}

// Live stream functions
function startLiveStream($user_id, $stream_title, $stream_url) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("INSERT INTO live_streams (user_id, stream_title, stream_url, is_live) VALUES (?, ?, ?, TRUE)");
        return $stmt->execute([$user_id, $stream_title, $stream_url]);
    } catch (PDOException $e) {
        error_log("Error starting live stream: " . $e->getMessage());
        return false;
    }
}

function getLiveStreams() {
    global $pdo;
    try {
        $stmt = $pdo->prepare("
            SELECT ls.*, u.username, u.full_name, u.profile_pic 
            FROM live_streams ls 
            JOIN users u ON ls.user_id = u.id 
            WHERE ls.is_live = TRUE 
            ORDER BY ls.viewers_count DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error getting live streams: " . $e->getMessage());
        return [];
    }
}
?>