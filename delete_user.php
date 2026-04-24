<?php
/**
 * AfriTech Solutions Ltd - Delete User Logic
 */

require_once 'includes/functions.php';

if (!isAdmin()) {
    redirect('index.php');
}

if (isset($_GET['id'])) {
    $user_id = (int)$_GET['id'];

    // Prevent self-deletion
    if ($user_id == $_SESSION['user_id']) {
        redirect('users.php?msg=error');
    }

    try {
        // Fetch username for logging before deletion
        $stmt = $pdo->prepare("SELECT username FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        $username = $stmt->fetchColumn();

        if ($username) {
            $deleteStmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
            $deleteStmt->execute([$user_id]);
            
            logActivity($_SESSION['user_id'], 'DELETE_USER', "Deleted user account: $username");
            redirect('users.php?msg=deleted');
        } else {
            redirect('users.php?msg=error');
        }
    } catch (PDOException $e) {
        redirect('users.php?msg=error');
    }
} else {
    redirect('users.php');
}
?>
