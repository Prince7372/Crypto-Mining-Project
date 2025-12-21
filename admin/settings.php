<?php
$pageTitle = 'Settings';
$currentPage = 'settings';
require_once 'includes/header.php';

$message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($_POST as $key => $value) {
        if ($key !== 'submit') {
            $key = $conn->real_escape_string($key);
            $value = $conn->real_escape_string($value);
            $conn->query("INSERT INTO settings (setting_key, setting_value) VALUES ('$key', '$value') 
                ON DUPLICATE KEY UPDATE setting_value = '$value'");
        }
    }
    $message = 'Settings saved successfully!';
}

// Get current settings
$settings = [];
$result = $conn->query("SELECT * FROM settings");
while ($row = $result->fetch_assoc()) {
    $settings[$row['setting_key']] = $row['setting_value'];
}
?>

<?php if ($message): ?>
<div class="alert alert-success alert-dismissible fade show">
    <?php echo $message; ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<form method="POST">
    <div class="row g-4">
        <!-- General Settings -->
        <div class="col-lg-6">
            <div class="content-card">
                <h5 class="mb-4"><i class="fas fa-cog me-2"></i>General Settings</h5>
                <div class="mb-3">
                    <label class="form-label">Site Name</label>
                    <input type="text" name="site_name" class="form-control" 
                           value="<?php echo htmlspecialchars($settings['site_name'] ?? ''); ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Site Tagline</label>
                    <input type="text" name="site_tagline" class="form-control" 
                           value="<?php echo htmlspecialchars($settings['site_tagline'] ?? ''); ?>">
                </div>
            </div>
        </div>

        <!-- Contact Settings -->
        <div class="col-lg-6">
            <div class="content-card">
                <h5 class="mb-4"><i class="fas fa-address-card me-2"></i>Contact Information</h5>
                <div class="mb-3">
                    <label class="form-label">Contact Email</label>
                    <input type="email" name="contact_email" class="form-control" 
                           value="<?php echo htmlspecialchars($settings['contact_email'] ?? ''); ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Contact Phone</label>
                    <input type="text" name="contact_phone" class="form-control" 
                           value="<?php echo htmlspecialchars($settings['contact_phone'] ?? ''); ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">WhatsApp Number (with country code)</label>
                    <input type="text" name="whatsapp_number" class="form-control" 
                           value="<?php echo htmlspecialchars($settings['whatsapp_number'] ?? ''); ?>" 
                           placeholder="+15551234567">
                </div>
                <div class="mb-3">
                    <label class="form-label">Address</label>
                    <textarea name="contact_address" class="form-control" rows="2"><?php echo htmlspecialchars($settings['contact_address'] ?? ''); ?></textarea>
                </div>
            </div>
        </div>

        <!-- Social Media -->
        <div class="col-lg-6">
            <div class="content-card">
                <h5 class="mb-4"><i class="fas fa-share-alt me-2"></i>Social Media Links</h5>
                <div class="mb-3">
                    <label class="form-label"><i class="fab fa-facebook me-2"></i>Facebook URL</label>
                    <input type="url" name="facebook_url" class="form-control" 
                           value="<?php echo htmlspecialchars($settings['facebook_url'] ?? ''); ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label"><i class="fab fa-twitter me-2"></i>Twitter URL</label>
                    <input type="url" name="twitter_url" class="form-control" 
                           value="<?php echo htmlspecialchars($settings['twitter_url'] ?? ''); ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label"><i class="fab fa-instagram me-2"></i>Instagram URL</label>
                    <input type="url" name="instagram_url" class="form-control" 
                           value="<?php echo htmlspecialchars($settings['instagram_url'] ?? ''); ?>">
                </div>
            </div>
        </div>

        <!-- Admin Password -->
        <div class="col-lg-6">
            <div class="content-card">
                <h5 class="mb-4"><i class="fas fa-lock me-2"></i>Change Admin Password</h5>
                <div class="mb-3">
                    <label class="form-label">New Password</label>
                    <input type="password" id="newPassword" class="form-control" placeholder="Leave blank to keep current">
                </div>
                <div class="mb-3">
                    <label class="form-label">Confirm Password</label>
                    <input type="password" id="confirmPassword" class="form-control">
                </div>
                <button type="button" class="btn btn-warning" onclick="changePassword()">
                    <i class="fas fa-key me-2"></i>Update Password
                </button>
            </div>
        </div>

        <div class="col-12">
            <button type="submit" name="submit" class="btn btn-primary btn-lg">
                <i class="fas fa-save me-2"></i>Save All Settings
            </button>
        </div>
    </div>
</form>

<script>
function changePassword() {
    const newPass = document.getElementById('newPassword').value;
    const confirmPass = document.getElementById('confirmPassword').value;
    
    if (!newPass) {
        alert('Please enter a new password');
        return;
    }
    
    if (newPass !== confirmPass) {
        alert('Passwords do not match');
        return;
    }
    
    if (newPass.length < 6) {
        alert('Password must be at least 6 characters');
        return;
    }
    
    // Send AJAX request
    fetch('update-password.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'password=' + encodeURIComponent(newPass)
    })
    .then(response => response.json())
    .then(data => {
        alert(data.message);
        if (data.success) {
            document.getElementById('newPassword').value = '';
            document.getElementById('confirmPassword').value = '';
        }
    });
}
</script>

<?php require_once 'includes/footer.php'; ?>
