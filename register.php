<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';

if (isLoggedIn()) {
    header('Location: index.php');
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $full_name = trim($_POST['full_name']);
    
    if (empty($username) || empty($email) || empty($password) || empty($full_name)) {
        $error = 'Please fill in all fields';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters long';
    } elseif (registerUser($username, $email, $password, $full_name)) {
        // Auto-login after successful registration
        if (loginAfterRegistration($email)) {
            header('Location: index.php');
            exit();
        } else {
            $success = 'Registration successful! You can now login.';
        }
    } else {
        $error = 'Username or email already exists';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - TikTok Clone</title>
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
            
            <h2>Create Your Account</h2>
            
            <?php if ($error): ?>
                <div style="background: #ff4444; color: white; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div style="background: #4CAF50; color: white; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                    <?php echo $success; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <input type="text" name="full_name" placeholder="Full Name" value="<?php echo isset($_POST['full_name']) ? htmlspecialchars($_POST['full_name']) : ''; ?>" required>
                </div>
                <div class="form-group">
                    <input type="text" name="username" placeholder="Username" value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>" required>
                </div>
                <div class="form-group">
                    <input type="email" name="email" placeholder="Email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
                </div>
                <div class="form-group">
                    <input type="password" name="password" placeholder="Password" required>
                    <small style="color: var(--gray-color);">Password must be at least 6 characters long</small>
                </div>
                <div class="form-group">
                    <button type="submit" class="btn" style="width: 100%;">Register</button>
                </div>
            </form>
            
            <p style="text-align: center; margin-top: 15px;">
                Already have an account? <a href="login.php" style="color: var(--primary-color);">Login here</a>
            </p>
        </div>
    </div>
</body>
</html>