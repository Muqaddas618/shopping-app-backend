<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';
requireAdmin();

$db = getDB();
$pageTitle = 'Customers';

$search  = trim($_GET['search'] ?? '');
$page    = max(1, intval($_GET['page'] ?? 1));
$perPage = 12;
$offset  = ($page - 1) * $perPage;

$where  = $search ? "WHERE u.name LIKE ? OR u.email LIKE ?" : "";
$params = $search ? ["%$search%", "%$search%"] : [];

$totalStmt = $db->prepare("SELECT COUNT(*) FROM users u $where");
$totalStmt->execute($params);
$totalRows  = $totalStmt->fetchColumn();
$totalPages = max(1, ceil($totalRows / $perPage));

$stmt = $db->prepare("
    SELECT u.*,
           COUNT(DISTINCT o.id)    as total_orders,
           COALESCE(SUM(o.total_price), 0) as total_spent
    FROM users u
    LEFT JOIN orders o ON u.id = o.user_id AND o.status != 'cancelled'
    $where
    GROUP BY u.id
    ORDER BY u.created_at DESC
    LIMIT $perPage OFFSET $offset
");
$stmt->execute($params);
$users = $stmt->fetchAll();

include 'includes/header.php';
?>

<div class="page-header">
    <div>
        <h1>Customers</h1>
        <p><?= $totalRows ?> registered customers</p>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">All Customers</span>
        <form method="GET" class="search-bar">
            <div class="search-input-wrap">
                <i class="fas fa-search"></i>
                <input type="text" name="search" class="form-control"
                       placeholder="Search by name or email..."
                       value="<?= htmlspecialchars($search) ?>">
            </div>
            <button type="submit" class="btn btn-secondary btn-sm">Search</button>
            <?php if ($search): ?>
                <a href="users.php" class="btn btn-secondary btn-sm">Clear</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Orders</th>
                    <th>Total Spent</th>
                    <th>Joined</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($users)): ?>
                <tr><td colspan="6">
                    <div class="empty-state">
                        <i class="fas fa-users"></i>
                        <p>No customers found</p>
                    </div>
                </td></tr>
                <?php else: ?>
                <?php foreach ($users as $u): ?>
                <tr>
                    <td><strong>#<?= $u['id'] ?></strong></td>
                    <td>
                        <div style="display:flex;align-items:center;gap:10px;">
                            <div style="width:34px;height:34px;border-radius:50%;
                                        background:var(--primary-light);color:var(--primary);
                                        display:flex;align-items:center;justify-content:center;
                                        font-weight:700;font-size:14px;flex-shrink:0;">
                                <?= strtoupper(substr($u['name'], 0, 1)) ?>
                            </div>
                            <strong><?= htmlspecialchars($u['name']) ?></strong>
                        </div>
                    </td>
                    <td><?= htmlspecialchars($u['email']) ?></td>
                    <td>
                        <?php if ($u['total_orders'] > 0): ?>
                            <span class="badge badge-active"><?= $u['total_orders'] ?> orders</span>
                        <?php else: ?>
                            <span class="badge badge-inactive">No orders</span>
                        <?php endif; ?>
                    </td>
                    <td><strong>Rs. <?= number_format($u['total_spent']) ?></strong></td>
                    <td style="font-size:13px;color:var(--text-secondary);">
                        <?= date('M j, Y', strtotime($u['created_at'])) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if ($totalPages > 1): ?>
    <div class="pagination">
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <a href="?page=<?= $i ?>&search=<?= urlencode($search) ?>"
               class="page-btn <?= $i === $page ? 'active' : '' ?>"><?= $i ?></a>
        <?php endfor; ?>
    </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>