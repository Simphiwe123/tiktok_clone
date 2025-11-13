<?php
require_once 'includes/header.php';
require_once 'includes/functions.php';

if (!isAdmin()) {
    header('Location: index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['create_ad'])) {
        createAd(
            $_POST['title'],
            $_POST['description'],
            $_POST['image_url'],
            $_POST['target_url'],
            $_SESSION['user_id']
        );
    } elseif (isset($_POST['toggle_ad'])) {
        global $pdo;
        $stmt = $pdo->prepare("UPDATE ads SET is_active = NOT is_active WHERE id = ?");
        $stmt->execute([$_POST['ad_id']]);
    }
}

$users = getAllUsers();
$ads = getAds(false);
?>

<div class="admin-panel">
    <div class="admin-header">
        <h2>Admin Dashboard</h2>
    </div>
    
    <div class="admin-tabs">
        <div class="admin-tab active" data-tab="users">Manage Users</div>
        <div class="admin-tab" data-tab="ads">Manage Ads</div>
        <div class="admin-tab" data-tab="analytics">Analytics</div>
    </div>
    
    <!-- Users Tab -->
    <div class="admin-content active" id="users-tab">
        <h3>User Management</h3>
        <div class="form-group">
            <input type="text" placeholder="Search users...">
        </div>
        <div class="user-list">
            <?php foreach ($users as $user): ?>
                <div class="user-card">
                    <div class="user-card-header">
                        <div class="user-avatar">
                            <?php echo strtoupper(substr($user['username'], 0, 2)); ?>
                        </div>
                        <div>
                            <h4><?php echo htmlspecialchars($user['full_name']); ?></h4>
                            <p>@<?php echo htmlspecialchars($user['username']); ?></p>
                        </div>
                    </div>
                    <p>Followers: <?php echo number_format($user['followers_count']); ?></p>
                    <p>Joined: <?php echo date('M j, Y', strtotime($user['created_at'])); ?></p>
                    <div class="user-card-actions">
                        <button class="btn btn-secondary">Edit</button>
                        <a href="inbox.php?user_id=<?php echo $user['id']; ?>" class="btn">Message</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    
    <!-- Ads Tab -->
    <div class="admin-content" id="ads-tab">
        <h3>Ad Management</h3>
        <button class="btn" onclick="document.getElementById('create-ad-modal').style.display='block'">
            Create New Ad
        </button>
        
        <div class="ad-list" style="margin-top: 20px;">
            <?php foreach ($ads as $ad): ?>
                <div class="ad-card">
                    <div class="ad-card-header">
                        <h4><?php echo htmlspecialchars($ad['title']); ?></h4>
                        <span style="margin-left: auto; color: <?php echo $ad['is_active'] ? 'green' : 'red'; ?>">
                            <?php echo $ad['is_active'] ? 'Active' : 'Inactive'; ?>
                        </span>
                    </div>
                    <p><?php echo htmlspecialchars($ad['description']); ?></p>
                    <div class="ad-card-actions">
                        <button class="btn btn-secondary">Edit</button>
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="ad_id" value="<?php echo $ad['id']; ?>">
                            <button type="submit" name="toggle_ad" class="btn">
                                <?php echo $ad['is_active'] ? 'Pause' : 'Activate'; ?>
                            </button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    
    <!-- Analytics Tab -->
    <div class="admin-content" id="analytics-tab">
        <h3>Platform Analytics</h3>
        <div class="form-group">
            <label>Date Range</label>
            <select>
                <option>Last 7 days</option>
                <option>Last 30 days</option>
                <option>Last 90 days</option>
            </select>
        </div>
        
        <div class="stats" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-top: 20px;">
            <?php
            global $pdo;
            
            // Total users
            $stmt = $pdo->query("SELECT COUNT(*) as total FROM users");
            $total_users = $stmt->fetch()['total'];
            
            // Total posts
            $stmt = $pdo->query("SELECT COUNT(*) as total FROM posts");
            $total_posts = $stmt->fetch()['total'];
            
            // Total likes
            $stmt = $pdo->query("SELECT COUNT(*) as total FROM likes");
            $total_likes = $stmt->fetch()['total'];
            
            // Active live streams
            $stmt = $pdo->query("SELECT COUNT(*) as total FROM live_streams WHERE is_live = TRUE");
            $active_live = $stmt->fetch()['total'];
            ?>
            
            <div class="stat-card" style="background: #333; padding: 20px; border-radius: 8px; text-align: center;">
                <h4>Total Users</h4>
                <p style="font-size: 24px; font-weight: bold; color: var(--primary-color);"><?php echo number_format($total_users); ?></p>
            </div>
            
            <div class="stat-card" style="background: #333; padding: 20px; border-radius: 8px; text-align: center;">
                <h4>Total Posts</h4>
                <p style="font-size: 24px; font-weight: bold; color: var(--secondary-color);"><?php echo number_format($total_posts); ?></p>
            </div>
            
            <div class="stat-card" style="background: #333; padding: 20px; border-radius: 8px; text-align: center;">
                <h4>Total Likes</h4>
                <p style="font-size: 24px; font-weight: bold; color: var(--primary-color);"><?php echo number_format($total_likes); ?></p>
            </div>
            
            <div class="stat-card" style="background: #333; padding: 20px; border-radius: 8px; text-align: center;">
                <h4>Live Streams</h4>
                <p style="font-size: 24px; font-weight: bold; color: var(--secondary-color);"><?php echo $active_live; ?></p>
            </div>
        </div>
    </div>
</div>

<!-- Create Ad Modal -->
<div id="create-ad-modal" class="modal" style="display: none;">
    <div class="modal-content">
        <h2>Create New Ad</h2>
        <form method="POST">
            <div class="form-group">
                <input type="text" name="title" placeholder="Ad Title" required>
            </div>
            <div class="form-group">
                <textarea name="description" placeholder="Ad Description" rows="3" required></textarea>
            </div>
            <div class="form-group">
                <input type="url" name="image_url" placeholder="Image URL" required>
            </div>
            <div class="form-group">
                <input type="url" name="target_url" placeholder="Target URL" required>
            </div>
            <div class="form-group">
                <button type="submit" name="create_ad" class="btn">Create Ad</button>
                <button type="button" class="btn btn-secondary" onclick="document.getElementById('create-ad-modal').style.display='none'">Cancel</button>
            </div>
        </form>
    </div>
</div>

<script>
// Tab switching functionality
document.querySelectorAll('.admin-tab').forEach(tab => {
    tab.addEventListener('click', () => {
        // Remove active class from all tabs and contents
        document.querySelectorAll('.admin-tab').forEach(t => t.classList.remove('active'));
        document.querySelectorAll('.admin-content').forEach(c => c.classList.remove('active'));
        
        // Add active class to clicked tab and corresponding content
        tab.classList.add('active');
        const tabId = tab.getAttribute('data-tab') + '-tab';
        document.getElementById(tabId).classList.add('active');
    });
});
</script>

</div>
</div>
</body>
</html>