<?php
$pageTitle = 'Contact Us';
$currentPage = 'contact';
require_once 'includes/header.php';

$success = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $conn->real_escape_string($_POST['name'] ?? '');
    $email = $conn->real_escape_string($_POST['email'] ?? '');
    $phone = $conn->real_escape_string($_POST['phone'] ?? '');
    $message = $conn->real_escape_string($_POST['message'] ?? '');
    
    if ($name && $phone) {
        $stmt = $conn->prepare("INSERT INTO enquiries (name, email, phone, message) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $email, $phone, $message);
        if ($stmt->execute()) {
            $success = true;
        } else {
            $error = 'Failed to submit. Please try again.';
        }
    } else {
        $error = 'Please fill name and phone number.';
    }
}
?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1>Contact Us</h1>
        <p class="mb-0">Get in Touch with Dinheiro Mining Corporation</p>
    </div>
</section>

<!-- Contact Section -->
<section class="py-5">
    <div class="container">
        <div class="row g-5">
            <!-- Contact Info -->
            <div class="col-lg-5">
                <h3 class="mb-4">Get in Touch</h3>
                <p class="text-muted mb-4">Have questions about our products or services? We're here to help. Reach out to us through any of the following channels.</p>
                
                <div class="mb-4">
                    <div class="d-flex mb-3">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px; flex-shrink: 0;">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div>
                            <h6 class="mb-1">Location</h6>
                            <p class="text-muted mb-0"><?php echo $settings['contact_address'] ?? 'India'; ?></p>
                        </div>
                    </div>
                    
                    <div class="d-flex mb-3">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px; flex-shrink: 0;">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div>
                            <h6 class="mb-1">Phone</h6>
                            <p class="text-muted mb-0">
                                <a href="tel:<?php echo $settings['contact_phone'] ?? '+919328467501'; ?>" class="text-decoration-none">
                                    <?php echo $settings['contact_phone'] ?? '+91 93284 67501'; ?>
                                </a>
                            </p>
                        </div>
                    </div>
                    
                    <div class="d-flex mb-3">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px; flex-shrink: 0;">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div>
                            <h6 class="mb-1">Email</h6>
                            <p class="text-muted mb-0">
                                <a href="mailto:<?php echo $settings['contact_email'] ?? 'info.nilayshukla@gmail.com'; ?>" class="text-decoration-none">
                                    <?php echo $settings['contact_email'] ?? 'info.nilayshukla@gmail.com'; ?>
                                </a>
                            </p>
                        </div>
                    </div>
                    
                    <div class="d-flex">
                        <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px; flex-shrink: 0;">
                            <i class="fab fa-whatsapp"></i>
                        </div>
                        <div>
                            <h6 class="mb-1">WhatsApp</h6>
                            <p class="text-muted mb-0">
                                <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $settings['whatsapp_number'] ?? '919328467501'); ?>?text=<?php echo urlencode("Hi! I'm contacting from your website."); ?>" class="text-decoration-none" target="_blank">
                                    <?php echo $settings['contact_phone'] ?? '+91 93284 67501'; ?>
                                </a>
                            </p>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2 mb-4">
                    <a href="tel:<?php echo $settings['contact_phone'] ?? '+919328467501'; ?>" class="btn btn-primary">
                        <i class="fas fa-phone me-2"></i>Call Now
                    </a>
                    <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $settings['whatsapp_number'] ?? '919328467501'); ?>?text=<?php echo urlencode("Hi! I want to inquire about your crypto mining services. Please contact me."); ?>" class="btn btn-success" target="_blank">
                        <i class="fab fa-whatsapp me-2"></i>WhatsApp
                    </a>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="col-lg-7">
                <div class="contact-form">
                    <h4 class="mb-4">Send us a Message</h4>
                    
                    <?php if ($success): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle me-2"></i>Thank you! We'll contact you soon.
                    </div>
                    <?php endif; ?>
                    
                    <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Your Name *</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Phone Number *</label>
                                <input type="tel" name="phone" class="form-control" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Email Address</label>
                                <input type="email" name="email" class="form-control">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Message</label>
                                <textarea name="message" class="form-control" rows="4" placeholder="How can we help you?"></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-paper-plane me-2"></i>Send Message
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
