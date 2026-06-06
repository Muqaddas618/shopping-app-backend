<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';
requireAdmin();

$db = getDB();
$pageTitle = 'Orders';
$msg = $err = '';

// ── Handle status update ──────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'])) {
    $orderId   = intval($_POST['order_id']);
    $newStatus = $_POST['status'] ?? '';
    $allowed   = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];
    if (in_array($newStatus, $allowed)) {
        $db->prepare("UPDATE orders SET status = ? WHERE id = ?")
           ->execute([$newStatus, $orderId]);
        $msg = "Order #$orderId status updated to " . ucfirst($newStatus) . ".";
    }
}

// ── Filters ───────────────────────────────────────────
$filterStatus = $_GET['status'] ?? '';
$search       = trim($_GET['search'] ?? '');
$page         = max(1, intval($_GET['page'] ?? 1));
$perPage      = 12;
$offset       = ($page - 1) * $perPage;

$where  = [];
$params = [];

if ($filterStatus) {
    $where[]  = "o.status = ?";
    $params[] = $filterStatus;
}
if ($search) {
    $where[]  = "(u.name LIKE ? OR u.email LIKE ? OR o.id = ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = intval($search);
}

$whereSQL = $where ? "WHERE " . implode(" AND ", $where) : "";

$totalStmt = $db->prepare("SELECT COUNT(*) FROM orders o JOIN users u ON o.user_id = u.id $whereSQL");
$totalStmt->execute($params);
$totalRows  = $totalStmt->fetchColumn();
$totalPages = max(1, ceil($totalRows / $perPage));

$stmt = $db->prepare("
    SELECT o.*, u.name as customer_name, u.email as customer_email,
           COUNT(oi.id) as item_count
    FROM orders o
    JOIN users u ON o.user_id = u.id
    LEFT JOIN order_items oi ON o.id = oi.order_id
    $whereSQL
    GROUP BY o.id
    ORDER BY o.created_at DESC
    LIMIT $perPage OFFSET $offset
");
$stmt->execute($params);
$orders = $stmt->fetchAll();

// Order counts by status for filter tabs
$statusCounts = $db->query("
    SELECT status, COUNT(*) as cnt FROM orders GROUP BY status
")->fetchAll(PDO::FETCH_KEY_PAIR);

include 'includes/header.php';
?>

<div class="page-header">
    <div>
        <h1>Orders</h1>
        <p><?= $totalRows ?> orders found</p>
    </div>
</div>

<?php if ($msg): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($msg) ?></div><?php endif; ?>
<?php if ($err): ?><div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($err) ?></div><?php endif; ?>

<!-- Status filter tabs -->
<div style="display:flex;gap:8px;margin-bottom:20px;flex-wrap:wrap;">
    <?php
    $statuses = ['', 'pending', 'processing', 'shipped', 'delivered', 'cancelled'];
    $labels   = ['All', 'Pending', 'Processing', 'Shipped', 'Delivered', 'Cancelled'];
    foreach ($statuses as $i => $s):
        $active = $filterStatus === $s;
        $count  = $s ? ($statusCounts[$s] ?? 0) : array_sum($statusCounts);
        $url    = '?status=' . urlencode($s) . '&search=' . urlencode($search);
    ?>
    <a href="<?= $url ?>"
       style="padding:7px 16px;border-radius:100px;font-size:13px;font-weight:600;
              border:1px solid <?= $active ? 'var(--primary)' : 'var(--border)' ?>;
              background:<?= $active ? 'var(--primary)' : 'white' ?>;
              color:<?= $active ? 'white' : 'var(--text-secondary)' ?>;
              text-decoration:none;">
        <?= $labels[$i] ?> (<?= $count ?>)
    </a>
    <?php endforeach; ?>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">Order List</span>
        <form method="GET" class="search-bar">
            <input type="hidden" name="status" value="<?= htmlspecialchars($filterStatus) ?>">
            <div class="search-input-wrap">
                <i class="fas fa-search"></i>
                <input type="text" name="search" class="form-control"
                       placeholder="Search by name, email or order ID..."
                       value="<?= htmlspecialchars($search) ?>">
            </div>
            <button type="submit" class="btn btn-secondary btn-sm">Search</button>
            <?php if ($search): ?>
                <a href="?status=<?= urlencode($filterStatus) ?>" class="btn btn-secondary btn-sm">Clear</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Items</th>
                    <th>Total</th>
                    <th>Address</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Update</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($orders)): ?>
                <tr><td colspan="8">
                    <div class="empty-state">
                        <i class="fas fa-receipt"></i>
                        <p>No orders found</p>
                    </div>
                </td></tr>
                <?php else: ?>
                <?php foreach ($orders as $o): ?>
                <tr>
                    <td><strong>#<?= $o['id'] ?></strong></td>
                    <td>
                        <strong><?= htmlspecialchars($o['customer_name']) ?></strong>
                        <div style="font-size:12px;color:var(--text-muted);">
                            <?= htmlspecialchars($o['customer_email']) ?>
                        </div>
                    </td>
                    <td><?= $o['item_count'] ?> item(s)</td>
                    <td><strong>Rs. <?= number_format($o['total_price']) ?></strong></td>
                    <td style="max-width:160px;">
                        <span style="font-size:12px;color:var(--text-secondary);">
                            <?= htmlspecialchars(mb_substr($o['address'], 0, 40)) ?>...
                        </span>
                    </td>
                    <td style="white-space:nowrap;font-size:13px;">
                        <?= date('M j, Y', strtotime($o['created_at'])) ?>
                    </td>
                    <td>
                        <span class="badge badge-<?= $o['status'] ?>">
                            <?= ucfirst($o['status']) ?>
                        </span>
                    </td>
                    <td>
                        <form method="POST" style="display:flex;gap:6px;align-items:center;">
                            <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
                            <select name="status" class="status-select">
                                <?php foreach (['pending','processing','shipped','delivered','cancelled'] as $s): ?>
                                    <option value="<?= $s ?>" <?= $o['status'] === $s ? 'selected' : '' ?>>
                                        <?= ucfirst($s) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <button type="submit" class="btn btn-success btn-sm btn-icon" title="Update">
                                <i class="fas fa-check"></i>
                            </button>
                        </form>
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
            <a href="?page=<?= $i ?>&status=<?= urlencode($filterStatus) ?>&search=<?= urlencode($search) ?>"
               class="page-btn <?= $i === $page ? 'active' : '' ?>"><?= $i ?></a>
        <?php endfor; ?>
    </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>