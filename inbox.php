<?php
require_once 'includes/header.php';
require_once 'includes/functions.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit();
}

$selected_user = null;
$conversation = [];

if (isset($_GET['user_id'])) {
    $selected_user = getUser($_GET['user_id']);
    if ($selected_user) {
        $conversation = getConversation($_SESSION['user_id'], $_GET['user_id']);
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_message'])) {
    sendMessage($_SESSION['user_id'], $_POST['receiver_id'], $_POST['message_text']);
    header("Location: inbox.php?user_id=" . $_POST['receiver_id']);
    exit();
}

$conversation_users = getConversationUsers($_SESSION['user_id']);
?>

<div class="header">
    <h1>Messages</h1>
</div>

<div class="inbox-container">
    <div style="display: grid; grid-template-columns: 300px 1fr; gap: 20px; height: 600px;">
        <!-- Conversation List -->
        <div class="conversation-list">
            <h3 style="margin-bottom: 15px;">Conversations</h3>
            <?php if (empty($conversation_users)): ?>
                <p style="text-align: center; color: var(--gray-color); padding: 20px;">No conversations yet</p>
            <?php else: ?>
                <?php foreach ($conversation_users as $user): ?>
                    <div class="conversation-item" onclick="window.location.href='inbox.php?user_id=<?php echo $user['id']; ?>'">
                        <div class="user-avatar" style="margin-right: 10px;">
                            <?php echo strtoupper(substr($user['username'], 0, 2)); ?>
                        </div>
                        <div>
                            <h4><?php echo htmlspecialchars($user['full_name']); ?></h4>
                            <p>@<?php echo htmlspecialchars($user['username']); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Message Area -->
        <div style="display: flex; flex-direction: column; background: var(--card-bg); border-radius: 10px; overflow: hidden;">
            <?php if ($selected_user): ?>
                <div class="message-header" style="padding: 15px; border-bottom: 1px solid #333; display: flex; align-items: center;">
                    <div class="user-avatar" style="margin-right: 10px;">
                        <?php echo strtoupper(substr($selected_user['username'], 0, 2)); ?>
                    </div>
                    <div>
                        <h3><?php echo htmlspecialchars($selected_user['full_name']); ?></h3>
                        <p>@<?php echo htmlspecialchars($selected_user['username']); ?></p>
                    </div>
                </div>

                <div class="message-area" style="flex: 1; padding: 20px; overflow-y: auto;">
                    <?php if (empty($conversation)): ?>
                        <div style="text-align: center; color: var(--gray-color); margin-top: 50px;">
                            <i class="fas fa-comments" style="font-size: 40px; margin-bottom: 10px;"></i>
                            <p>No messages yet. Start a conversation!</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($conversation as $message): ?>
                            <div class="message <?php echo $message['sender_id'] == $_SESSION['user_id'] ? 'sent' : 'received'; ?>" style="margin-bottom: 15px; padding: 10px 15px; border-radius: 15px; max-width: 70%;">
                                <p style="margin: 0 0 5px 0;"><?php echo htmlspecialchars($message['message_text']); ?></p>
                                <small style="opacity: 0.7; font-size: 11px;"><?php echo date('M j, g:i A', strtotime($message['created_at'])); ?></small>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <form method="POST" class="message-form" style="padding: 15px; border-top: 1px solid #333; display: flex; gap: 10px;">
                    <input type="hidden" name="receiver_id" value="<?php echo $selected_user['id']; ?>">
                    <input type="text" name="message_text" class="message-input" placeholder="Type a message..." required style="flex: 1; padding: 10px 15px; border-radius: 20px; border: 1px solid #444; background: #333; color: white;">
                    <button type="submit" name="send_message" class="btn">Send</button>
                </form>
            <?php else: ?>
                <div style="display: flex; justify-content: center; align-items: center; height: 100%; flex-direction: column; padding: 40px;">
                    <i class="fas fa-comments" style="font-size: 60px; margin-bottom: 20px; opacity: 0.5;"></i>
                    <h3>Select a conversation</h3>
                    <p style="text-align: center; color: var(--gray-color);">Choose a user from the list to start messaging</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

</div>
</div>
</body>
</html>