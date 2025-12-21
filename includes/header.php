<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/database.php';

// Check if user is logged in (except for login and register pages)
$currentScript = basename($_SERVER['PHP_SELF']);
$publicPages = ['login.php', 'register.php'];

if (!isset($_SESSION['user_id']) && !in_array($currentScript, $publicPages)) {
    header('Location: ' . SITE_URL . '/login.php');
    exit;
}

// Get settings
$settings = [];
$result = $conn->query("SELECT setting_key, setting_value FROM settings");
while ($row = $result->fetch_assoc()) {
    $settings[$row['setting_key']] = $row['setting_value'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $settings['site_name'] ?? 'Dinheiro Mining Corporation'; ?> - <?php echo $pageTitle ?? 'Home'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <link href="<?php echo SITE_URL; ?>/assets/css/style.css?v=<?php echo time(); ?>" rel="stylesheet">
</head>
<body>
    <!-- Top Bar -->
    <div class="top-bar bg-dark text-white py-2">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <small>
                        <i class="fas fa-phone me-2"></i><?php echo $settings['contact_phone'] ?? ''; ?>
                        <span class="ms-3"><i class="fas fa-envelope me-2"></i><?php echo $settings['contact_email'] ?? ''; ?></span>
                    </small>
                </div>
                <div class="col-md-6 text-end">
                    <a href="<?php echo $settings['facebook_url'] ?? '#'; ?>" class="text-white me-3"><i class="fab fa-facebook-f"></i></a>
                    <a href="<?php echo $settings['twitter_url'] ?? '#'; ?>" class="text-white me-3"><i class="fab fa-twitter"></i></a>
                    <a href="<?php echo $settings['instagram_url'] ?? '#'; ?>" class="text-white"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="<?php echo SITE_URL; ?>">
                <i class="fas fa-microchip me-2"></i><?php echo $settings['site_name'] ?? 'Dinheiro Mining'; ?>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($currentPage ?? '') == 'home' ? 'active' : ''; ?>" href="<?php echo SITE_URL; ?>">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($currentPage ?? '') == 'about' ? 'active' : ''; ?>" href="<?php echo SITE_URL; ?>/about.php">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($currentPage ?? '') == 'services' ? 'active' : ''; ?>" href="<?php echo SITE_URL; ?>/services.php">Services</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($currentPage ?? '') == 'products' ? 'active' : ''; ?>" href="<?php echo SITE_URL; ?>/products.php">Products</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($currentPage ?? '') == 'contact' ? 'active' : ''; ?>" href="<?php echo SITE_URL; ?>/contact.php">Contact Us</a>
                    </li>
                </ul>
                <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $settings['whatsapp_number'] ?? '919328467501'); ?>?text=<?php echo urlencode("Hi! I'm interested in your crypto mining products and services. Please share more details."); ?>" class="btn btn-success ms-3" target="_blank">
                    <i class="fab fa-whatsapp me-1"></i> WhatsApp
                </a>
                
                <?php if (isset($_SESSION['user_id'])): ?>
                <!-- User Dropdown -->
                <div class="dropdown ms-3">
                    <button class="btn btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user-circle me-1"></i> <?php echo htmlspecialchars($_SESSION['user_name'] ?? 'User'); ?>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/profile.php"><i class="fas fa-user me-2"></i>My Profile</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="<?php echo SITE_URL; ?>/logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                    </ul>
                </div>
                <?php else: ?>
                <a href="<?php echo SITE_URL; ?>/login.php" class="btn btn-outline-primary ms-3">
                    <i class="fas fa-sign-in-alt me-1"></i> Login
                </a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
