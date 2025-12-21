<?php
$currentPage = 'products';
require_once 'includes/header.php';

// Get product by slug
$slug = isset($_GET['slug']) ? $conn->real_escape_string($_GET['slug']) : '';
$product = null;

if ($slug) {
    $result = $conn->query("SELECT p.*, c.name as category_name, c.slug as category_slug 
        FROM products p 
        LEFT JOIN categories c ON p.category_id = c.id 
        WHERE p.slug = '$slug' AND p.status = 1");
    $product = $result->fetch_assoc();
}

if (!$product) {
    header('Location: products.php');
    exit;
}

$pageTitle = $product['name'];

// Get related products
$relatedProducts = $conn->query("SELECT * FROM products 
    WHERE category_id = {$product['category_id']} 
    AND id != {$product['id']} 
    AND status = 1 
    ORDER BY RAND() LIMIT 4");
?>

<!-- Breadcrumb -->
<nav class="bg-light py-3">
    <div class="container">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>">Home</a></li>
            <li class="breadcrumb-item"><a href="products.php">Products</a></li>
            <li class="breadcrumb-item"><a href="products.php?category=<?php echo $product['category_slug']; ?>"><?php echo htmlspecialchars($product['category_name']); ?></a></li>
            <li class="breadcrumb-item active"><?php echo htmlspecialchars($product['name']); ?></li>
        </ol>
    </div>
</nav>

<!-- Product Detail -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <!-- Product Image -->
            <div class="col-lg-5 mb-4">
                <div class="product-detail-image">
                    <img src="<?php echo UPLOADS_URL . ($product['image'] ?: 'placeholder.svg'); ?>" 
                         alt="<?php echo htmlspecialchars($product['name']); ?>" class="img-fluid"
                         onerror="this.src='<?php echo UPLOADS_URL; ?>placeholder.svg'">
                </div>
            </div>

            <!-- Product Info -->
            <div class="col-lg-7">
                <span class="badge bg-primary mb-2"><?php echo htmlspecialchars($product['category_name']); ?></span>
                <h1 class="h2 mb-3"><?php echo htmlspecialchars($product['name']); ?></h1>
                
                <div class="mb-3">
                    <span class="badge <?php echo $product['stock_status'] == 'in_stock' ? 'bg-success' : 'bg-danger'; ?> fs-6">
                        <?php echo $product['stock_status'] == 'in_stock' ? 'In Stock' : 'Out of Stock'; ?>
                    </span>
                </div>

                <div class="h4 text-primary mb-4">
                    <i class="fas fa-tag me-2"></i>Contact us for best price
                </div>

                <div class="row mb-4 g-3">
                    <div class="col-6">
                        <div class="bg-light rounded p-3 text-center">
                            <i class="fas fa-bolt text-warning fa-2x mb-2"></i>
                            <small class="text-muted d-block">Hash Rate</small>
                            <strong><?php echo htmlspecialchars($product['hash_rate']); ?></strong>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="bg-light rounded p-3 text-center">
                            <i class="fas fa-plug text-danger fa-2x mb-2"></i>
                            <small class="text-muted d-block">Power</small>
                            <strong><?php echo htmlspecialchars($product['power_consumption']); ?></strong>
                        </div>
                    </div>
                </div>

                <?php if ($product['description']): ?>
                <p class="text-muted mb-4"><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
                <?php endif; ?>

                <!-- Action Buttons -->
                <div class="d-flex gap-3 mb-4 flex-wrap">
                    <button type="button" class="btn btn-primary btn-lg" data-bs-toggle="modal" data-bs-target="#interestedModal">
                        <i class="fas fa-hand-pointer me-2"></i>I'm Interested
                    </button>
                    <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $settings['whatsapp_number'] ?? '919328467501'); ?>?text=<?php echo urlencode("Hi! I'm interested in " . $product['name'] . ". Please share the best price and availability. Thank you!"); ?>" 
                       class="btn btn-success btn-lg" target="_blank">
                        <i class="fab fa-whatsapp me-2"></i>WhatsApp
                    </a>
                    <a href="tel:<?php echo $settings['contact_phone'] ?? '+919328467501'; ?>" class="btn btn-outline-primary btn-lg">
                        <i class="fas fa-phone me-2"></i>Call Now
                    </a>
                </div>

                <!-- Specifications -->
                <?php if ($product['specifications']): ?>
                <h5 class="mb-3">Specifications</h5>
                <table class="table table-bordered spec-table">
                    <?php 
                    $specs = explode("\n", $product['specifications']);
                    foreach ($specs as $spec):
                        $parts = explode(':', $spec, 2);
                        if (count($parts) == 2):
                    ?>
                    <tr>
                        <th><?php echo htmlspecialchars(trim($parts[0])); ?></th>
                        <td><?php echo htmlspecialchars(trim($parts[1])); ?></td>
                    </tr>
                    <?php endif; endforeach; ?>
                </table>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- Related Products -->
<?php if ($relatedProducts->num_rows > 0): ?>
<section class="py-5 bg-light">
    <div class="container">
        <h3 class="mb-4">Related Products</h3>
        <div class="row g-4">
            <?php while ($related = $relatedProducts->fetch_assoc()): ?>
            <div class="col-lg-3 col-md-4 col-6">
                <div class="product-card">
                    <a href="product.php?slug=<?php echo $related['slug']; ?>" class="product-image">
                        <img src="<?php echo UPLOADS_URL . ($related['image'] ?: 'placeholder.svg'); ?>" 
                             alt="<?php echo htmlspecialchars($related['name']); ?>"
                             onerror="this.src='<?php echo UPLOADS_URL; ?>placeholder.svg'">
                    </a>
                    <div class="product-info">
                        <a href="product.php?slug=<?php echo $related['slug']; ?>" class="text-decoration-none">
                            <h3 class="product-name"><?php echo htmlspecialchars($related['name']); ?></h3>
                        </a>
                        <div class="product-specs">
                            <div><i class="fas fa-bolt"></i> <?php echo htmlspecialchars($related['hash_rate']); ?></div>
                        </div>
                        <a href="product.php?slug=<?php echo $related['slug']; ?>" class="btn btn-primary btn-enquiry">
                            View Details
                        </a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- I'm Interested Modal -->
<div class="modal fade" id="interestedModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="fas fa-hand-pointer me-2"></i>I'm Interested</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted mb-3">Interested in <strong><?php echo htmlspecialchars($product['name']); ?></strong>? Submit your details and we'll contact you with the best price!</p>
                
                <div id="interestedSuccess" class="alert alert-success d-none">
                    <i class="fas fa-check-circle me-2"></i>Thank you! We'll contact you soon.
                </div>
                
                <form id="interestedForm">
                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                    <input type="hidden" name="product_name" value="<?php echo htmlspecialchars($product['name']); ?>">
                    
                    <div class="mb-3">
                        <label class="form-label">Your Name *</label>
                        <input type="text" name="name" class="form-control" placeholder="Enter your name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Phone Number *</label>
                        <input type="tel" name="phone" class="form-control" placeholder="+91 XXXXX XXXXX" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email (Optional)</label>
                        <input type="email" name="email" class="form-control" placeholder="your@email.com">
                    </div>
                    <button type="submit" class="btn btn-primary w-100 btn-lg">
                        <i class="fas fa-paper-plane me-2"></i>Submit
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('interestedForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const btn = this.querySelector('button[type="submit"]');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Submitting...';
    
    fetch('<?php echo SITE_URL; ?>/submit-inquiry.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.getElementById('interestedSuccess').classList.remove('d-none');
            this.style.display = 'none';
            setTimeout(() => {
                bootstrap.Modal.getInstance(document.getElementById('interestedModal')).hide();
                // Reset form for next time
                setTimeout(() => {
                    this.reset();
                    this.style.display = 'block';
                    document.getElementById('interestedSuccess').classList.add('d-none');
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fas fa-paper-plane me-2"></i>Submit';
                }, 500);
            }, 2000);
        } else {
            alert(data.message || 'Error submitting. Please try again.');
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-paper-plane me-2"></i>Submit';
        }
    })
    .catch(error => {
        alert('Error submitting. Please try again.');
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-paper-plane me-2"></i>Submit';
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>
