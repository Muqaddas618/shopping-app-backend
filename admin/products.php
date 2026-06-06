<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';
requireAdmin();

$db = getDB();
$pageTitle = 'Products';
$msg = $err = '';

// ── Handle POST actions ───────────────────────────────
$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if ($action === 'add' || $action === 'edit') {
        $name        = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $price       = floatval($_POST['price'] ?? 0);
        $stock       = intval($_POST['stock'] ?? 0);
        $category_id = intval($_POST['category_id'] ?? 0);
        $image_url   = trim($_POST['image_url'] ?? '');

        if (!$name || !$price || !$category_id) {
            $err = 'Name, price and category are required.';
        } else {
            if ($action === 'add') {
                $db->prepare("INSERT INTO products (name, description, price, stock, category_id, image_url)
                              VALUES (?, ?, ?, ?, ?, ?)")
                   ->execute([$name, $description, $price, $stock, $category_id, $image_url]);
                $msg = 'Product added successfully!';
            } else {
                $id = intval($_POST['id']);
                $db->prepare("UPDATE products SET name=?, description=?, price=?, stock=?, category_id=?, image_url=? WHERE id=?")
                   ->execute([$name, $description, $price, $stock, $category_id, $image_url, $id]);
                $msg = 'Product updated successfully!';
            }
        }
    }

    if ($action === 'delete') {
        $id = intval($_POST['id']);
        $db->prepare("DELETE FROM products WHERE id=?")->execute([$id]);
        $msg = 'Product deleted.';
    }
}

// ── Fetch data ────────────────────────────────────────
$search     = trim($_GET['search'] ?? '');
$page       = max(1, intval($_GET['page'] ?? 1));
$perPage    = 10;
$offset     = ($page - 1) * $perPage;

$where  = $search ? "WHERE p.name LIKE ? OR c.name LIKE ?" : "";
$params = $search ? ["%$search%", "%$search%"] : [];

