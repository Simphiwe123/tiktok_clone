<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';

if (isLoggedIn()) {
    header('Location: index.php');
    exit();
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    
    if (empty($email) || empty($password)) {
        $error = 'Please fill in all fields';
    } elseif (loginUser($email, $password)) {
        header('Location: index.php');
        exit();
    } else {
        $error = 'Invalid email or password';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - TikTok Clone</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-form">
            <div class="logo" style="justify-content: center; margin-bottom: 30px;">
                <i class="fas fa-play-circle" style="color: var(--primary-color); font-size: 40px; margin-right: 10px;"></i>
                <h1 style="font-size: 32px;">TikTok</h1>
            </div>
            
            <h2>Login to Your Account</h2>
            
            <?php if ($error): ?>
                <div style="background: #ff4444; color: white; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <input type="email" name="email" placeholder="Email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
                </div>
                <div class="form-group">
                    <input type="password" name="password" placeholder="Password" required>
                </div>
                <div class="form-group">
                    <button type="submit" class="btn" style="width: 100%;">Login</button>
                </div>
            </form>
            
            <p style="text-align: center; margin-top: 15px;">
                Don't have an account? <a href="register.php" style="color: var(--primary-color);">Register here</a>
            </p>

            <div style="margin-top: 20px; padding: 15px; background: #333; border-radius: 5px;">
                <h4 style="margin-bottom: 10px;">Demo Accounts:</h4>
                <p><strong>Admin:</strong> admin@tiktok.com / password</p>
                <p><strong>User:</strong> john@example.com / password</p>
            </div>
        </div>
    </div>
</body>
</html>