<?php
$pageTitle = 'Products';
$currentPage = 'products';

// Start session and include database BEFORE any output
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/database.php';

$action = $_GET['action'] ?? 'list';
$editId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$message = '';
$error = '';

// Handle form submissions BEFORE including header
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $conn->real_escape_string($_POST['name']);
    $slug = $conn->real_escape_string($_POST['slug'] ?: strtolower(preg_replace('/[^a-z0-9]+/', '-', strtolower($name))));
    $category_id = (int)$_POST['category_id'];
    $hash_rate = $conn->real_escape_string($_POST['hash_rate']);
    $power_consumption = $conn->real_escape_string($_POST['power_consumption']);
    $description = $conn->real_escape_string($_POST['description']);
    $specifications = $conn->real_escape_string($_POST['specifications']);
    $stock_status = $conn->real_escape_string($_POST['stock_status']);
    $image_url = $conn->real_escape_string($_POST['image_url'] ?? '');
    $featured = isset($_POST['featured']) ? 1 : 0;
    $status = isset($_POST['status']) ? 1 : 0;
    
    // Handle image upload
    $image = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0 && $_FILES['image']['size'] > 0) {
        $uploadDir = __DIR__ . '/../uploads/products/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
        
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowedExt = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        
        if (in_array($ext, $allowedExt)) {
            $image = $slug . '-' . time() . '.' . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $image);
        }
    }
    
    if ($editId) {
        // Update
        $imageUpdate = $image ? ", image = '$image'" : "";
        $conn->query("UPDATE products SET 
            name = '$name', slug = '$slug', category_id = $category_id, 
            hash_rate = '$hash_rate', power_consumption = '$power_consumption', 
            description = '$description', specifications = '$specifications',
            stock_status = '$stock_status', image_url = '$image_url', featured = $featured, status = $status $imageUpdate
            WHERE id = $editId");
        $message = 'Product updated successfully!';
    } else {
        // Insert
        $conn->query("INSERT INTO products (name, slug, category_id, image, image_url, hash_rate, power_consumption, description, specifications, stock_status, featured, status) 
            VALUES ('$name', '$slug', $category_id, '$image', '$image_url', '$hash_rate', '$power_consumption', '$description', '$specifications', '$stock_status', $featured, $status)");
        $message = 'Product added successfully!';
    }
    
    header("Location: products.php?message=" . urlencode($message));
    exit;
}

// Handle delete BEFORE including header
if (isset($_GET['delete'])) {
    $deleteId = (int)$_GET['delete'];
    $conn->query("DELETE FROM products WHERE id = $deleteId");
    header("Location: products.php?message=" . urlencode('Product deleted successfully!'));
    exit;
}

// Now include header (after all redirects)
require_once 'includes/header.php';

// Get categories for dropdown
$categories = $conn->query("SELECT * FROM categories WHERE status = 1");

// Get product for editing
$product = null;
if ($editId) {
    $product = $conn->query("SELECT * FROM products WHERE id = $editId")->fetch_assoc();
}

// Get all products for listing
$products = $conn->query("SELECT p.*, c.name as category_name FROM products p 
    LEFT JOIN categories c ON p.category_id = c.id 
    ORDER BY p.created_at DESC");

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
    <h5 class="mb-4"><?php echo $editId ? 'Edit' : 'Add New'; ?> Product</h5>
    <form method="POST" enctype="multipart/form-data">
        <div class="row g-3">
            <div class="col-md-8">
                <label class="form-label">Product Name *</label>
                <input type="text" name="name" class="form-control" required 
                       value="<?php echo htmlspecialchars($product['name'] ?? ''); ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Slug</label>
                <input type="text" name="slug" class="form-control" 
                       value="<?php echo htmlspecialchars($product['slug'] ?? ''); ?>" 
                       placeholder="Auto-generated if empty">
            </div>
            <div class="col-md-4">
                <label class="form-label">Category *</label>
                <select name="category_id" class="form-select" required>
                    <option value="">Select Category</option>
                    <?php while ($cat = $categories->fetch_assoc()): ?>
                    <option value="<?php echo $cat['id']; ?>" <?php echo ($product['category_id'] ?? '') == $cat['id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($cat['name']); ?>
                    </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Hash Rate</label>
                <input type="text" name="hash_rate" class="form-control" 
                       value="<?php echo htmlspecialchars($product['hash_rate'] ?? ''); ?>" placeholder="e.g., 110 TH/s">
            </div>
            <div class="col-md-4">
                <label class="form-label">Power Consumption</label>
                <input type="text" name="power_consumption" class="form-control" 
                       value="<?php echo htmlspecialchars($product['power_consumption'] ?? ''); ?>" placeholder="e.g., 3250W">
            </div>

            <div class="col-md-4">
                <label class="form-label">Stock Status</label>
                <select name="stock_status" class="form-select">
                    <option value="in_stock" <?php echo ($product['stock_status'] ?? '') == 'in_stock' ? 'selected' : ''; ?>>In Stock</option>
                    <option value="out_of_stock" <?php echo ($product['stock_status'] ?? '') == 'out_of_stock' ? 'selected' : ''; ?>>Out of Stock</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Image URL (External Link)</label>
                <input type="url" name="image_url" id="imageUrlInput" class="form-control" 
                       value="<?php echo htmlspecialchars($product['image_url'] ?? ''); ?>" 
                       placeholder="https://example.com/image.jpg"
                       onchange="previewImageUrl(this.value)">
                <small class="text-muted">Paste image URL from internet (preferred)</small>
            </div>
            <div class="col-md-6">
                <label class="form-label">Or Upload Image</label>
                <input type="file" name="image" class="form-control" accept="image/*" onchange="previewImage(this, 'imagePreview')">
                <small class="text-muted">Upload from your computer</small>
            </div>
            <div class="col-12">
                <label class="form-label">Image Preview</label>
                <div class="border rounded p-3 bg-light text-center">
                    <?php 
                    $previewSrc = '';
                    if ($product['image_url'] ?? '') {
                        $previewSrc = $product['image_url'];
                    } elseif ($product['image'] ?? '') {
                        $previewSrc = '../uploads/products/' . $product['image'];
                    }
                    ?>
                    <img src="<?php echo $previewSrc ?: '../uploads/products/placeholder.svg'; ?>" 
                         id="imagePreview" 
                         style="max-width: 200px; max-height: 150px; object-fit: contain;"
                         onerror="this.src='../uploads/products/placeholder.svg'">
                </div>
            </div>
            <div class="col-12">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="3"><?php echo htmlspecialchars($product['description'] ?? ''); ?></textarea>
            </div>
            <div class="col-12">
                <label class="form-label">Specifications (one per line: Label: Value)</label>
                <textarea name="specifications" class="form-control" rows="4" placeholder="Algorithm: SHA-256&#10;Hash Rate: 110 TH/s&#10;Power: 3250W"><?php echo htmlspecialchars($product['specifications'] ?? ''); ?></textarea>
            </div>
            <div class="col-12">
                <div class="form-check form-check-inline">
                    <input type="checkbox" name="featured" class="form-check-input" id="featured" <?php echo ($product['featured'] ?? 0) ? 'checked' : ''; ?>>
                    <label class="form-check-label" for="featured">Featured Product</label>
                </div>
                <div class="form-check form-check-inline">
                    <input type="checkbox" name="status" class="form-check-input" id="status" <?php echo ($product['status'] ?? 1) ? 'checked' : ''; ?>>
                    <label class="form-check-label" for="status">Active</label>
                </div>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Save Product</button>
                <a href="products.php" class="btn btn-secondary">Cancel</a>
            </div>
        </div>
    </form>
</div>

<?php else: ?>
<!-- Products List -->
<div class="content-card">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="mb-0">All Products (<?php echo $products->num_rows; ?>)</h5>
        <a href="products.php?action=add" class="btn btn-primary"><i class="fas fa-plus me-2"></i>Add Product</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Stock</th>
                    <th>Featured</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($p = $products->fetch_assoc()): ?>
                <tr>
                    <td>
                        <?php 
                        $imgSrc = $p['image_url'] ?: ($p['image'] ? '../uploads/products/' . $p['image'] : '../uploads/products/placeholder.svg');
                        ?>
                        <img src="<?php echo $imgSrc; ?>" 
                             width="50" height="50" class="rounded" style="object-fit: cover;"
                             onerror="this.src='../uploads/products/placeholder.svg'">
                    </td>
                    <td><?php echo htmlspecialchars($p['name']); ?></td>
                    <td><?php echo htmlspecialchars($p['category_name']); ?></td>
                    <td>
                        <span class="badge bg-<?php echo $p['stock_status'] == 'in_stock' ? 'success' : 'danger'; ?>">
                            <?php echo $p['stock_status'] == 'in_stock' ? 'In Stock' : 'Out'; ?>
                        </span>
                    </td>
                    <td><?php echo $p['featured'] ? '<i class="fas fa-star text-warning"></i>' : '-'; ?></td>
                    <td>
                        <a href="products.php?action=edit&id=<?php echo $p['id']; ?>" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="products.php?delete=<?php echo $p['id']; ?>" class="btn btn-sm btn-outline-danger" 
                           onclick="return confirmDelete()">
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
