    <!-- Footer -->
    <footer class="bg-dark text-white pt-5 pb-3">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <h5><i class="fas fa-microchip me-2"></i><?php echo $settings['site_name'] ?? 'Dinheiro Mining Corporation'; ?></h5>
                    <p class="footer-text small"><?php echo $settings['site_tagline'] ?? 'Leading Crypto Mining & Digital Asset Solutions'; ?></p>
                    <p class="footer-text small">Your trusted partner for cryptocurrency mining equipment and digital asset services. We provide high-quality solutions with excellent customer support.</p>
                </div>
                <div class="col-lg-2 col-md-4 mb-4">
                    <h6>Quick Links</h6>
                    <ul class="list-unstyled footer-links">
                        <li><a href="<?php echo SITE_URL; ?>">Home</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/about.php">About Us</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/services.php">Services</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/products.php">Products</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/contact.php">Contact</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-4 mb-4">
                    <h6>Our Services</h6>
                    <ul class="list-unstyled footer-text small">
                        <li>Mining Farm Setup</li>
                        <li>Crypto Exchange</li>
                        <li>Investment Consulting</li>
                        <li>Blockchain Projects</li>
                        <li>Hosting Services</li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-4 mb-4">
                    <h6>Contact Info</h6>
                    <ul class="list-unstyled footer-text small">
                        <li class="mb-2"><i class="fas fa-phone me-2"></i><?php echo $settings['contact_phone'] ?? '+91 93284 67501'; ?></li>
                        <li class="mb-2"><i class="fas fa-envelope me-2"></i><?php echo $settings['contact_email'] ?? 'info.nilayshukla@gmail.com'; ?></li>
                        <li class="mb-2"><i class="fas fa-map-marker-alt me-2"></i><?php echo $settings['contact_address'] ?? 'India'; ?></li>
                    </ul>
                    <div class="social-links mt-3">
                        <a href="<?php echo $settings['facebook_url'] ?? '#'; ?>"><i class="fab fa-facebook-f"></i></a>
                        <a href="<?php echo $settings['twitter_url'] ?? '#'; ?>"><i class="fab fa-twitter"></i></a>
                        <a href="<?php echo $settings['instagram_url'] ?? '#'; ?>"><i class="fab fa-instagram"></i></a>
                        <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $settings['whatsapp_number'] ?? '919328467501'); ?>?text=<?php echo urlencode("Hi! I'm interested in your crypto mining services. Please provide more information."); ?>" target="_blank"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
            </div>
            <hr class="my-4">
            <div class="row">
                <div class="col-md-6">
                    <p class="small footer-text mb-0">&copy; <?php echo date('Y'); ?> <?php echo $settings['site_name'] ?? 'Dinheiro Mining Corporation'; ?>. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="small footer-text mb-0">Empowering the Digital Economy</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- WhatsApp Float Button -->
    <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $settings['whatsapp_number'] ?? '919328467501'); ?>?text=<?php echo urlencode("Hi! I'm interested in your crypto mining services. Please provide more information about your products and pricing."); ?>" class="whatsapp-float" target="_blank">
        <i class="fab fa-whatsapp"></i>
    </a>

    <!-- Inquiry Modal -->
    <div class="modal fade" id="inquiryModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="fas fa-phone me-2"></i>Get Best Price</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div id="inquirySuccess" class="alert alert-success d-none">
                        <i class="fas fa-check-circle me-2"></i>Thank you! We'll call you soon.
                    </div>
                    <form id="inquiryForm">
                        <input type="hidden" name="product_id" id="inquiryProductId">
                        <input type="hidden" name="product_name" id="inquiryProductName">
                        <div class="mb-3">
                            <label class="form-label">Your Name *</label>
                            <input type="text" name="name" id="inquiryName" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Phone Number *</label>
                            <input type="tel" name="phone" id="inquiryPhone" class="form-control" placeholder="+91 XXXXX XXXXX" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email (Optional)</label>
                            <input type="email" name="email" id="inquiryEmail" class="form-control">
                        </div>
                        <button type="submit" class="btn btn-primary w-100 btn-lg">
                            <i class="fas fa-paper-plane me-2"></i>Submit Inquiry
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo SITE_URL; ?>/assets/js/main.js"></script>
    <script>
    // Inquiry Modal Handler
    function openInquiry(productId, productName) {
        document.getElementById('inquiryProductId').value = productId || '';
        document.getElementById('inquiryProductName').value = productName || '';
        document.getElementById('inquirySuccess').classList.add('d-none');
        document.getElementById('inquiryForm').reset();
        new bootstrap.Modal(document.getElementById('inquiryModal')).show();
    }

    // Form Submit
    document.getElementById('inquiryForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        
        fetch('<?php echo SITE_URL; ?>/submit-inquiry.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('inquirySuccess').classList.remove('d-none');
                document.getElementById('inquiryForm').reset();
                setTimeout(() => {
                    bootstrap.Modal.getInstance(document.getElementById('inquiryModal')).hide();
                }, 2000);
            } else {
                alert(data.message || 'Error submitting inquiry');
            }
        })
        .catch(error => {
            alert('Error submitting inquiry. Please try again.');
        });
    });
    </script>
</body>
</html>
