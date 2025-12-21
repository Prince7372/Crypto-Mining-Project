<?php
$pageTitle = 'Dashboard';
$currentPage = 'dashboard';
require_once 'includes/header.php';

// Get stats
$totalProducts = $conn->query("SELECT COUNT(*) as count FROM products WHERE status = 1")->fetch_assoc()['count'];
$totalUsers = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'] ?? 0;
$newEnquiries = $conn->query("SELECT COUNT(*) as count FROM enquiries WHERE status = 'new'")->fetch_assoc()['count'];
$totalEnquiries = $conn->query("SELECT COUNT(*) as count FROM enquiries")->fetch_assoc()['count'];
$inStockProducts = $conn->query("SELECT COUNT(*) as count FROM products WHERE stock_status = 'in_stock' AND status = 1")->fetch_assoc()['count'];
$outOfStockProducts = $conn->query("SELECT COUNT(*) as count FROM products WHERE stock_status = 'out_of_stock' AND status = 1")->fetch_assoc()['count'];
$featuredProducts = $conn->query("SELECT COUNT(*) as count FROM products WHERE featured = 1 AND status = 1")->fetch_assoc()['count'];

// Get enquiries by month (last 6 months)
$enquiriesByMonth = [];
for ($i = 5; $i >= 0; $i--) {
    $month = date('Y-m', strtotime("-$i months"));
    $monthName = date('M', strtotime("-$i months"));
    $count = $conn->query("SELECT COUNT(*) as count FROM enquiries WHERE DATE_FORMAT(created_at, '%Y-%m') = '$month'")->fetch_assoc()['count'];
    $enquiriesByMonth[] = ['month' => $monthName, 'count' => (int)$count];
}

