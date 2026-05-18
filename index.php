<?php
/**
 * AfriTech Solutions Ltd - Dashboard
 */

require_once 'includes/header.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

// Fetch some statistics
$stmt = $pdo->query("SELECT COUNT(*) FROM users");
$total_users = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM account_status WHERE status = 'active'");
$active_users = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM activity_logs");
$total_logs = $stmt->fetchColumn();

// Fetch recent activity
$stmt = $pdo->query("SELECT al.*, u.full_name FROM activity_logs al LEFT JOIN users u ON al.user_id = u.id ORDER BY al.created_at DESC LIMIT 5");
$recent_logs = $stmt->fetchAll();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Dashboard Summary</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="window.print()">
                <i class="fa-solid fa-print me-1"></i> Print Report
            </button>
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="row g-4 mb-4">
    <div class="col-12 col-md-4">
        <div class="card p-3 shadow-sm">
            <div class="card-body">
                <h6 class="text-muted text-uppercase small font-weight-bold">Total Users</h6>
                <div class="d-flex align-items-center mt-3">
                    <div class="h2 mb-0 me-3 fw-bold"><?php echo $total_users; ?></div>
                    <div class="ms-auto text-primary"><i class="fa-solid fa-users fa-2x"></i></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="card p-3 shadow-sm">
            <div class="card-body">
                <h6 class="text-muted text-uppercase small font-weight-bold">Active Users</h6>
                <div class="d-flex align-items-center mt-3">
                    <div class="h2 mb-0 me-3 fw-bold"><?php echo $active_users; ?></div>
                    <div class="ms-auto text-success"><i class="fa-solid fa-user-check fa-2x"></i></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="card p-3 shadow-sm">
            <div class="card-body">
                <h6 class="text-muted text-uppercase small font-weight-bold">Total Logs</h6>
                <div class="d-flex align-items-center mt-3">
                    <div class="h2 mb-0 me-3 fw-bold"><?php echo $total_logs; ?></div>
                    <div class="ms-auto text-info"><i class="fa-solid fa-list-check fa-2x"></i></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity & Welcome -->
<div class="row g-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">Recent System Activity</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>User</th>
                                <th>Action</th>
                                <th>Timestamp</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_logs as $log): ?>
                                <tr>
                                    <td><?php echo $log['full_name'] ?: 'System'; ?></td>
                                    <td><?php echo $log['action']; ?></td>
                                    <td><?php echo date('M d, H:i', strtotime($log['created_at'])); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white text-center">
                <a href="activity_logs.php" class="btn btn-sm btn-link text-decoration-none">View All Activity</a>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>