$total = $db->prepare("SELECT COUNT(*) FROM products p
                        JOIN categories c ON p.category_id = c.id $where");
$total->execute($params);
$totalRows = $total->fetchColumn();
$totalPages = max(1, ceil($totalRows / $perPage));

$stmt = $db->prepare("SELECT p.*, c.name as category_name
                       FROM products p
                       JOIN categories c ON p.category_id = c.id
                       $where ORDER BY p.id DESC LIMIT $perPage OFFSET $offset");
$stmt->execute($params);
$products = $stmt->fetchAll();

$categories = $db->query("SELECT * FROM categories ORDER BY name")->fetchAll();

// Edit mode
$editProduct = null;
if (isset($_GET['edit'])) {
    $stmt = $db->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([intval($_GET['edit'])]);
    $editProduct = $stmt->fetch();
}

include 'includes/header.php';
?>

<div class="page-header">
    <div>
        <h1>Products</h1>
        <p><?= $totalRows ?> products total</p>
    </div>
    <button class="btn btn-primary" onclick="openModal('addModal')">
        <i class="fas fa-plus"></i> Add Product
    </button>
</div>

<?php if ($msg): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($msg) ?></div><?php endif; ?>
<?php if ($err): ?><div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($err) ?></div><?php endif; ?>

<div class="card">
    <div class="card-header">
        <span class="card-title">All Products</span>
        <form method="GET" class="search-bar">
            <div class="search-input-wrap">
                <i class="fas fa-search"></i>
                <input type="text" name="search" class="form-control"
                       placeholder="Search products..." value="<?= htmlspecialchars($search) ?>">
            </div>
            <button type="submit" class="btn btn-secondary btn-sm">Search</button>
            <?php if ($search): ?><a href="products.php" class="btn btn-secondary btn-sm">Clear</a><?php endif; ?>
        </form>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($products)): ?>
                <tr><td colspan="7">
                    <div class="empty-state">
                        <i class="fas fa-box-open"></i>
                        <p>No products found</p>
                    </div>
                </td></tr>
                <?php else: ?>
                <?php foreach ($products as $p): ?>
                <tr>
                    <td><strong>#<?= $p['id'] ?></strong></td>
                    <td>
                        <?php if ($p['image_url']): ?>
                            <img src="<?= htmlspecialchars($p['image_url']) ?>"
                                 class="product-thumb"
                                 onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                            <div class="product-thumb-placeholder" style="display:none;">
                                <i class="fas fa-image"></i>
                            </div>
                        <?php else: ?>
                            <div class="product-thumb-placeholder"><i class="fas fa-image"></i></div>
                        <?php endif; ?>
                    </td>
                    <td>
                        <strong><?= htmlspecialchars($p['name']) ?></strong>
                        <div style="font-size:12px;color:var(--text-muted);margin-top:2px;">
                            <?= mb_substr(htmlspecialchars($p['description']), 0, 50) ?>...
                        </div>
                    </td>
                    <td><?= htmlspecialchars($p['category_name']) ?></td>
                    <td><strong>Rs. <?= number_format($p['price']) ?></strong></td>
                    <td>
                        <span class="badge <?= $p['stock'] > 0 ? 'badge-active' : 'badge-inactive' ?>">
                            <?= $p['stock'] ?> <?= $p['stock'] > 0 ? 'In Stock' : 'Out' ?>
                        </span>
                    </td>
                    <td>
                        <div class="actions">
                            <button class="btn btn-secondary btn-sm btn-icon"
                                    onclick="openEdit(<?= htmlspecialchars(json_encode($p)) ?>)"
                                    title="Edit">
                                <i class="fas fa-edit"></i>
                            </button>
                            <form method="POST" style="display:inline;"
                                  onsubmit="return confirmDelete('Delete product: <?= htmlspecialchars(addslashes($p['name'])) ?>?')">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                <button type="submit" class="btn btn-danger btn-sm btn-icon" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
    <div class="pagination">
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <a href="?page=<?= $i ?>&search=<?= urlencode($search) ?>"
               class="page-btn <?= $i === $page ? 'active' : '' ?>"><?= $i ?></a>
        <?php endfor; ?>
    </div>
    <?php endif; ?>
</div>

<!-- Add Product Modal -->
<div class="modal-overlay" id="addModal">
    <div class="modal">
        <div class="modal-header">
            <span class="modal-title"><i class="fas fa-plus" style="color:var(--primary);margin-right:8px;"></i>Add New Product</span>
            <button class="modal-close" onclick="closeModal('addModal')"><i class="fas fa-times"></i></button>
        </div>
        <form method="POST">
            <input type="hidden" name="action" value="add">
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Product Name *</label>
                    <input type="text" name="name" class="form-control" placeholder="e.g. Wireless Earbuds Pro" required>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Price (Rs.) *</label>
                        <input type="number" name="price" class="form-control" placeholder="e.g. 3999" step="0.01" min="0" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Stock *</label>
                        <input type="number" name="stock" class="form-control" placeholder="e.g. 50" min="0" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Category *</label>
                    <select name="category_id" class="form-control" required>
                        <option value="">Select category</option>
                        <?php foreach ($categories as $c): ?>
                            <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Image URL</label>
                    <input type="url" name="image_url" id="addImgUrl" class="form-control"
                           placeholder="https://example.com/image.jpg"
                           oninput="previewImg('addImgUrl','addImgPreview')">
                    <img id="addImgPreview" class="img-preview" src="" alt="Preview">
                    <div class="form-hint">Paste a direct image URL. Use Unsplash, Imgur, etc.</div>
                </div>
                <div class="form-group">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" placeholder="Product description..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('addModal')">Cancel</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Product</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Product Modal -->
<div class="modal-overlay" id="editModal">
    <div class="modal">
        <div class="modal-header">
            <span class="modal-title"><i class="fas fa-edit" style="color:var(--primary);margin-right:8px;"></i>Edit Product</span>
            <button class="modal-close" onclick="closeModal('editModal')"><i class="fas fa-times"></i></button>
        </div>
        <form method="POST">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="id" id="editId">
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Product Name *</label>
                    <input type="text" name="name" id="editName" class="form-control" required>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Price (Rs.) *</label>
                        <input type="number" name="price" id="editPrice" class="form-control" step="0.01" min="0" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Stock *</label>
                        <input type="number" name="stock" id="editStock" class="form-control" min="0" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Category *</label>
                    <select name="category_id" id="editCategory" class="form-control" required>
                        <option value="">Select category</option>
                        <?php foreach ($categories as $c): ?>
                            <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Image URL</label>
                    <input type="url" name="image_url" id="editImgUrl" class="form-control"
                           oninput="previewImg('editImgUrl','editImgPreview')">
                    <img id="editImgPreview" class="img-preview" src="" alt="Preview">
                </div>
                <div class="form-group">
                    <label class="form-label">Description</label>
                    <textarea name="description" id="editDescription" class="form-control"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('editModal')">Cancel</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update Product</button>
            </div>
        </form>
    </div>
</div>

<script>
function openModal(id) { document.getElementById(id).classList.add('open'); }
function closeModal(id) { document.getElementById(id).classList.remove('open'); }

function openEdit(p) {
    document.getElementById('editId').value        = p.id;
    document.getElementById('editName').value      = p.name;
    document.getElementById('editPrice').value     = p.price;
    document.getElementById('editStock').value     = p.stock;
    document.getElementById('editCategory').value  = p.category_id;
    document.getElementById('editDescription').value = p.description || '';
    const imgUrl = p.image_url || '';
    document.getElementById('editImgUrl').value    = imgUrl;
    previewImg('editImgUrl', 'editImgPreview');
    openModal('editModal');
}

function previewImg(inputId, previewId) {
    const url = document.getElementById(inputId).value.trim();
    const img = document.getElementById(previewId);
    if (url) {
        img.src = url;
        img.classList.add('show');
        img.onerror = () => img.classList.remove('show');
    } else {
        img.classList.remove('show');
    }
}

// Close modal on overlay click
document.querySelectorAll('.modal-overlay').forEach(overlay => {
    overlay.addEventListener('click', e => {
        if (e.target === overlay) overlay.classList.remove('open');
    });
});
</script>

<?php include 'includes/footer.php'; ?>