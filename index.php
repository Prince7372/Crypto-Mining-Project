<?php
$pageTitle = 'Home';
$currentPage = 'home';
require_once 'includes/header.php';

// Get featured products
$featuredProducts = $conn->query("SELECT p.*, c.name as category_name FROM products p 
    LEFT JOIN categories c ON p.category_id = c.id 
    WHERE p.featured = 1 AND p.status = 1 
    ORDER BY p.created_at DESC LIMIT 10");

// Get all products for grid
$allProducts = $conn->query("SELECT p.*, c.name as category_name FROM products p 
    LEFT JOIN categories c ON p.category_id = c.id 
    WHERE p.status = 1 
    ORDER BY p.created_at DESC LIMIT 15");

// Get categories
$categories = $conn->query("SELECT * FROM categories WHERE status = 1");
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="mb-4"><?php echo $settings['site_tagline'] ?? 'Leading Crypto Mining Machine Supplier'; ?></h1>
                <p class="lead mb-4">Premium ASIC miners, GPU rigs, and mining accessories. Trusted by miners worldwide with competitive prices and excellent support.</p>
                <a href="products.php" class="btn btn-light btn-lg me-3">
                    <i class="fas fa-shopping-cart me-2"></i>View Products
                </a>
                <a href="contact.php" class="btn btn-outline-light btn-lg">
                    <i class="fas fa-phone me-2"></i>Get Quote
                </a>
            </div>
            <div class="col-lg-6 text-center mt-4 mt-lg-0">
                <div class="hero-image-container">
                    <img src="<?php echo SITE_URL; ?>/assets/img/machine.png" 
                         alt="Crypto Mining Machine" 
                         class="hero-machine-img"
                         onerror="this.src='<?php echo UPLOADS_URL; ?>placeholder.svg'">
                    <div class="hero-glow"></div>
                    
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Trust Badges -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-3 col-6">
                <div class="trust-badge">
                    <i class="fas fa-shield-alt"></i>
                    <h5>Verified Seller</h5>
                    <p class="small text-muted mb-0">Trusted & Certified</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="trust-badge">
                    <i class="fas fa-truck"></i>
                    <h5>Fast Shipping</h5>
                    <p class="small text-muted mb-0">Worldwide Delivery</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="trust-badge">
                    <i class="fas fa-headset"></i>
                    <h5>24/7 Support</h5>
                    <p class="small text-muted mb-0">Expert Assistance</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="trust-badge">
                    <i class="fas fa-certificate"></i>
                    <h5>Warranty</h5>
                    <p class="small text-muted mb-0">Manufacturer Backed</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Featured Products</h2>
            <p class="section-subtitle">Top-selling mining machines with best performance</p>
        </div>
        <div class="product-grid">
            <?php while ($product = $featuredProducts->fetch_assoc()): 
                $productImg = $product['image_url'] ?: UPLOADS_URL . ($product['image'] ?: 'placeholder.svg');
            ?>
            <div class="product-item">
                <div class="product-card">
                    <a href="product.php?slug=<?php echo $product['slug']; ?>" class="product-image">
                        <span class="badge-featured">Featured</span>
                        <span class="badge-stock badge <?php echo $product['stock_status'] == 'in_stock' ? 'bg-success' : 'bg-danger'; ?>">
                            <?php echo $product['stock_status'] == 'in_stock' ? 'In Stock' : 'Out of Stock'; ?>
                        </span>
                        <img src="<?php echo $productImg; ?>" 
                             alt="<?php echo htmlspecialchars($product['name']); ?>"
                             onerror="this.src='<?php echo UPLOADS_URL; ?>placeholder.svg'">
                    </a>
                    <div class="product-info">
                        <a href="product.php?slug=<?php echo $product['slug']; ?>" class="text-decoration-none"><h3 class="product-name"><?php echo htmlspecialchars($product['name']); ?></h3></a>
                        <div class="product-specs">
                            <div><i class="fas fa-bolt"></i> <?php echo htmlspecialchars($product['hash_rate']); ?></div>
                            <div><i class="fas fa-plug"></i> <?php echo htmlspecialchars($product['power_consumption']); ?></div>
                        </div>
                        <a href="contact.php?product=<?php echo urlencode($product['name']); ?>" class="btn btn-primary btn-enquiry">
                            <i class="fas fa-phone-alt me-1"></i> Contact for Price
                        </a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Browse by Category</h2>
            <p class="section-subtitle">Find the perfect mining equipment for your needs</p>
        </div>
        <div class="row g-4">
            <?php 
            $categoryIcons = ['asic-miners' => 'fa-microchip', 'gpu-miners' => 'fa-desktop', 'accessories' => 'fa-tools'];
            while ($cat = $categories->fetch_assoc()): 
            ?>
            <div class="col-md-4">
                <a href="products.php?category=<?php echo $cat['slug']; ?>" class="text-decoration-none">
                    <div class="service-card">
                        <div class="icon">
                            <i class="fas <?php echo $categoryIcons[$cat['slug']] ?? 'fa-box'; ?>"></i>
                        </div>
                        <h4><?php echo htmlspecialchars($cat['name']); ?></h4>
                        <p class="text-muted"><?php echo htmlspecialchars($cat['description']); ?></p>
                    </div>
                </a>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<!-- All Products Grid -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Our Products</h2>
            <p class="section-subtitle">Complete range of crypto mining equipment</p>
        </div>
        <div class="product-grid">
            <?php while ($product = $allProducts->fetch_assoc()): 
                $productImg = $product['image_url'] ?: UPLOADS_URL . ($product['image'] ?: 'placeholder.svg');
            ?>
            <div class="product-item">
                <div class="product-card">
                    <a href="product.php?slug=<?php echo $product['slug']; ?>" class="product-image">
                        <?php if ($product['featured']): ?>
                        <span class="badge-featured">Featured</span>
                        <?php endif; ?>
                        <span class="badge-stock badge <?php echo $product['stock_status'] == 'in_stock' ? 'bg-success' : 'bg-danger'; ?>">
                            <?php echo $product['stock_status'] == 'in_stock' ? 'In Stock' : 'Out of Stock'; ?>
                        </span>
                        <img src="<?php echo $productImg; ?>" 
                             alt="<?php echo htmlspecialchars($product['name']); ?>"
                             onerror="this.src='<?php echo UPLOADS_URL; ?>placeholder.svg'">
                    </a>
                    <div class="product-info">
                        <a href="product.php?slug=<?php echo $product['slug']; ?>" class="text-decoration-none"><h3 class="product-name"><?php echo htmlspecialchars($product['name']); ?></h3></a>
                        <div class="product-specs">
                            <div><i class="fas fa-bolt"></i> <?php echo htmlspecialchars($product['hash_rate']); ?></div>
                            <div><i class="fas fa-plug"></i> <?php echo htmlspecialchars($product['power_consumption']); ?></div>
                        </div>
                        <a href="contact.php?product=<?php echo urlencode($product['name']); ?>" class="btn btn-primary btn-enquiry">
                            <i class="fas fa-phone-alt me-1"></i> Contact for Price
                        </a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        <div class="text-center mt-5">
            <a href="products.php" class="btn btn-outline-primary btn-lg">View All Products</a>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-5 bg-primary text-white">
    <div class="container text-center">
        <h2 class="mb-4">Ready to Start Mining?</h2>
        <p class="lead mb-4">Contact us today for the best prices and expert consultation</p>
        <a href="contact.php" class="btn btn-light btn-lg me-3">Contact Us</a>
        <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $settings['whatsapp_number'] ?? '919328467501'); ?>?text=<?php echo urlencode("Hi! I'm interested in starting crypto mining. Please help me with the best products and pricing."); ?>" class="btn btn-success btn-lg" target="_blank">
            <i class="fab fa-whatsapp me-2"></i>WhatsApp Us
        </a>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
