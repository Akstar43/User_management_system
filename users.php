<?php
/**
 * AfriTech Solutions Ltd - User Management List
 */

require_once 'includes/header.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

// Fetch all users with their status from account_status table
$stmt = $pdo->query("SELECT u.id, u.full_name, u.email, u.username, u.role, s.status, u.created_at 
                     FROM users u 
                     JOIN account_status s ON u.id = s.user_id 
                     ORDER BY u.created_at DESC");
$users = $stmt->fetchAll();

$message = "";
if (isset($_GET['msg'])) {
    if ($_GET['msg'] == 'added')
        $message = showAlert("User added successfully!", "success");
    if ($_GET['msg'] == 'updated')
        $message = showAlert("User updated successfully!", "success");
    if ($_GET['msg'] == 'deleted')
        $message = showAlert("User deleted successfully!", "success");
    if ($_GET['msg'] == 'error')
        $message = showAlert("An error occurred.", "danger");
}
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">User Management</h1>
    <div class="btn-toolbar mb-2 mb-md-0 no-print">
        <?php if (isAdmin()): ?>
            <a href="add_user.php" class="btn btn-sm btn-primary">
                <i class="fa-solid fa-user-plus me-1"></i> Add New User
            </a>
        <?php endif; ?>
    </div>
</div>

<?php echo $message; ?>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th class="no-print">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $u): ?>
                        <tr>
                            <td><?php echo $u['full_name']; ?></td>
                            <td><?php echo $u['username']; ?></td>
                            <td><?php echo $u['email']; ?></td>
                            <td><?php echo ucfirst($u['role']); ?></td>
                            <td><?php echo ucfirst($u['status']); ?></td>
                            <td class="no-print">
                                <?php if (isAdmin()): ?>
                                    <a href="edit_user.php?id=<?php echo $u['id']; ?>"
                                        class="btn btn-sm btn-light border">Edit</a>
                                    <?php if ($u['id'] != $_SESSION['user_id']): ?>
                                        <a href="delete_user.php?id=<?php echo $u['id']; ?>"
                                            class="btn btn-sm btn-light border text-danger"
                                            onclick="return confirm('Are you sure you want to delete this user?')">Delete</a>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="text-muted small">Read-only</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>