<?php
$pageTitle = 'Register';
$currentPage = 'register';
require_once 'config/database.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    if (empty($name) || empty($email) || empty($password)) {
        $error = 'Please fill in all required fields';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters';
    } else {
        // Check if email exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            $error = 'Email already registered';
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (name, email, phone, password) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $name, $email, $phone, $hashed_password);
            
            if ($stmt->execute()) {
                $success = 'Registration successful! You can now login.';
            } else {
                $error = 'Registration failed. Please try again.';
            }
        }
    }
}

require_once 'includes/header.php';
?>

<div class="auth-page">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="auth-card">
                    <!-- Wolf Character -->
                    <div class="wolf-container">
                        <div class="wolf">
                            <div class="wolf-ears">
                                <div class="ear left"></div>
                                <div class="ear right"></div>
                            </div>
                            <div class="wolf-face">
                                <div class="wolf-eyes">
                                    <div class="eye left">
                                        <div class="pupil"></div>
                                    </div>
                                    <div class="eye right">
                                        <div class="pupil"></div>
                                    </div>
                                </div>
                                <div class="wolf-nose"></div>
                                <div class="wolf-mouth happy"></div>
                            </div>
                            <div class="wolf-hands">
                                <div class="hand left"></div>
                                <div class="hand right"></div>
                            </div>
                        </div>
                    </div>
                    
                    <h2 class="auth-title">Create Account</h2>
                    <p class="auth-subtitle">Join our mining community</p>
                    
                    <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    
                    <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" id="registerForm">
                        <div class="mb-3">
                            <label class="form-label">Full Name *</label>
                            <input type="text" name="name" class="form-control form-control-lg wolf-input" 
                                   placeholder="Enter your name" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email Address *</label>
                            <input type="email" name="email" class="form-control form-control-lg wolf-input" 
                                   placeholder="Enter your email" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Phone Number</label>
                            <input type="tel" name="phone" class="form-control form-control-lg wolf-input" 
                                   placeholder="Enter your phone">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password *</label>
                            <div class="password-field">
                                <input type="password" name="password" class="form-control form-control-lg wolf-input password-input" 
                                       placeholder="Create password" required>
                                <span class="password-toggle"><i class="fas fa-eye"></i></span>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Confirm Password *</label>
                            <input type="password" name="confirm_password" class="form-control form-control-lg wolf-input password-input" 
                                   placeholder="Confirm password" required>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg w-100 mb-3">
                            <i class="fas fa-user-plus me-2"></i>Register
                        </button>
                    </form>
                    
                    <div class="auth-footer">
                        <p>Already have an account? <a href="login.php">Login here</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const wolf = document.querySelector('.wolf');
    const pupils = document.querySelectorAll('.pupil');
    const inputs = document.querySelectorAll('.wolf-input');
    const passwordInputs = document.querySelectorAll('.password-input');
    const passwordToggle = document.querySelector('.password-toggle');
    
    // Eyes follow cursor
    document.addEventListener('mousemove', function(e) {
        if (wolf.classList.contains('covering-eyes')) return;
        
        pupils.forEach(pupil => {
            const eye = pupil.parentElement;
            const eyeRect = eye.getBoundingClientRect();
            const eyeCenterX = eyeRect.left + eyeRect.width / 2;
            const eyeCenterY = eyeRect.top + eyeRect.height / 2;
            
            const angle = Math.atan2(e.clientY - eyeCenterY, e.clientX - eyeCenterX);
            const distance = Math.min(8, Math.hypot(e.clientX - eyeCenterX, e.clientY - eyeCenterY) / 20);
            
            const x = Math.cos(angle) * distance;
            const y = Math.sin(angle) * distance;
            
            pupil.style.transform = `translate(${x}px, ${y}px)`;
        });
    });
    
    // Cover eyes on password input
    passwordInputs.forEach(input => {
        input.addEventListener('focus', function() {
            wolf.classList.add('covering-eyes');
        });
        
        input.addEventListener('blur', function() {
            const anyPasswordFocused = Array.from(passwordInputs).some(i => i === document.activeElement);
            if (!anyPasswordFocused) {
                wolf.classList.remove('covering-eyes');
            }
        });
    });
    
    // Password toggle
    if (passwordToggle) {
        passwordToggle.addEventListener('click', function() {
            const firstPassword = passwordInputs[0];
            const type = firstPassword.type === 'password' ? 'text' : 'password';
            passwordInputs.forEach(input => input.type = type);
            this.innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' : '<i class="fas fa-eye-slash"></i>';
            
            if (type === 'text') {
                wolf.classList.remove('covering-eyes');
                wolf.classList.add('peeking');
            } else {
                wolf.classList.add('covering-eyes');
                wolf.classList.remove('peeking');
            }
        });
    }
    
    // Input focus effects
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            wolf.classList.add('focused');
        });
        input.addEventListener('blur', function() {
            wolf.classList.remove('focused');
        });
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>
