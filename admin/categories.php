<?php
$pageTitle = 'Categories';
$currentPage = 'categories';
require_once 'includes/header.php';

$action = $_GET['action'] ?? 'list';
$editId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$message = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $conn->real_escape_string($_POST['name']);
    $slug = $conn->real_escape_string($_POST['slug'] ?: strtolower(preg_replace('/[^a-z0-9]+/', '-', strtolower($name))));
    $description = $conn->real_escape_string($_POST['description']);
    $status = isset($_POST['status']) ? 1 : 0;
    
    if ($editId) {
        $conn->query("UPDATE categories SET name = '$name', slug = '$slug', description = '$description', status = $status WHERE id = $editId");
        $message = 'Category updated successfully!';
    } else {
        $conn->query("INSERT INTO categories (name, slug, description, status) VALUES ('$name', '$slug', '$description', $status)");
        $message = 'Category added successfully!';
    }
    
    header("Location: categories.php?message=" . urlencode($message));
    exit;
}

// Handle delete
if (isset($_GET['delete'])) {
    $deleteId = (int)$_GET['delete'];
    $conn->query("DELETE FROM categories WHERE id = $deleteId");
    header("Location: categories.php?message=" . urlencode('Category deleted successfully!'));
    exit;
}

// Get category for editing
$category = null;
if ($editId) {
    $category = $conn->query("SELECT * FROM categories WHERE id = $editId")->fetch_assoc();
}

// Get all categories
$categories = $conn->query("SELECT c.*, (SELECT COUNT(*) FROM products WHERE category_id = c.id) as product_count FROM categories c ORDER BY c.name");

$message = $_GET['message'] ?? '';
?>

<?php if ($message): ?>
<div class="alert alert-success alert-dismissible fade show">
    <?php echo htmlspecialchars($message); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<?php if ($action == 'add' || $action == 'edit'): ?>
<!-- Add/Edit Form -->
<div class="content-card">
    <h5 class="mb-4"><?php echo $editId ? 'Edit' : 'Add New'; ?> Category</h5>
    <form method="POST">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Category Name *</label>
                <input type="text" name="name" class="form-control" required 
                       value="<?php echo htmlspecialchars($category['name'] ?? ''); ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Slug</label>
                <input type="text" name="slug" class="form-control" 
                       value="<?php echo htmlspecialchars($category['slug'] ?? ''); ?>" 
                       placeholder="Auto-generated if empty">
            </div>
            <div class="col-12">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="3"><?php echo htmlspecialchars($category['description'] ?? ''); ?></textarea>
            </div>
            <div class="col-12">
                <div class="form-check">
                    <input type="checkbox" name="status" class="form-check-input" id="status" <?php echo ($category['status'] ?? 1) ? 'checked' : ''; ?>>
                    <label class="form-check-label" for="status">Active</label>
                </div>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Save Category</button>
                <a href="categories.php" class="btn btn-secondary">Cancel</a>
            </div>
        </div>
    </form>
</div>

<?php else: ?>
<!-- Categories List -->
<div class="content-card">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="mb-0">All Categories</h5>
        <a href="categories.php?action=add" class="btn btn-primary"><i class="fas fa-plus me-2"></i>Add Category</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Slug</th>
                    <th>Products</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($cat = $categories->fetch_assoc()): ?>
                <tr>
                    <td><strong><?php echo htmlspecialchars($cat['name']); ?></strong></td>
                    <td><code><?php echo htmlspecialchars($cat['slug']); ?></code></td>
                    <td><?php echo $cat['product_count']; ?></td>
                    <td>
                        <span class="badge bg-<?php echo $cat['status'] ? 'success' : 'secondary'; ?>">
                            <?php echo $cat['status'] ? 'Active' : 'Inactive'; ?>
                        </span>
                    </td>
                    <td>
                        <a href="categories.php?action=edit&id=<?php echo $cat['id']; ?>" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="categories.php?delete=<?php echo $cat['id']; ?>" class="btn btn-sm btn-outline-danger" 
                           onclick="return confirmDelete('This will not delete products in this category. Continue?')">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
