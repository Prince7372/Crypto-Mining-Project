<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: index.php');
    exit;
}

// Only include database if not already included
if (!isset($conn)) {
    require_once __DIR__ . '/../../config/database.php';
}

// Get counts
$productCount = $conn->query("SELECT COUNT(*) as c FROM products")->fetch_assoc()['c'] ?? 0;
$categoryCount = $conn->query("SELECT COUNT(*) as c FROM categories")->fetch_assoc()['c'] ?? 0;
$enquiryCount = $conn->query("SELECT COUNT(*) as c FROM enquiries WHERE status = 'new'")->fetch_assoc()['c'] ?? 0;
$userCount = $conn->query("SELECT COUNT(*) as c FROM users")->fetch_assoc()['c'] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? 'Dashboard'; ?> - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --sidebar-width: 260px;
            --primary: #3b82f6;
            --primary-dark: #2563eb;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --info: #06b6d4;
            --dark: #1e293b;
            --darker: #0f172a;
        }
        
        * { font-family: 'Inter', sans-serif; }
        body { background: #f1f5f9; min-height: 100vh; }
        
        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: linear-gradient(180deg, var(--darker) 0%, var(--dark) 100%);
            padding: 0;
            z-index: 1000;
            overflow-y: auto;
        }
        
        .sidebar-header {
            padding: 25px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            background: rgba(0,0,0,0.2);
        }
        
        .sidebar-header h5 {
            color: #fff;
            font-weight: 700;
            margin: 0;
            display: flex;
            align-items: center;
        }
        
        .sidebar-header h5 i {
            color: var(--primary);
            margin-right: 10px;
        }
        
        .sidebar-header small {
            color: rgba(255,255,255,0.5);
            font-size: 0.75rem;
        }
        
        .sidebar-nav { padding: 15px 0; }
        
        .nav-section {
            padding: 10px 20px 5px;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: rgba(255,255,255,0.4);
            font-weight: 600;
        }
        
        .sidebar .nav-link {
            color: rgba(255,255,255,0.7);
            padding: 12px 20px;
            display: flex;
            align-items: center;
            text-decoration: none;
            transition: all 0.3s;
            border-left: 3px solid transparent;
            margin: 2px 0;
        }
        
        .sidebar .nav-link:hover {
            color: #fff;
            background: rgba(255,255,255,0.05);
            border-left-color: rgba(59, 130, 246, 0.5);
        }
        
        .sidebar .nav-link.active {
            color: #fff;
            background: rgba(59, 130, 246, 0.2);
            border-left-color: var(--primary);
        }
        
        .sidebar .nav-link i {
            width: 20px;
            margin-right: 12px;
            font-size: 1rem;
        }
        
        .sidebar .nav-link .badge {
            margin-left: auto;
            font-size: 0.7rem;
        }
        
        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 25px;
            min-height: 100vh;
        }
        
        /* Top Bar */
        .top-bar {
            background: #fff;
            padding: 18px 25px;
            margin: -25px -25px 25px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        .top-bar h4 {
            font-weight: 600;
            color: var(--dark);
        }
        
        .top-bar-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .admin-profile {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .admin-avatar {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 600;
        }
        
        /* Welcome Banner */
        .welcome-banner {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            border-radius: 16px;
            padding: 30px;
            color: #fff;
        }
        
        .welcome-banner h2 { font-weight: 700; }
        
        /* Stat Cards */
        .stat-card {
            background: #fff;
            border-radius: 16px;
            padding: 25px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(0,0,0,0.1);
        }
        
        .stat-card.gradient-primary { background: linear-gradient(135deg, #3b82f6, #2563eb); color: #fff; }
        .stat-card.gradient-success { background: linear-gradient(135deg, #10b981, #059669); color: #fff; }
        .stat-card.gradient-warning { background: linear-gradient(135deg, #f59e0b, #d97706); color: #fff; }
        .stat-card.gradient-info { background: linear-gradient(135deg, #06b6d4, #0891b2); color: #fff; }
        
        .stat-card .stat-icon {
            position: absolute;
            top: 20px;
            right: 20px;
            width: 50px;
            height: 50px;
            background: rgba(255,255,255,0.2);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
        }
        
        .stat-card .stat-content h3 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 5px;
        }
        
        .stat-card .stat-content p {
            margin: 0;
            opacity: 0.9;
            font-size: 0.9rem;
        }
        
        .stat-card .stat-badge {
            display: inline-block;
            margin-top: 10px;
            padding: 4px 10px;
            background: rgba(255,255,255,0.2);
            border-radius: 20px;
            font-size: 0.75rem;
        }
        
        /* Chart Cards */
        .chart-card {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            overflow: hidden;
        }
        
        .chart-header {
            padding: 20px 25px;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .chart-header h5 {
            margin: 0;
            font-weight: 600;
            color: var(--dark);
        }
        
        .chart-body { padding: 20px; }
        
        /* Data Cards */
        .data-card {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            overflow: hidden;
        }
        
        .data-header {
            padding: 20px 25px;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .data-header h5 {
            margin: 0;
            font-weight: 600;
            color: var(--dark);
        }
        
        .data-body { padding: 20px; }
        
        /* Enquiry List */
        .enquiry-list, .user-list { display: flex; flex-direction: column; gap: 15px; }
        
        .enquiry-item, .user-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 12px;
            background: #f8fafc;
            border-radius: 10px;
            transition: background 0.3s;
        }
        
        .enquiry-item:hover, .user-item:hover { background: #f1f5f9; }
        
        .enquiry-avatar, .user-avatar {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 600;
            font-size: 1.1rem;
        }
        
        .enquiry-info, .user-info { flex: 1; }
        .enquiry-info h6, .user-info h6 { margin: 0 0 3px; font-weight: 600; color: var(--dark); }
        .enquiry-info p, .user-info p { margin: 0; font-size: 0.8rem; color: #64748b; }
        
        .enquiry-meta, .user-meta { text-align: right; }
        .enquiry-meta small, .user-meta small { color: #94a3b8; font-size: 0.75rem; }
        
        .status-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
        }
        
        .status-new { background: #fef3c7; color: #d97706; }
        .status-read { background: #dbeafe; color: #2563eb; }
        .status-replied { background: #d1fae5; color: #059669; }
        
        /* Quick Actions */
        .quick-actions { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        
        .action-btn {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 20px 15px;
            border-radius: 12px;
            text-decoration: none;
            transition: all 0.3s;
            color: #fff;
        }
        
        .action-btn:hover { transform: translateY(-3px); color: #fff; }
        .action-btn i { font-size: 1.5rem; margin-bottom: 8px; }
        .action-btn span { font-size: 0.8rem; font-weight: 500; }
        
        .action-primary { background: linear-gradient(135deg, #3b82f6, #2563eb); }
        .action-success { background: linear-gradient(135deg, #10b981, #059669); }
        .action-warning { background: linear-gradient(135deg, #f59e0b, #d97706); }
        .action-secondary { background: linear-gradient(135deg, #64748b, #475569); }
        
        /* Stock Status */
        .stock-status { display: flex; flex-direction: column; gap: 12px; }
        
        .stock-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 15px;
            background: #f8fafc;
            border-radius: 8px;
        }
        
        .stock-info { display: flex; align-items: center; gap: 10px; }
        .stock-dot { width: 10px; height: 10px; border-radius: 50%; }
        
        /* Table Modern */
        .table-modern { margin: 0; }
        .table-modern thead th {
            background: #f8fafc;
            border: none;
            padding: 12px 15px;
            font-weight: 600;
            color: #64748b;
            font-size: 0.8rem;
            text-transform: uppercase;
        }
        
        .table-modern tbody td {
            padding: 15px;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }
        
        .product-cell {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .product-cell img {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            object-fit: cover;
        }
        
        .rank-badge {
            background: var(--primary);
            color: #fff;
            padding: 3px 8px;
            border-radius: 5px;
            font-size: 0.7rem;
            font-weight: 600;
        }
        
        .trend-bar {
            width: 100px;
            height: 8px;
            background: #e2e8f0;
            border-radius: 4px;
            overflow: hidden;
        }
        
        .trend-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--primary), var(--success));
            border-radius: 4px;
        }
        
        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #94a3b8;
        }
        
        .empty-state i { font-size: 3rem; margin-bottom: 15px; opacity: 0.5; }
        
        /* Content Card (for other pages) */
        .content-card {
            background: #fff;
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        }
        
        /* Responsive */
        @media (max-width: 991px) {
            .sidebar { transform: translateX(-100%); transition: transform 0.3s; }
            .sidebar.show { transform: translateX(0); }
            .main-content { margin-left: 0; }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <h5><i class="fas fa-microchip"></i>CryptoMine</h5>
            <small>Admin Dashboard</small>
        </div>
        <nav class="sidebar-nav">
            <div class="nav-section">Main</div>
            <a href="dashboard.php" class="nav-link <?php echo ($currentPage ?? '') == 'dashboard' ? 'active' : ''; ?>">
                <i class="fas fa-th-large"></i> Dashboard
            </a>
            
            <div class="nav-section">Management</div>
            <a href="products.php" class="nav-link <?php echo ($currentPage ?? '') == 'products' ? 'active' : ''; ?>">
                <i class="fas fa-box"></i> Products
                <span class="badge bg-primary"><?php echo $productCount; ?></span>
            </a>
            <a href="categories.php" class="nav-link <?php echo ($currentPage ?? '') == 'categories' ? 'active' : ''; ?>">
                <i class="fas fa-folder"></i> Categories
            </a>
            <a href="enquiries.php" class="nav-link <?php echo ($currentPage ?? '') == 'enquiries' ? 'active' : ''; ?>">
                <i class="fas fa-envelope"></i> Enquiries
                <?php if ($enquiryCount > 0): ?><span class="badge bg-danger"><?php echo $enquiryCount; ?></span><?php endif; ?>
            </a>
            
            <div class="nav-section">Settings</div>
            <a href="settings.php" class="nav-link <?php echo ($currentPage ?? '') == 'settings' ? 'active' : ''; ?>">
                <i class="fas fa-cog"></i> Site Settings
            </a>
            <a href="update-password.php" class="nav-link <?php echo ($currentPage ?? '') == 'password' ? 'active' : ''; ?>">
                <i class="fas fa-key"></i> Change Password
            </a>
            
            <div class="nav-section">Quick Links</div>
            <a href="../" class="nav-link" target="_blank">
                <i class="fas fa-external-link-alt"></i> View Website
            </a>
            <a href="logout.php" class="nav-link text-danger">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </nav>
    </div>

    <div class="main-content">
        <div class="top-bar">
            <div>
                <h4 class="mb-0"><?php echo $pageTitle ?? 'Dashboard'; ?></h4>
            </div>
            <div class="top-bar-right">
                <a href="enquiries.php" class="btn btn-light position-relative">
                    <i class="fas fa-bell"></i>
                    <?php if ($enquiryCount > 0): ?>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                        <?php echo $enquiryCount; ?>
                    </span>
                    <?php endif; ?>
                </a>
                <div class="admin-profile">
                    <div class="admin-avatar">
                        <?php echo strtoupper(substr($_SESSION['admin_username'] ?? 'A', 0, 1)); ?>
                    </div>
                    <div>
                        <strong><?php echo $_SESSION['admin_username'] ?? 'Admin'; ?></strong>
                        <small class="d-block text-muted">Administrator</small>
                    </div>
                </div>
            </div>
        </div>
