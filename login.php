<?php
$pageTitle = 'Login';
$currentPage = 'login';
require_once 'config/database.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        $error = 'Please fill in all fields';
    } else {
        $stmt = $conn->prepare("SELECT id, name, email, password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($user = $result->fetch_assoc()) {
            if (password_verify($password, $user['password'])) {
                session_start();
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];
                header('Location: ' . SITE_URL);
                exit;
            } else {
                $error = 'Invalid email or password';
            }
        } else {
            $error = 'Invalid email or password';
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
                                <div class="wolf-mouth"></div>
                            </div>
                            <div class="wolf-hands">
                                <div class="hand left"></div>
                                <div class="hand right"></div>
                            </div>
                        </div>
                    </div>
                    
                    <h2 class="auth-title">Welcome Back!</h2>
                    <p class="auth-subtitle">Login to your account</p>
                    
                    <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    
                    <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" id="loginForm">
                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control form-control-lg wolf-input" 
                                   placeholder="Enter your email" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Password</label>
                            <div class="password-field">
                                <input type="password" name="password" class="form-control form-control-lg wolf-input password-input" 
                                       placeholder="Enter your password" required>
                                <span class="password-toggle"><i class="fas fa-eye"></i></span>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg w-100 mb-3">
                            <i class="fas fa-sign-in-alt me-2"></i>Login
                        </button>
                    </form>
                    
                    <div class="auth-footer">
                        <p>Don't have an account? <a href="register.php">Register here</a></p>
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
    const hands = document.querySelectorAll('.wolf-hands .hand');
    const inputs = document.querySelectorAll('.wolf-input');
    const passwordInput = document.querySelector('.password-input');
    const passwordToggle = document.querySelector('.password-toggle');
    
    // Eyes follow cursor
    document.addEventListener('mousemove', function(e) {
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
    passwordInput.addEventListener('focus', function() {
        wolf.classList.add('covering-eyes');
    });
    
    passwordInput.addEventListener('blur', function() {
        if (!passwordInput.value) {
            wolf.classList.remove('covering-eyes');
        }
    });
    
    // Password toggle
    passwordToggle.addEventListener('click', function() {
        const type = passwordInput.type === 'password' ? 'text' : 'password';
        passwordInput.type = type;
        this.innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' : '<i class="fas fa-eye-slash"></i>';
        
        if (type === 'text') {
            wolf.classList.remove('covering-eyes');
            wolf.classList.add('peeking');
        } else {
            wolf.classList.add('covering-eyes');
            wolf.classList.remove('peeking');
        }
    });
    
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
