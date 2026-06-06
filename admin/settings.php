<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';
requireAdmin();

$db = getDB();
$pageTitle = 'Settings';
$msg = $err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $currentPass = $_POST['current_password'] ?? '';
    $newPass     = $_POST['new_password'] ?? '';
    $confirmPass = $_POST['confirm_password'] ?? '';

    $stmt = $db->prepare("SELECT * FROM admins WHERE id = ?");
    $stmt->execute([$_SESSION['admin_id']]);
    $admin = $stmt->fetch();

    if (!password_verify($currentPass, $admin['password'])) {
        $err = 'Current password is incorrect.';
    } elseif (strlen($newPass) < 6) {
        $err = 'New password must be at least 6 characters.';
    } elseif ($newPass !== $confirmPass) {
        $err = 'New passwords do not match.';
    } else {
        $hash = password_hash($newPass, PASSWORD_DEFAULT);
        $db->prepare("UPDATE admins SET password = ? WHERE id = ?")
           ->execute([$hash, $_SESSION['admin_id']]);
        $msg = 'Password changed successfully!';
    }
}

// Get current admin info
$stmt = $db->prepare("SELECT * FROM admins WHERE id = ?");
$stmt->execute([$_SESSION['admin_id']]);
$admin = $stmt->fetch();

include 'includes/header.php';
?>

<div class="page-header">
    <div>
        <h1>Settings</h1>
        <p>Manage your admin account</p>
    </div>
</div>

<?php if ($msg): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($msg) ?></div><?php endif; ?>
<?php if ($err): ?><div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($err) ?></div><?php endif; ?>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;max-width:900px;">

    <!-- Admin Info Card -->
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fas fa-user" style="color:var(--primary);margin-right:8px;"></i>Admin Profile</span>
        </div>
        <div class="card-body">
            <div style="display:flex;align-items:center;gap:16px;margin-bottom:24px;">
                <div style="width:64px;height:64px;border-radius:50%;
                            background:var(--primary);color:white;
                            display:flex;align-items:center;justify-content:center;
                            font-size:26px;font-weight:700;">
                    <?= strtoupper(substr($admin['name'], 0, 1)) ?>
                </div>
                <div>
                    <div style="font-size:18px;font-weight:700;"><?= htmlspecialchars($admin['name']) ?></div>
                    <div style="color:var(--text-secondary);font-size:13px;">@<?= htmlspecialchars($admin['username']) ?></div>
                </div>
            </div>
            <div style="background:var(--body-bg);border-radius:var(--radius-sm);padding:16px;">
                <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--border);">
                    <span style="color:var(--text-secondary);font-size:13px;">Username</span>
                    <strong><?= htmlspecialchars($admin['username']) ?></strong>
                </div>
                <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--border);">
                    <span style="color:var(--text-secondary);font-size:13px;">Full Name</span>
                    <strong><?= htmlspecialchars($admin['name']) ?></strong>
                </div>
                <div style="display:flex;justify-content:space-between;padding:8px 0;">
                    <span style="color:var(--text-secondary);font-size:13px;">Member Since</span>
                    <strong><?= date('M j, Y', strtotime($admin['created_at'])) ?></strong>
                </div>
            </div>
        </div>
    </div>

    <!-- Change Password Card -->
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fas fa-lock" style="color:var(--primary);margin-right:8px;"></i>Change Password</span>
        </div>
        <div class="card-body">
            <form method="POST">
                <div class="form-group">
                    <label class="form-label">Current Password *</label>
                    <input type="password" name="current_password" class="form-control"
                           placeholder="Enter current password" required>
                </div>
                <div class="form-group">
                    <label class="form-label">New Password *</label>
                    <input type="password" name="new_password" class="form-control"
                           placeholder="Minimum 6 characters" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Confirm New Password *</label>
                    <input type="password" name="confirm_password" class="form-control"
                           placeholder="Repeat new password" required>
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;">
                    <i class="fas fa-save"></i> Update Password
                </button>
            </form>
        </div>
    </div>

</div>

<?php include 'includes/footer.php'; ?>