// Get products by category
$productsByCategory = $conn->query("SELECT c.name, COUNT(p.id) as count FROM categories c 
    LEFT JOIN products p ON c.id = p.category_id AND p.status = 1 
    GROUP BY c.id, c.name");
$categoryData = [];
while ($row = $productsByCategory->fetch_assoc()) {
    $categoryData[] = $row;
}

// Recent enquiries
$recentEnquiries = $conn->query("SELECT e.*, p.name as product_name FROM enquiries e 
    LEFT JOIN products p ON e.product_id = p.id 
    ORDER BY e.created_at DESC LIMIT 5");

// Recent users
$recentUsers = $conn->query("SELECT * FROM users ORDER BY created_at DESC LIMIT 5");

// Top products (most enquired)
$topProducts = $conn->query("SELECT p.name, p.image, p.image_url, COUNT(e.id) as enquiry_count 
    FROM products p 
    LEFT JOIN enquiries e ON p.id = e.product_id 
    WHERE p.status = 1 
    GROUP BY p.id 
    ORDER BY enquiry_count DESC 
    LIMIT 5");
?>

<!-- Welcome Banner -->
<div class="welcome-banner mb-4">
    <div class="row align-items-center">
        <div class="col-md-8">
            <h2 class="mb-2">Welcome back, Admin! 👋</h2>
            <p class="mb-0 opacity-75">Here's what's happening with your crypto mining store today.</p>
        </div>
        <div class="col-md-4 text-md-end">
            <span class="badge bg-light text-dark px-3 py-2">
                <i class="fas fa-calendar me-2"></i><?php echo date('l, F j, Y'); ?>
            </span>
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="row g-4 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="stat-card gradient-primary">
            <div class="stat-icon">
                <i class="fas fa-box"></i>
            </div>
            <div class="stat-content">
                <h3><?php echo $totalProducts; ?></h3>
                <p>Total Products</p>
                <span class="stat-badge">
                    <i class="fas fa-star me-1"></i><?php echo $featuredProducts; ?> Featured
                </span>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card gradient-success">
            <div class="stat-icon">
                <i class="fas fa-envelope"></i>
            </div>
            <div class="stat-content">
                <h3><?php echo $totalEnquiries; ?></h3>
                <p>Total Enquiries</p>
                <span class="stat-badge">
                    <i class="fas fa-bell me-1"></i><?php echo $newEnquiries; ?> New
                </span>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card gradient-warning">
            <div class="stat-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-content">
                <h3><?php echo $totalUsers; ?></h3>
                <p>Registered Users</p>
                <span class="stat-badge">
                    <i class="fas fa-user-plus me-1"></i>Active
                </span>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card gradient-info">
            <div class="stat-icon">
                <i class="fas fa-cubes"></i>
            </div>
            <div class="stat-content">
                <h3><?php echo $inStockProducts; ?></h3>
                <p>In Stock</p>
                <span class="stat-badge text-danger">
                    <i class="fas fa-exclamation-triangle me-1"></i><?php echo $outOfStockProducts; ?> Out
                </span>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row g-4 mb-4">
    <!-- Enquiries Chart -->
    <div class="col-lg-8">
        <div class="chart-card">
            <div class="chart-header">
                <h5><i class="fas fa-chart-line me-2"></i>Enquiries Overview</h5>
                <span class="badge bg-primary">Last 6 Months</span>
            </div>
            <div class="chart-body">
                <canvas id="enquiriesChart" height="300"></canvas>
            </div>
        </div>
    </div>
    
    <!-- Category Distribution -->
    <div class="col-lg-4">
        <div class="chart-card">
            <div class="chart-header">
                <h5><i class="fas fa-chart-pie me-2"></i>Products by Category</h5>
            </div>
            <div class="chart-body">
                <canvas id="categoryChart" height="300"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Data Tables Row -->
<div class="row g-4 mb-4">
    <!-- Recent Enquiries -->
    <div class="col-lg-6">
        <div class="data-card">
            <div class="data-header">
                <h5><i class="fas fa-envelope-open-text me-2"></i>Recent Enquiries</h5>
                <a href="enquiries.php" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="data-body">
                <?php if ($recentEnquiries->num_rows > 0): ?>
                <div class="enquiry-list">
                    <?php while ($enquiry = $recentEnquiries->fetch_assoc()): ?>
                    <div class="enquiry-item">
                        <div class="enquiry-avatar">
                            <?php echo strtoupper(substr($enquiry['name'], 0, 1)); ?>
                        </div>
                        <div class="enquiry-info">
                            <h6><?php echo htmlspecialchars($enquiry['name']); ?></h6>
                            <p><?php echo htmlspecialchars($enquiry['product_name'] ?? 'General Enquiry'); ?></p>
                        </div>
                        <div class="enquiry-meta">
                            <span class="status-badge status-<?php echo $enquiry['status']; ?>">
                                <?php echo ucfirst($enquiry['status']); ?>
                            </span>
                            <small><?php echo date('M d, H:i', strtotime($enquiry['created_at'])); ?></small>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
                <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <p>No enquiries yet</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Recent Users -->
    <div class="col-lg-6">
        <div class="data-card">
            <div class="data-header">
                <h5><i class="fas fa-user-friends me-2"></i>Recent Users</h5>
                <span class="badge bg-success"><?php echo $totalUsers; ?> Total</span>
            </div>
            <div class="data-body">
                <?php if ($recentUsers && $recentUsers->num_rows > 0): ?>
                <div class="user-list">
                    <?php while ($user = $recentUsers->fetch_assoc()): ?>
                    <div class="user-item">
                        <div class="user-avatar">
                            <?php echo strtoupper(substr($user['name'], 0, 1)); ?>
                        </div>
                        <div class="user-info">
                            <h6><?php echo htmlspecialchars($user['name']); ?></h6>
                            <p><?php echo htmlspecialchars($user['email']); ?></p>
                        </div>
                        <div class="user-meta">
                            <small><?php echo date('M d, Y', strtotime($user['created_at'])); ?></small>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
                <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-users"></i>
                    <p>No users registered yet</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Top Products & Quick Actions -->
<div class="row g-4">
    <!-- Top Products -->
    <div class="col-lg-8">
        <div class="data-card">
            <div class="data-header">
                <h5><i class="fas fa-fire me-2"></i>Top Products</h5>
                <a href="products.php" class="btn btn-sm btn-outline-primary">Manage</a>
            </div>
            <div class="data-body">
                <div class="table-responsive">
                    <table class="table table-modern">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Enquiries</th>
                                <th>Trend</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $rank = 1;
                            while ($product = $topProducts->fetch_assoc()): 
                                $imgSrc = $product['image_url'] ?: '../uploads/products/' . ($product['image'] ?: 'placeholder.svg');
                            ?>
                            <tr>
                                <td>
                                    <div class="product-cell">
                                        <span class="rank-badge">#<?php echo $rank++; ?></span>
                                        <img src="<?php echo $imgSrc; ?>" alt="" onerror="this.src='../uploads/products/placeholder.svg'">
                                        <span><?php echo htmlspecialchars($product['name']); ?></span>
                                    </div>
                                </td>
                                <td><strong><?php echo $product['enquiry_count']; ?></strong> enquiries</td>
                                <td>
                                    <div class="trend-bar">
                                        <div class="trend-fill" style="width: <?php echo min(100, $product['enquiry_count'] * 20); ?>%"></div>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Quick Actions -->
    <div class="col-lg-4">
        <div class="data-card">
            <div class="data-header">
                <h5><i class="fas fa-bolt me-2"></i>Quick Actions</h5>
            </div>
            <div class="data-body">
                <div class="quick-actions">
                    <a href="products.php?action=add" class="action-btn action-primary">
                        <i class="fas fa-plus-circle"></i>
                        <span>Add Product</span>
                    </a>
                    <a href="categories.php?action=add" class="action-btn action-success">
                        <i class="fas fa-folder-plus"></i>
                        <span>Add Category</span>
                    </a>
                    <a href="enquiries.php" class="action-btn action-warning">
                        <i class="fas fa-envelope-open"></i>
                        <span>View Enquiries</span>
                    </a>
                    <a href="settings.php" class="action-btn action-secondary">
                        <i class="fas fa-cog"></i>
                        <span>Settings</span>
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Stock Status -->
        <div class="data-card mt-4">
            <div class="data-header">
                <h5><i class="fas fa-warehouse me-2"></i>Stock Status</h5>
            </div>
            <div class="data-body">
                <div class="stock-status">
                    <div class="stock-item">
                        <div class="stock-info">
                            <span class="stock-dot bg-success"></span>
                            <span>In Stock</span>
                        </div>
                        <strong><?php echo $inStockProducts; ?></strong>
                    </div>
                    <div class="stock-item">
                        <div class="stock-info">
                            <span class="stock-dot bg-danger"></span>
                            <span>Out of Stock</span>
                        </div>
                        <strong><?php echo $outOfStockProducts; ?></strong>
                    </div>
                    <div class="stock-item">
                        <div class="stock-info">
                            <span class="stock-dot bg-warning"></span>
                            <span>Featured</span>
                        </div>
                        <strong><?php echo $featuredProducts; ?></strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Enquiries Chart
const enquiriesCtx = document.getElementById('enquiriesChart').getContext('2d');
new Chart(enquiriesCtx, {
    type: 'line',
    data: {
        labels: <?php echo json_encode(array_column($enquiriesByMonth, 'month')); ?>,
        datasets: [{
            label: 'Enquiries',
            data: <?php echo json_encode(array_column($enquiriesByMonth, 'count')); ?>,
            borderColor: '#3b82f6',
            backgroundColor: 'rgba(59, 130, 246, 0.1)',
            borderWidth: 3,
            fill: true,
            tension: 0.4,
            pointBackgroundColor: '#3b82f6',
            pointBorderColor: '#fff',
            pointBorderWidth: 2,
            pointRadius: 6
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: { color: 'rgba(0,0,0,0.05)' }
            },
            x: {
                grid: { display: false }
            }
        }
    }
});

// Category Chart
const categoryCtx = document.getElementById('categoryChart').getContext('2d');
new Chart(categoryCtx, {
    type: 'doughnut',
    data: {
        labels: <?php echo json_encode(array_column($categoryData, 'name')); ?>,
        datasets: [{
            data: <?php echo json_encode(array_column($categoryData, 'count')); ?>,
            backgroundColor: ['#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6'],
            borderWidth: 0
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom',
                labels: { padding: 15 }
            }
        },
        cutout: '65%'
    }
});
</script>

<?php require_once 'includes/footer.php'; ?>
