<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';
requireAdmin();

$db = getDB();
$pageTitle = 'Categories';
$msg = $err = '';

// ── Handle POST actions ───────────────────────────────
$action = $_POST['action'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if ($action === 'add' || $action === 'edit') {
        $name      = trim($_POST['name'] ?? '');
        $image_url = trim($_POST['image_url'] ?? '');

        if (!$name) {
            $err = 'Category name is required.';
        } else {
            if ($action === 'add') {
                $db->prepare("INSERT INTO categories (name, image_url) VALUES (?, ?)")
                   ->execute([$name, $image_url]);
                $msg = 'Category added successfully!';
            } else {
                $id = intval($_POST['id']);
                $db->prepare("UPDATE categories SET name=?, image_url=? WHERE id=?")
                   ->execute([$name, $image_url, $id]);
                $msg = 'Category updated successfully!';
            }
        }
    }

    if ($action === 'delete') {
        $id = intval($_POST['id']);
        // Check if category has products
        $count = $db->prepare("SELECT COUNT(*) FROM products WHERE category_id = ?");
        $count->execute([$id]);
        if ($count->fetchColumn() > 0) {
            $err = 'Cannot delete — this category has products. Remove products first.';
        } else {
            $db->prepare("DELETE FROM categories WHERE id=?")->execute([$id]);
            $msg = 'Category deleted.';
        }
    }
}

// ── Fetch categories ──────────────────────────────────
$categories = $db->query("
    SELECT c.*, COUNT(p.id) as product_count
    FROM categories c
    LEFT JOIN products p ON c.id = p.category_id
    GROUP BY c.id
    ORDER BY c.id DESC
")->fetchAll();

include 'includes/header.php';
?>

<div class="page-header">
    <div>
        <h1>Categories</h1>
        <p><?= count($categories) ?> categories total</p>
    </div>
    <button class="btn btn-primary" onclick="openModal('addModal')">
        <i class="fas fa-plus"></i> Add Category
    </button>
</div>

<?php if ($msg): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($msg) ?></div><?php endif; ?>
<?php if ($err): ?><div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($err) ?></div><?php endif; ?>

<div class="card">
    <div class="card-header">
        <span class="card-title">All Categories</span>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Products</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($categories)): ?>
                <tr><td colspan="5">
                    <div class="empty-state">
                        <i class="fas fa-tags"></i>
                        <p>No categories found</p>
                    </div>
                </td></tr>
                <?php else: ?>
                <?php foreach ($categories as $c): ?>
                <tr>
                    <td><strong>#<?= $c['id'] ?></strong></td>
                    <td>
                        <?php if ($c['image_url']): ?>
                            <img src="<?= htmlspecialchars($c['image_url']) ?>"
                                 class="product-thumb"
                                 onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                            <div class="product-thumb-placeholder" style="display:none;">
                                <i class="fas fa-tag"></i>
                            </div>
                        <?php else: ?>
                            <div class="product-thumb-placeholder"><i class="fas fa-tag"></i></div>
                        <?php endif; ?>
                    </td>
                    <td><strong><?= htmlspecialchars($c['name']) ?></strong></td>
                    <td>
                        <span class="badge badge-active"><?= $c['product_count'] ?> products</span>
                    </td>
                    <td>
                        <div class="actions">
                            <button class="btn btn-secondary btn-sm btn-icon"
                                    onclick="openEdit(<?= htmlspecialchars(json_encode($c)) ?>)"
                                    title="Edit">
                                <i class="fas fa-edit"></i>
                            </button>
                            <form method="POST" style="display:inline;"
                                  onsubmit="return confirmDelete('Delete category: <?= htmlspecialchars(addslashes($c['name'])) ?>?')">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= $c['id'] ?>">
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
</div>

<!-- Add Category Modal -->
<div class="modal-overlay" id="addModal">
    <div class="modal">
        <div class="modal-header">
            <span class="modal-title"><i class="fas fa-plus" style="color:var(--primary);margin-right:8px;"></i>Add New Category</span>
            <button class="modal-close" onclick="closeModal('addModal')"><i class="fas fa-times"></i></button>
        </div>
        <form method="POST">
            <input type="hidden" name="action" value="add">
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Category Name *</label>
                    <input type="text" name="name" class="form-control"
                           placeholder="e.g. Electronics" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Image URL</label>
                    <input type="url" name="image_url" id="addImgUrl" class="form-control"
                           placeholder="https://example.com/image.jpg"
                           oninput="previewImg('addImgUrl','addImgPreview')">
                    <img id="addImgPreview" class="img-preview" src="" alt="Preview">
                    <div class="form-hint">Paste a direct image URL for the category icon.</div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('addModal')">Cancel</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Category</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Category Modal -->
<div class="modal-overlay" id="editModal">
    <div class="modal">
        <div class="modal-header">
            <span class="modal-title"><i class="fas fa-edit" style="color:var(--primary);margin-right:8px;"></i>Edit Category</span>
            <button class="modal-close" onclick="closeModal('editModal')"><i class="fas fa-times"></i></button>
        </div>
        <form method="POST">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="id" id="editId">
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Category Name *</label>
                    <input type="text" name="name" id="editName" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Image URL</label>
                    <input type="url" name="image_url" id="editImgUrl" class="form-control"
                           oninput="previewImg('editImgUrl','editImgPreview')">
                    <img id="editImgPreview" class="img-preview" src="" alt="Preview">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('editModal')">Cancel</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update Category</button>
            </div>
        </form>
    </div>
</div>

<script>
function openModal(id) { document.getElementById(id).classList.add('open'); }
function closeModal(id) { document.getElementById(id).classList.remove('open'); }

function openEdit(c) {
    document.getElementById('editId').value    = c.id;
    document.getElementById('editName').value  = c.name;
    const imgUrl = c.image_url || '';
    document.getElementById('editImgUrl').value = imgUrl;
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

document.querySelectorAll('.modal-overlay').forEach(overlay => {
    overlay.addEventListener('click', e => {
        if (e.target === overlay) overlay.classList.remove('open');
    });
});
</script>

<?php include 'includes/footer.php'; ?>