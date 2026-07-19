<?php
session_start();
include('includes/config.php');
include('includes/header.php');
include('includes/navbar.php');

// Agar user already logged in hai toh redirect karo
if(isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] == true) {
    header('Location: index.php');
    exit();
}

$error = '';
$success = '';

// Login Logic
if(isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = mysqli_real_escape_string($conn, trim($_POST['password']));
    $remember = isset($_POST['remember']) ? true : false;
    
    // Validation
    if(empty($email) || empty($password)) {
        $error = 'Please fill all fields';
    } else {
        // Database query - Check user (CASE INSENSITIVE EMAIL)
        $query = "SELECT * FROM users WHERE LOWER(email) = LOWER('$email')";
        $result = mysqli_query($conn, $query);
        
        if(mysqli_num_rows($result) > 0) {
            $user = mysqli_fetch_assoc($result);
            
            // Direct password comparison (Trim karo dono ko)
            if(trim($password) == trim($user['password'])) {
                // Set session variables
                $_SESSION['user_logged_in'] = true;
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_phone'] = $user['phone'];
                $_SESSION['user_role'] = $user['role'];
                
                // Remember me
                if($remember) {
                    setcookie('user_email', $email, time() + (86400 * 30), "/");
                    setcookie('user_password', $password, time() + (86400 * 30), "/");
                }
                
                // 🔥 SABKO HOME PAGE PE BHEJO (User Ho Ya Admin)
                header('Location: index.php');
                exit();
            } else {
                $error = 'Invalid password. Please try again.';
            }
        } else {
            $error = 'Email not found. Please <a href="register.php" style="color: #35b0a7; font-weight: 600;">Register</a>';
        }
    }
}

// Remember me - auto fill
$remember_email = isset($_COOKIE['user_email']) ? $_COOKIE['user_email'] : '';
$remember_password = isset($_COOKIE['user_password']) ? $_COOKIE['user_password'] : '';
?>

