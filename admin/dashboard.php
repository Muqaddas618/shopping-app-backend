<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';
requireAdmin();

$db = getDB();
$pageTitle = 'Dashboard';

// Stats
$totalRevenue  = $db->query("SELECT COALESCE(SUM(total_price),0) FROM orders WHERE status != 'cancelled'")->fetchColumn();
$totalOrders   = $db->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$totalProducts = $db->query("SELECT COUNT(*) FROM products")->fetchColumn();
$totalUsers    = $db->query("SELECT COUNT(*) FROM users")->fetchColumn();
$pendingOrders = $db->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'")->fetchColumn();

// Recent orders
$recentOrders = $db->query("
    SELECT o.id, o.total_price, o.status, o.created_at,
           u.name as customer_name
    FROM orders o
    JOIN users u ON o.user_id = u.id
    ORDER BY o.created_at DESC
    LIMIT 8
")->fetchAll();

// Top products
$topProducts = $db->query("
    SELECT p.name, p.price, p.stock,
           COALESCE(SUM(oi.quantity), 0) as total_sold
    FROM products p
    LEFT JOIN order_items oi ON p.id = oi.product_id
    GROUP BY p.id
    ORDER BY total_sold DESC
    LIMIT 5
")->fetchAll();

include 'includes/header.php';
?>

<div class="page-header">
    <div>
        <h1>Dashboard</h1>
        <p>Welcome back, <?= htmlspecialchars(adminName()) ?>! Here's what's happening.</p>
    </div>
    <span style="font-size:13px;color:var(--text-muted);"><?= date('l, F j, Y') ?></span>
</div>

<!-- Stat Cards -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon orange"><i class="fas fa-money-bill-wave"></i></div>
        <div class="stat-info">
            <div class="stat-value">Rs. <?= number_format($totalRevenue) ?></div>
            <div class="stat-label">Total Revenue</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-receipt"></i></div>
        <div class="stat-info">
            <div class="stat-value"><?= $totalOrders ?></div>
            <div class="stat-label">Total Orders
                <?php if ($pendingOrders > 0): ?>
                    <span class="badge badge-pending" style="margin-left:6px;"><?= $pendingOrders ?> pending</span>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-box"></i></div>
        <div class="stat-info">
            <div class="stat-value"><?= $totalProducts ?></div>
            <div class="stat-label">Total Products</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon yellow"><i class="fas fa-users"></i></div>
        <div class="stat-info">
            <div class="stat-value"><?= $totalUsers ?></div>
            <div class="stat-label">Registered Customers</div>
        </div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">

<!-- Recent Orders -->
<div class="card">
    <div class="card-header">
        <span class="card-title"><i class="fas fa-receipt" style="color:var(--primary);margin-right:8px;"></i>Recent Orders</span>
        <a href="orders.php" class="btn btn-secondary btn-sm">View All</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#ID</th>
                    <th>Customer</th>
                    <th>Amount</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($recentOrders)): ?>
                <tr><td colspan="4"><div class="empty-state"><i class="fas fa-receipt"></i><p>No orders yet</p></div></td></tr>
                <?php else: ?>
                <?php foreach ($recentOrders as $o): ?>
                <tr>
                    <td><strong>#<?= $o['id'] ?></strong></td>
                    <td><?= htmlspecialchars($o['customer_name']) ?></td>
                    <td>Rs. <?= number_format($o['total_price']) ?></td>
                    <td><span class="badge badge-<?= $o['status'] ?>"><?= ucfirst($o['status']) ?></span></td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Top Products -->
<div class="card">
    <div class="card-header">
        <span class="card-title"><i class="fas fa-fire" style="color:var(--primary);margin-right:8px;"></i>Top Products</span>
        <a href="products.php" class="btn btn-secondary btn-sm">View All</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Sold</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($topProducts)): ?>
                <tr><td colspan="4"><div class="empty-state"><i class="fas fa-box"></i><p>No products yet</p></div></td></tr>
                <?php else: ?>
                <?php foreach ($topProducts as $p): ?>
                <tr>
                    <td><?= htmlspecialchars($p['name']) ?></td>
                    <td>Rs. <?= number_format($p['price']) ?></td>
                    <td>
                        <span class="badge <?= $p['stock'] > 0 ? 'badge-active' : 'badge-inactive' ?>">
                            <?= $p['stock'] ?>
                        </span>
                    </td>
                    <td><?= $p['total_sold'] ?></td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</div>

<?php include 'includes/footer.php'; ?>