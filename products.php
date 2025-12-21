<?php
$pageTitle = 'Products';
$currentPage = 'products';
require_once 'includes/header.php';

// Get top 3 featured products for slider
$sliderProducts = $conn->query("SELECT p.*, c.name as category_name FROM products p 
    LEFT JOIN categories c ON p.category_id = c.id 
    WHERE p.status = 1 AND p.featured = 1 
    ORDER BY p.created_at DESC LIMIT 3");

// Pagination
$perPage = 15;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $perPage;

// Category filter
$categoryFilter = isset($_GET['category']) ? $conn->real_escape_string($_GET['category']) : '';

// Search
$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';

// Build query
$whereClause = "WHERE p.status = 1";
if ($categoryFilter) {
    $whereClause .= " AND c.slug = '$categoryFilter'";
}
if ($search) {
    $whereClause .= " AND (p.name LIKE '%$search%' OR p.description LIKE '%$search%')";
}

// Get total count
$countResult = $conn->query("SELECT COUNT(*) as total FROM products p LEFT JOIN categories c ON p.category_id = c.id $whereClause");
$totalProducts = $countResult->fetch_assoc()['total'];
$totalPages = ceil($totalProducts / $perPage);

// Get products
$products = $conn->query("SELECT p.*, c.name as category_name, c.slug as category_slug 
    FROM products p 
    LEFT JOIN categories c ON p.category_id = c.id 
    $whereClause 
    ORDER BY p.featured DESC, p.created_at DESC 
    LIMIT $offset, $perPage");

// Get categories
$categories = $conn->query("SELECT * FROM categories WHERE status = 1");
?>

<!-- Hero Slider -->
<section class="product-hero-slider" id="productSlider">
    <?php 
    $slideIndex = 0; 
    $slidesData = [];
    while ($slide = $sliderProducts->fetch_assoc()) {
        $slidesData[] = $slide;
    }
    foreach ($slidesData as $slide): 
        $slideImg = $slide['image_url'] ?: UPLOADS_URL . ($slide['image'] ?: 'placeholder.svg');
    ?>
    <div class="hero-slide <?php echo $slideIndex === 0 ? 'active' : ''; ?>" style="background-image: url('<?php echo $slideImg; ?>');">
        <div class="slide-overlay"></div>
        <div class="container h-100">
            <div class="row h-100 align-items-center">
                <div class="col-lg-7">
                    <div class="slide-content">
                        <span class="slide-category"><?php echo htmlspecialchars($slide['category_name']); ?></span>
                        <h1 class="slide-title"><?php echo htmlspecialchars($slide['name']); ?></h1>
                        <div class="slide-specs">
                            <span><i class="fas fa-bolt"></i> <?php echo htmlspecialchars($slide['hash_rate']); ?></span>
                            <span><i class="fas fa-plug"></i> <?php echo htmlspecialchars($slide['power_consumption']); ?></span>
                        </div>
                        <div class="slide-buttons">
                            <a href="product.php?slug=<?php echo $slide['slug']; ?>" class="btn btn-primary btn-lg">
                                <i class="fas fa-eye me-2"></i>View Details
                            </a>
                            <a href="contact.php?product=<?php echo urlencode($slide['name']); ?>" class="btn btn-outline-light btn-lg">
                                <i class="fas fa-phone me-2"></i>Get Quote
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php $slideIndex++; endforeach; ?>
    
    <!-- Navigation Arrows -->
    <button type="button" class="slider-arrow slider-prev" id="sliderPrev">
        <i class="fas fa-chevron-left"></i>
    </button>
    <button type="button" class="slider-arrow slider-next" id="sliderNext">
        <i class="fas fa-chevron-right"></i>
    </button>
    
    <!-- Dots -->
    <div class="slider-dots" id="sliderDots">
        <?php for ($i = 0; $i < count($slidesData); $i++): ?>
        <button type="button" class="slider-dot <?php echo $i === 0 ? 'active' : ''; ?>" data-slide="<?php echo $i; ?>"></button>
        <?php endfor; ?>
    </div>
</section>

<script>
(function() {
    const slider = document.getElementById('productSlider');
    if (!slider) return;
    
    const slides = slider.querySelectorAll('.hero-slide');
    const dots = slider.querySelectorAll('.slider-dot');
    const prevBtn = document.getElementById('sliderPrev');
    const nextBtn = document.getElementById('sliderNext');
    
    let currentIndex = 0;
    let autoSlideTimer;
    const autoSlideInterval = 5000;
    
    function showSlide(index) {
        if (index >= slides.length) index = 0;
        if (index < 0) index = slides.length - 1;
        
        slides.forEach((slide, i) => {
            slide.classList.remove('active');
            if (i === index) slide.classList.add('active');
        });
        
        dots.forEach((dot, i) => {
            dot.classList.remove('active');
            if (i === index) dot.classList.add('active');
        });
        
        currentIndex = index;
    }
    
    function nextSlide() {
        showSlide(currentIndex + 1);
    }
    
    function prevSlide() {
        showSlide(currentIndex - 1);
    }
    
    function startAutoSlide() {
        stopAutoSlide();
        autoSlideTimer = setInterval(nextSlide, autoSlideInterval);
    }
    
    function stopAutoSlide() {
        if (autoSlideTimer) clearInterval(autoSlideTimer);
    }
    
    // Event listeners
    if (prevBtn) prevBtn.addEventListener('click', function() { prevSlide(); startAutoSlide(); });
    if (nextBtn) nextBtn.addEventListener('click', function() { nextSlide(); startAutoSlide(); });
    
    dots.forEach((dot, i) => {
        dot.addEventListener('click', function() {
            showSlide(i);
            startAutoSlide();
        });
    });
    
    // Touch/Swipe
    let touchStartX = 0;
    slider.addEventListener('touchstart', e => { touchStartX = e.touches[0].clientX; }, {passive: true});
    slider.addEventListener('touchend', e => {
        const diff = touchStartX - e.changedTouches[0].clientX;
        if (Math.abs(diff) > 50) {
            diff > 0 ? nextSlide() : prevSlide();
            startAutoSlide();
        }
    }, {passive: true});
    
    // Pause on hover
    slider.addEventListener('mouseenter', stopAutoSlide);
    slider.addEventListener('mouseleave', startAutoSlide);
    
    // Start
    startAutoSlide();
})();
</script>

<!-- Page Header -->
<section class="page-header-mini">
    <div class="container">
        <h2>Our Products</h2>
        <p class="mb-0">Premium Crypto Mining Equipment</p>
    </div>
</section>

<!-- Products Section -->
<section class="py-5">
    <div class="container">
        <!-- Filters -->
        <div class="row mb-4">
            <div class="col-md-8">
                <div class="category-filter">
                    <a href="products.php" class="btn btn-outline-primary <?php echo !$categoryFilter ? 'active' : ''; ?>">All</a>
                    <?php while ($cat = $categories->fetch_assoc()): ?>
                    <a href="products.php?category=<?php echo $cat['slug']; ?>" 
                       class="btn btn-outline-primary <?php echo $categoryFilter == $cat['slug'] ? 'active' : ''; ?>">
                        <?php echo htmlspecialchars($cat['name']); ?>
                    </a>
                    <?php endwhile; ?>
                </div>
            </div>
            <div class="col-md-4">
                <form action="products.php" method="GET" class="d-flex">
                    <?php if ($categoryFilter): ?>
                    <input type="hidden" name="category" value="<?php echo htmlspecialchars($categoryFilter); ?>">
                    <?php endif; ?>
                    <input type="text" name="search" id="productSearch" class="form-control" 
                           placeholder="Search products..." value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit" class="btn btn-primary ms-2"><i class="fas fa-search"></i></button>
                </form>
            </div>
        </div>

        <!-- Results Info -->
        <div class="mb-4">
            <p class="text-muted">Showing <?php echo min($offset + 1, $totalProducts); ?>-<?php echo min($offset + $perPage, $totalProducts); ?> of <?php echo $totalProducts; ?> products</p>
        </div>

        <!-- Product Grid -->
        <?php if ($products->num_rows > 0): ?>
        <div class="product-grid">
            <?php while ($product = $products->fetch_assoc()): 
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
                        <small class="text-muted"><?php echo htmlspecialchars($product['category_name']); ?></small>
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

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
        <nav class="mt-5">
            <ul class="pagination justify-content-center">
                <?php if ($page > 1): ?>
                <li class="page-item">
                    <a class="page-link" href="?page=<?php echo $page - 1; ?><?php echo $categoryFilter ? '&category=' . $categoryFilter : ''; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?>">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                </li>
                <?php endif; ?>
                
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                    <a class="page-link" href="?page=<?php echo $i; ?><?php echo $categoryFilter ? '&category=' . $categoryFilter : ''; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?>">
                        <?php echo $i; ?>
                    </a>
                </li>
                <?php endfor; ?>
                
                <?php if ($page < $totalPages): ?>
                <li class="page-item">
                    <a class="page-link" href="?page=<?php echo $page + 1; ?><?php echo $categoryFilter ? '&category=' . $categoryFilter : ''; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?>">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </nav>
        <?php endif; ?>

        <?php else: ?>
        <div class="text-center py-5">
            <i class="fas fa-box-open fa-4x text-muted mb-4"></i>
            <h4>No products found</h4>
            <p class="text-muted">Try adjusting your search or filter criteria</p>
            <a href="products.php" class="btn btn-primary">View All Products</a>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
