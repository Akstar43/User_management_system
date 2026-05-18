<?php
/**
 * AfriTech Solutions Ltd - 2FA Verification Page
 */

require_once 'includes/functions.php';

if (!isset($_SESSION['temp_user_id'])) {
    redirect('login.php');
}

$error = "";
if (isset($_SESSION['mail_error'])) {
    $error = $_SESSION['mail_error'];
    unset($_SESSION['mail_error']);
}
$user_id = $_SESSION['temp_user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code = sanitize($_POST['code']);

    // Check code in two_factor_auth table joined with users
    $stmt = $pdo->prepare("SELECT u.*, t.code, t.expires_at FROM users u 
                          JOIN two_factor_auth t ON u.id = t.user_id 
                          WHERE u.id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();

    if ($user && $user['code'] === $code && strtotime($user['expires_at']) > time()) {
        // Success! Finalize Login
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['full_name'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['2fa_verified'] = true;

        // Clear 2FA code from two_factor_auth table
        $updateStmt = $pdo->prepare("DELETE FROM two_factor_auth WHERE user_id = ?");
        $updateStmt->execute([$user_id]);

        // Log Activity
        logActivity($user['id'], 'LOGIN_SUCCESS', 'User verified 2FA and logged in.');

        unset($_SESSION['temp_user_id']);
        redirect('index.php');
    } else {
        $error = "Invalid or expired verification code.";
        logActivity($user_id, 'LOGIN_FAILED_2FA', 'User entered incorrect or expired 2FA code.');
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AfriTech - 2FA Verification</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="login-container">

    <div class="login-card shadow-lg">
        <div class="text-center mb-4">
            <div class="mb-3">
                <i class="fa-solid fa-envelope-shield text-primary" style="font-size: 3rem;"></i>
            </div>
            <h2 class="fw-bold">Verify It's You</h2>
            <p class="text-muted">Enter the 6-digit code sent to your email.</p>
        </div>

        <?php if ($error): ?>
            <?php echo showAlert($error); ?>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="mb-4">
                <input type="text" class="form-control form-control-lg text-center fw-bold" id="code" name="code"
                    placeholder="000000" maxlength="6" required pattern="\d{6}">
            </div>
            <button type="submit" class="btn btn-primary w-100 btn-lg shadow-sm">Verify Code</button>
        </form>

        <div class="text-center mt-4">
            <a href="login.php" class="text-decoration-none small">Back to Login</a>
        </div>
    </div>

</body>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>

</html>