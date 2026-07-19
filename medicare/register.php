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

// Registration Logic
if(isset($_POST['register'])) {
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $phone = mysqli_real_escape_string($conn, trim($_POST['phone']));
    $password = mysqli_real_escape_string($conn, trim($_POST['password']));
    $confirm_password = mysqli_real_escape_string($conn, trim($_POST['confirm_password']));
    
    // Validation
    if(empty($name) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = 'Please fill all required fields';
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address';
    } elseif($password != $confirm_password) {
        $error = 'Passwords do not match';
    } elseif(strlen($password) < 6) {
        $error = 'Password must be at least 6 characters';
    } else {
        // Check if email already exists
        $check_query = "SELECT * FROM users WHERE email = '$email'";
        $check_result = mysqli_query($conn, $check_query);
        
        if(mysqli_num_rows($check_result) > 0) {
            $error = 'Email already registered. Please login.';
        } else {
            // Insert new user with default role 'user'
            $insert_query = "INSERT INTO users (name, email, password, phone, role) 
                            VALUES ('$name', '$email', '$password', '$phone', 'user')";
            
            if(mysqli_query($conn, $insert_query)) {
                $success = 'Registration successful! You can now login.';
                // Clear form
                $_POST = array();
            } else {
                $error = 'Registration failed. Please try again.';
            }
        }
    }
}
?>

<section class="register-section d-flex align-items-center" style="min-height: 80vh; background: linear-gradient(145deg, #f4f9fc 0%, #e3f0f5 100%); padding: 4rem 0;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="card border-0 shadow-lg rounded-4" style="overflow: hidden;">
                    <!-- Header -->
                    <div class="card-header border-0 p-4" style="background: linear-gradient(135deg, #0b2a3b 0%, #1a4b5e 100%);">
                        <div class="text-center">
                            <i class="fas fa-user-plus" style="font-size: 3rem; color: #35b0a7;"></i>
                            <h3 class="fw-bold text-white mt-2">Create Account</h3>
                            <p class="text-white-50 mb-0">Join MediCare family today</p>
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

                        <!-- Registration Form -->
                        <form method="POST" action="">
                            <!-- Full Name -->
                            <div class="mb-3">
                                <label class="form-label fw-semibold" style="color: #0b2a3b;">
                                    <i class="fas fa-user me-2" style="color: #35b0a7;"></i>Full Name <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="name" class="form-control border-0 bg-light rounded-pill py-3 px-4" 
                                       placeholder="Enter your full name" 
                                       value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>" required>
                            </div>
                            
                            <!-- Email Address -->
                            <div class="mb-3">
                                <label class="form-label fw-semibold" style="color: #0b2a3b;">
                                    <i class="fas fa-envelope me-2" style="color: #35b0a7;"></i>Email Address <span class="text-danger">*</span>
                                </label>
                                <input type="email" name="email" class="form-control border-0 bg-light rounded-pill py-3 px-4" 
                                       placeholder="Enter your email" 
                                       value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
                            </div>
                            
                            <!-- Phone Number -->
                            <div class="mb-3">
                                <label class="form-label fw-semibold" style="color: #0b2a3b;">
                                    <i class="fas fa-phone me-2" style="color: #35b0a7;"></i>Phone Number
                                </label>
                                <input type="tel" name="phone" class="form-control border-0 bg-light rounded-pill py-3 px-4" 
                                       placeholder="Enter your phone number"
                                       value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                            </div>
                            
                            <!-- Password -->
                            <div class="mb-3">
                                <label class="form-label fw-semibold" style="color: #0b2a3b;">
                                    <i class="fas fa-lock me-2" style="color: #35b0a7;"></i>Password <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <input type="password" name="password" class="form-control border-0 bg-light" 
                                           id="password" placeholder="Create a strong password (min 6 chars)" 
                                           style="border-radius: 30px 0 0 30px; padding: 0.8rem 1.2rem;" required>
                                    <button type="button" class="btn btn-light border-0" 
                                            style="border-radius: 0 30px 30px 0; background: #f8f9fa;" 
                                            onclick="togglePassword('password', 'toggleIcon1')">
                                        <i class="fas fa-eye" id="toggleIcon1" style="color: #35b0a7;"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <!-- Confirm Password -->
                            <div class="mb-4">
                                <label class="form-label fw-semibold" style="color: #0b2a3b;">
                                    <i class="fas fa-check-circle me-2" style="color: #35b0a7;"></i>Confirm Password <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <input type="password" name="confirm_password" class="form-control border-0 bg-light" 
                                           id="confirm_password" placeholder="Confirm your password" 
                                           style="border-radius: 30px 0 0 30px; padding: 0.8rem 1.2rem;" required>
                                    <button type="button" class="btn btn-light border-0" 
                                            style="border-radius: 0 30px 30px 0; background: #f8f9fa;" 
                                            onclick="togglePassword('confirm_password', 'toggleIcon2')">
                                        <i class="fas fa-eye" id="toggleIcon2" style="color: #35b0a7;"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <!-- Register Button -->
                            <button type="submit" name="register" class="btn w-100 rounded-pill py-3 fw-bold" 
                                    style="background: linear-gradient(135deg, #35b0a7 0%, #2a9d94 100%); 
                                           color: #0b2a3b; font-size: 1.1rem; 
                                           box-shadow: 0 8px 24px rgba(53, 176, 167, 0.35);
                                           transition: all 0.3s ease;">
                                <i class="fas fa-user-plus me-2"></i> Register
                            </button>
                        </form>
                        
                        <!-- Login Link -->
                        <div class="text-center mt-4">
                            <p style="color: #1d4b5e;">
                                Already have an account? 
                                <a href="login.php" style="color: #35b0a7; font-weight: 600; text-decoration: none;">
                                    Sign In <i class="fas fa-arrow-right ms-1"></i>
                                </a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include('includes/footer.php'); ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Toggle password visibility
function togglePassword(inputId, iconId) {
    const password = document.getElementById(inputId);
    const icon = document.getElementById(iconId);
    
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
.register-section .card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.register-section .card:hover {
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

.form-control {
    transition: 0.3s;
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
    .register-section .card-body {
        padding: 1.5rem !important;
    }
    .btn {
        font-size: 0.9rem !important;
    }
}
</style>

</body>
</html>