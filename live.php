<?php
require_once 'includes/header.php';
require_once 'includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isLoggedIn()) {
    if (isset($_POST['start_live'])) {
        startLiveStream(
            $_SESSION['user_id'],
            $_POST['stream_title'],
            $_POST['stream_url']
        );
    }
}

$live_streams = getLiveStreams();
?>

<div class="header">
    <h1>Live Streams</h1>
    <div class="user-actions">
        <?php if (isLoggedIn()): ?>
            <button class="btn" onclick="document.getElementById('go-live-modal').style.display='block'">
                <i class="fas fa-broadcast-tower"></i> Go Live
            </button>
        <?php endif; ?>
    </div>
</div>

<?php if (empty($live_streams)): ?>
    <div class="live-stream">
        <div class="live-container">
            <div style="text-align: center;">
                <i class="fas fa-broadcast-tower" style="font-size: 60px; margin-bottom: 20px;"></i>
                <h3>No Live Streams Available</h3>
                <p>Be the first to start a live stream!</p>
            </div>
        </div>
    </div>
<?php else: ?>
    <?php foreach ($live_streams as $stream): ?>
        <div class="live-stream">
            <div class="live-header">
                <div class="live-badge">LIVE</div>
                <h3><?php echo htmlspecialchars($stream['stream_title']); ?></h3>
                <div class="live-viewers"><?php echo number_format($stream['viewers_count']); ?> viewers</div>
            </div>
            <div class="live-container">
                <i class="fas fa-broadcast-tower"></i>
                <!-- In a real app, you would embed the actual live stream video here -->
                <div style="position: absolute; bottom: 20px; left: 20px; display: flex; align-items: center;">
                    <div class="user-avatar" style="margin-right: 10px;">
                        <?php echo strtoupper(substr($stream['username'], 0, 2)); ?>
                    </div>
                    <div>
                        <h4><?php echo htmlspecialchars($stream['full_name']); ?></h4>
                        <p>@<?php echo htmlspecialchars($stream['username']); ?></p>
                    </div>
                </div>
            </div>
            <div class="live-actions">
                <button class="btn">Join Stream</button>
                <button class="btn btn-secondary">Share</button>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<!-- Go Live Modal -->
<div id="go-live-modal" class="modal" style="display: none;">
    <div class="modal-content">
        <h2>Start Live Stream</h2>
        <form method="POST">
            <div class="form-group">
                <input type="text" name="stream_title" placeholder="Stream Title" required>
            </div>
            <div class="form-group">
                <input type="url" name="stream_url" placeholder="Stream URL (RTMP/WebRTC)" required>
            </div>
            <div class="form-group">
                <button type="submit" name="start_live" class="btn">Start Streaming</button>
                <button type="button" class="btn btn-secondary" onclick="document.getElementById('go-live-modal').style.display='none'">Cancel</button>
            </div>
        </form>
    </div>
</div>

</div>
</div>
</body>
</html>