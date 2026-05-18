<?php
/**
 * AfriTech Solutions Ltd - Add New User
 */

require_once 'includes/header.php';

if (!isAdmin()) {
    redirect('index.php');
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = sanitize($_POST['full_name']);
    $email = sanitize($_POST['email']);
    $username = sanitize($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = sanitize($_POST['role']);
    $status = sanitize($_POST['status']);

    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare("INSERT INTO users (full_name, email, username, password, role) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$full_name, $email, $username, $password, $role]);
        
        $new_user_id = $pdo->lastInsertId();

        $statusStmt = $pdo->prepare("INSERT INTO account_status (user_id, status) VALUES (?, ?)");
        $statusStmt->execute([$new_user_id, $status]);

        $pdo->commit();
        
        logActivity($_SESSION['user_id'], 'CREATE_USER', "Created new user: $username");
        redirect('users.php?msg=added');
    } catch (PDOException $e) {
        $pdo->rollBack();
        if ($e->getCode() == 23000) {
            $error = "Username or Email already exists.";
        } else {
            $error = "Database error: " . $e->getMessage();
        }
    }
}
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Add New Intern / User</h1>
    <a href="users.php" class="btn btn-sm btn-outline-secondary">Back to List</a>
</div>

<div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-6">
        <div class="card p-4">
            <?php if ($error): ?>
                <?php echo showAlert($error); ?>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="full_name" class="form-control" required placeholder="John Doe">
                </div>
                <div class="row g-3">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" required placeholder="j.doe">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required placeholder="john@afritech.com">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Initial Password</label>
                    <input type="password" name="password" class="form-control" required>
                    <small class="text-muted">User should change this after first login.</small>
                </div>
                <div class="row g-3">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Assigned Role</label>
                        <select name="role" class="form-select">
                            <option value="user">Regular User / Intern</option>
                            <option value="admin">System Administrator</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Account Status</label>
                        <select name="status" class="form-select">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>
                <hr class="my-4">
                <button type="submit" class="btn btn-primary w-100 py-2">Save User Profile</button>
            </form>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>