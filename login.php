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

    // Find user by username or email
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
    $stmt->execute([$username, $username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        if ($user['status'] === 'inactive') {
            $error = "Your account is inactive. Please contact the administrator.";
        } else {
            // Success! Generate 2FA code
            $two_factor_code = generate2FACode();
            $expires = date('Y-m-d H:i:s', strtotime('+10 minutes'));

            // Update user with 2FA code
            $updateStmt = $pdo->prepare("UPDATE users SET two_factor_code = ?, two_factor_expires = ? WHERE id = ?");
            $updateStmt->execute([$two_factor_code, $expires, $user['id']]);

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
