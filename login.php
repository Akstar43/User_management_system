<?php
/**
 * AfriTech Solutions Ltd - Login Page
 */

require_once 'includes/functions.php';
require_once 'includes/mailer.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username']);
    $password = $_POST['password'];

    // Find user by username or email with their status
    $stmt = $pdo->prepare("SELECT u.*, s.status FROM users u JOIN account_status s ON u.id = s.user_id WHERE u.username = ? OR u.email = ?");
    $stmt->execute([$username, $username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        if ($user['status'] === 'inactive' || $user['status'] === 'suspended') {
            $error = "Your account is " . $user['status'] . ". Please contact the administrator.";
        } else {
            // Success! Generate 2FA code
            $two_factor_code = generate2FACode();
            $expires = date('Y-m-d H:i:s', strtotime('+10 minutes'));

            // Clear old codes and insert new 2FA code into two_factor_auth table
            $clearStmt = $pdo->prepare("DELETE FROM two_factor_auth WHERE user_id = ?");
            $clearStmt->execute([$user['id']]);
            
            $updateStmt = $pdo->prepare("INSERT INTO two_factor_auth (user_id, code, expires_at) VALUES (?, ?, ?)");
            $updateStmt->execute([$user['id'], $two_factor_code, $expires]);

            // Track session in user_sessions table
            $session_id = session_id();
            $ip_address = $_SERVER['REMOTE_ADDR'];
            $user_agent = $_SERVER['HTTP_USER_AGENT'];
            
            $sessionStmt = $pdo->prepare("INSERT INTO user_sessions (user_id, session_id, ip_address, user_agent) VALUES (?, ?, ?, ?)");
            $sessionStmt->execute([$user['id'], $session_id, $ip_address, $user_agent]);

            // Attempt to send email
            $mailSent = send2FACode($user['email'], $two_factor_code);
            
            $_SESSION['temp_user_id'] = $user['id'];
            
            if (!$mailSent) {
                $_SESSION['mail_error'] = "Warning: 2FA email could not be sent. Please check the database for your code.";
            }
            
            redirect('verify_2fa.php');
        }
    } else {
        $error = "Invalid username or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AfriTech - Secure Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="login-container">

    <div class="login-card shadow">
        <div class="text-center mb-4">
            <h2 class="fw-bold text-primary">AfriTech Solutions</h2>
            <p class="text-muted">Secure Internal Management Portal</p>
        </div>

        <?php if ($error): ?>
            <?php echo showAlert($error); ?>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="mb-3">
                <label for="username" class="form-label">Username or Email</label>
                <input type="text" class="form-control form-control-lg" id="username" name="username" required>
            </div>
            <div class="mb-4">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control form-control-lg" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary w-100 btn-lg">Sign In</button>
        </form>

        <div class="text-center mt-4 no-print">
            <small class="text-muted">&copy; 2026 AfriTech Solutions Ltd - Nairobi, Kenya</small>
        </div>
    </div>

</body>

</html>