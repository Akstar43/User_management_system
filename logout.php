<?php
/**
 * AfriTech Solutions Ltd - Logout Logic
 */

require_once 'includes/functions.php';

// Log activity before destroying session
if (isset($_SESSION['user_id'])) {
    logActivity($_SESSION['user_id'], 'LOGOUT', 'User logged out of the system.');
}

session_unset();
session_destroy();

header("Location: login.php");
exit();
?>