<!-- ===== LOGIN PAGE ===== -->
<section class="login-section d-flex align-items-center" style="min-height: 80vh; background: linear-gradient(145deg, #f4f9fc 0%, #e3f0f5 100%); padding: 4rem 0;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-7">
                <!-- Login Card -->
                <div class="card border-0 shadow-lg rounded-4" style="overflow: hidden;">
                    <!-- Header -->
                    <div class="card-header border-0 p-4" style="background: linear-gradient(135deg, #0b2a3b 0%, #1a4b5e 100%);">
                        <div class="text-center">
                            <i class="fas fa-heartbeat" style="font-size: 3rem; color: #35b0a7;"></i>
                            <h3 class="fw-bold text-white mt-2">Welcome Back!</h3>
                            <p class="text-white-50 mb-0">Sign in to continue to MediCare</p>
                        </div>
                    </div>
                    
                    <!-- Body -->
                    <div class="card-body p-4 p-lg-5">
                        
                        <!-- Error Message -->
                        <?php if($error): ?>
                            <div class="alert alert-danger alert-dismissible fade show rounded-pill" role="alert">
                                <i class="fas fa-exclamation-circle me-2"></i> <?php echo $error; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Success Message -->
                        <?php if($success): ?>
                            <div class="alert alert-success alert-dismissible fade show rounded-pill" role="alert">
                                <i class="fas fa-check-circle me-2"></i> <?php echo $success; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>

                        <!-- Login Form -->
                        <form method="POST" action="">
                            <!-- Email -->
                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold" style="color: #0b2a3b;">
                                    <i class="fas fa-envelope me-2" style="color: #35b0a7;"></i>Email Address
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text border-0 bg-light" style="border-radius: 30px 0 0 30px;">
                                        <i class="fas fa-envelope" style="color: #35b0a7;"></i>
                                    </span>
                                    <input type="email" class="form-control border-0 bg-light" 
                                           id="email" name="email" 
                                           placeholder="Enter your email" 
                                           value="<?php echo !empty($remember_email) ? htmlspecialchars($remember_email) : (isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''); ?>"
                                           style="border-radius: 0 30px 30px 0; padding: 0.8rem 1.2rem;" required>
                                </div>
                            </div>

                            <!-- Password -->
                            <div class="mb-3">
                                <label for="password" class="form-label fw-semibold" style="color: #0b2a3b;">
                                    <i class="fas fa-lock me-2" style="color: #35b0a7;"></i>Password
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text border-0 bg-light" style="border-radius: 30px 0 0 30px;">
                                        <i class="fas fa-lock" style="color: #35b0a7;"></i>
                                    </span>
                                    <input type="password" class="form-control border-0 bg-light" 
                                           id="password" name="password" 
                                           placeholder="Enter your password"
                                           value="<?php echo !empty($remember_password) ? htmlspecialchars($remember_password) : ''; ?>"
                                           style="border-radius: 0 30px 30px 0; padding: 0.8rem 1.2rem;" required>
                                    <button type="button" class="btn btn-light border-0" 
                                            style="border-radius: 0 30px 30px 0; background: #f8f9fa;" 
                                            onclick="togglePassword()">
                                        <i class="fas fa-eye" id="toggleIcon" style="color: #35b0a7;"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Remember Me & Forgot Password -->
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="remember" name="remember"
                                           <?php echo !empty($remember_email) ? 'checked' : ''; ?>
                                           style="border-color: #35b0a7; background-color: #35b0a7;">
                                    <label class="form-check-label" for="remember" style="color: #1d4b5e;">
                                        Remember me
                                    </label>
                                </div>
                                <a href="forgot-password.php" style="color: #35b0a7; text-decoration: none; font-weight: 500; font-size: 0.9rem;">
                                    Forgot Password?
                                </a>
                            </div>

                            <!-- Login Button -->
                            <button type="submit" name="login" class="btn w-100 rounded-pill py-3 fw-bold" 
                                    style="background: linear-gradient(135deg, #35b0a7 0%, #2a9d94 100%); 
                                           color: #0b2a3b; font-size: 1.1rem; 
                                           box-shadow: 0 8px 24px rgba(53, 176, 167, 0.35);
                                           transition: all 0.3s ease;">
                                <i class="fas fa-sign-in-alt me-2"></i> Login
                            </button>
                        </form>

                        <!-- Divider -->
                        <div class="d-flex align-items-center my-4">
                            <hr class="flex-grow-1" style="border-color: #d4edf0;">
                            <span class="mx-3 text-muted" style="font-weight: 500;">OR</span>
                            <hr class="flex-grow-1" style="border-color: #d4edf0;">
                        </div>

                        <!-- Social Login -->
                        <div class="d-flex gap-3">
                            <button class="btn btn-outline-secondary rounded-pill flex-grow-1 py-2" 
                                    style="border-color: #0b2a3b; color: #0b2a3b; transition: 0.3s;">
                                <i class="fab fa-google me-2"></i> Google
                            </button>
                            <button class="btn btn-outline-secondary rounded-pill flex-grow-1 py-2" 
                                    style="border-color: #0b2a3b; color: #0b2a3b; transition: 0.3s;">
                                <i class="fab fa-facebook-f me-2"></i> Facebook
                            </button>
                        </div>

                        <!-- Register Link -->
                        <div class="text-center mt-4">
                            <p style="color: #1d4b5e;">
                                Don't have an account? 
                                <a href="register.php" style="color: #35b0a7; font-weight: 600; text-decoration: none;">
                                    Register here <i class="fas fa-arrow-right ms-1"></i>
                                </a>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Demo Credentials Info -->
                <div class="text-center mt-4">
                    <div class="bg-white rounded-3 shadow-sm p-3" style="border-left: 4px solid #35b0a7;">
                        <small style="color: #1d4b5e;">
                            <i class="fas fa-info-circle me-1" style="color: #35b0a7;"></i>
                            <strong>Demo Credentials:</strong><br>
                            👤 <strong>User:</strong> klabhinash@gmail.com / password123<br>
                            👤 <strong>Admin:</strong> admin@medicare.com / admin123
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== FOOTER ===== -->
<?php include('includes/footer.php'); ?>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Custom JS -->
<script>
// Toggle password visibility
function togglePassword() {
    const password = document.getElementById('password');
    const icon = document.getElementById('toggleIcon');
    
    if(password.type === 'password') {
        password.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        password.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

// Hover effects on buttons
document.querySelectorAll('.btn').forEach(btn => {
    btn.addEventListener('mouseenter', function() {
        this.style.transform = 'translateY(-3px)';
    });
    btn.addEventListener('mouseleave', function() {
        this.style.transform = 'translateY(0)';
    });
});
</script>

<style>
.login-section .card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.login-section .card:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 40px rgba(11, 42, 59, 0.15) !important;
}
.input-group-text {
    background: #f8f9fa;
    border: none;
}
.form-control:focus {
    border-color: #35b0a7 !important;
    box-shadow: 0 0 0 0.25rem rgba(53, 176, 167, 0.25) !important;
}
.btn-outline-secondary:hover {
    background: #0b2a3b !important;
    border-color: #0b2a3b !important;
    color: #ffffff !important;
}
.form-check-input:checked {
    background-color: #35b0a7 !important;
    border-color: #35b0a7 !important;
}
.form-check-input:focus {
    border-color: #35b0a7 !important;
    box-shadow: 0 0 0 0.25rem rgba(53, 176, 167, 0.25) !important;
}
.alert {
    border: none;
    border-radius: 30px !important;
}
.alert-danger {
    background: #fee2e2;
    color: #991b1b;
}
.alert-success {
    background: #d1fae5;
    color: #065f46;
}
@media (max-width: 576px) {
    .login-section .card-body {
        padding: 1.5rem !important;
    }
    .btn {
        font-size: 0.9rem !important;
    }
}
</style>
</body>
</html>