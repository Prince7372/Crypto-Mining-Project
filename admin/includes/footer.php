    </div><!-- End Main Content -->
    
    <!-- Footer -->
    <footer class="text-center py-3 text-muted" style="margin-left: var(--sidebar-width, 260px); font-size: 0.85rem;">
        <p class="mb-0">&copy; <?php echo date('Y'); ?> CryptoMine Pro Admin. All rights reserved.</p>
    </footer>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Confirm delete
        function confirmDelete(message) {
            return confirm(message || 'Are you sure you want to delete this item?');
        }
        
        // Image preview from file
        function previewImage(input, previewId) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById(previewId).src = e.target.result;
                    document.getElementById(previewId).style.display = 'block';
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
        
        // Image preview from URL
        function previewImageUrl(url) {
            const preview = document.getElementById('imagePreview');
            if (preview && url) {
                preview.src = url;
                preview.style.display = 'block';
            }
        }
        
        // Mobile sidebar toggle
        document.addEventListener('DOMContentLoaded', function() {
            // Add animation to stat cards
            const statCards = document.querySelectorAll('.stat-card');
            statCards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                setTimeout(() => {
                    card.style.transition = 'all 0.5s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100);
            });
            
            // Add animation to data cards
            const dataCards = document.querySelectorAll('.data-card, .chart-card');
            dataCards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                setTimeout(() => {
                    card.style.transition = 'all 0.5s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, 400 + index * 100);
            });
        });
    </script>
</body>
</html>
