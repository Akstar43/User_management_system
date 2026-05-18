<?php
/**
 * AfriTech Solutions Ltd - Logout Logic
 */

require_once 'includes/functions.php';

// Log activity before destroying session
if (isset($_SESSION['user_id'])) {
    $session_id = session_id();
    // Remove session from database
    $stmt = $pdo->prepare("DELETE FROM user_sessions WHERE user_id = ? AND session_id = ?");
    $stmt->execute([$_SESSION['user_id'], $session_id]);
    
    logActivity($_SESSION['user_id'], 'LOGOUT', 'User logged out of the system.');
}

session_unset();
session_destroy();

header("Location: login.php");
exit();
?>
