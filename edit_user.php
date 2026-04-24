<?php
/**
 * AfriTech Solutions Ltd - Edit User Profile
 */

require_once 'includes/header.php';

if (!isAdmin()) {
    redirect('index.php');
}

$error = "";
$user_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Fetch existing user details
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (!$user) {
    redirect('users.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = sanitize($_POST['full_name']);
    $email = sanitize($_POST['email']);
    $username = sanitize($_POST['username']);
    $role = sanitize($_POST['role']);
    $status = sanitize($_POST['status']);
    
    // Only update password if provided
    $password_update = "";
    $params = [$full_name, $email, $username, $role, $status, $user_id];
    
    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $password_update = ", password = ?";
        // Rearrange params to fit the query: [name, email, username, role, status, password, id]
        $params = [$full_name, $email, $username, $role, $status, $password, $user_id];
    }

    try {
        $query = "UPDATE users SET full_name = ?, email = ?, username = ?, role = ?, status = ? $password_update WHERE id = ?";
        $stmt = $pdo->prepare($query);
        $stmt->execute($params);
        
        logActivity($_SESSION['user_id'], 'UPDATE_USER', "Updated profile for: $username");
        redirect('users.php?msg=updated');
    } catch (PDOException $e) {
        $error = "Error updating user: " . $e->getMessage();
    }
}
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Edit User Profile</h1>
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
                    <input type="text" name="full_name" class="form-control" required value="<?php echo $user['full_name']; ?>">
                </div>
                <div class="row g-3">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" required value="<?php echo $user['username']; ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required value="<?php echo $user['email']; ?>">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">New Password (Leave blank to keep current)</label>
                    <input type="password" name="password" class="form-control">
                </div>
                <div class="row g-3">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Role</label>
                        <select name="role" class="form-select">
                            <option value="user" <?php echo $user['role'] == 'user' ? 'selected' : ''; ?>>User / Intern</option>
                            <option value="admin" <?php echo $user['role'] == 'admin' ? 'selected' : ''; ?>>Admin</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="active" <?php echo $user['status'] == 'active' ? 'selected' : ''; ?>>Active</option>
                            <option value="inactive" <?php echo $user['status'] == 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                        </select>
                    </div>
                </div>
                <hr class="my-4">
                <button type="submit" class="btn btn-primary w-100 py-2">Update Profile Details</button>
            </form>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
