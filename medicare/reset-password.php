<?php
session_start();
include('includes/config.php');
include('includes/header.php');
include('includes/navbar.php');

$error = '';
$success = '';
$token = isset($_GET['token']) ? $_GET['token'] : '';

// Verify token
if(!empty($token)) {
    $check_query = "SELECT * FROM password_resets WHERE token = '$token' AND expires_at > NOW()";
    $check_result = mysqli_query($conn, $check_query);
    
    if(mysqli_num_rows($check_result) == 0) {
        $error = 'Invalid or expired token. Please request a new password reset link.';
        $token = '';
    } else {
        $reset_data = mysqli_fetch_assoc($check_result);
        $email = $reset_data['email'];
    }
}

// Reset password
if(isset($_POST['reset_password']) && !empty($token)) {
    $new_password = mysqli_real_escape_string($conn, trim($_POST['new_password']));
    $confirm_password = mysqli_real_escape_string($conn, trim($_POST['confirm_password']));
    
    if(empty($new_password) || empty($confirm_password)) {
        $error = 'Please fill all fields';
    } elseif(strlen($new_password) < 6) {
        $error = 'Password must be at least 6 characters';
    } elseif($new_password != $confirm_password) {
        $error = 'Passwords do not match';
    } else {
        // Get email from token
        $token_query = "SELECT * FROM password_resets WHERE token = '$token' AND expires_at > NOW()";
        $token_result = mysqli_query($conn, $token_query);
        $token_data = mysqli_fetch_assoc($token_result);
        $email = $token_data['email'];
        
        // Update password
        $update_query = "UPDATE users SET password = '$new_password' WHERE email = '$email'";
        if(mysqli_query($conn, $update_query)) {
            // Delete used token
            mysqli_query($conn, "DELETE FROM password_resets WHERE token = '$token'");
            $success = 'Password reset successfully! You can now login with your new password.';
            $token = '';
        } else {
            $error = 'Failed to reset password. Please try again.';
        }
    }
}
?>

<!-- ===== RESET PASSWORD PAGE ===== -->
<section class="reset-password-section d-flex align-items-center" style="min-height: 80vh; background: linear-gradient(145deg, #f4f9fc 0%, #e3f0f5 100%); padding: 4rem 0;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-7">
                <div class="card border-0 shadow-lg rounded-4" style="overflow: hidden;">
                    <!-- Header -->
                    <div class="card-header border-0 p-4" style="background: linear-gradient(135deg, #0b2a3b 0%, #1a4b5e 100%);">
                        <div class="text-center">
                            <i class="fas fa-lock-open" style="font-size: 3rem; color: #35b0a7;"></i>
                            <h3 class="fw-bold text-white mt-2">Reset Password</h3>
                            <p class="text-white-50 mb-0">Create a new password for your account</p>
                        </div>
                    </div>
                    
                    <!-- Body -->
                    <div class="card-body p-4 p-lg-5">
                        
                        <?php if($error): ?>
                            <div class="alert alert-danger alert-dismissible fade show rounded-pill" role="alert">
                                <i class="fas fa-exclamation-circle me-2"></i> <?php echo $error; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>
                        
                        <?php if($success): ?>
                            <div class="alert alert-success alert-dismissible fade show rounded-pill" role="alert">
                                <i class="fas fa-check-circle me-2"></i> <?php echo $success; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                            <div class="text-center mt-3">
                                <a href="login.php" class="btn rounded-pill px-4" style="background: #35b0a7; color: #0b2a3b; font-weight: 600;">
                                    <i class="fas fa-sign-in-alt me-2"></i> Go to Login
                                </a>
                            </div>
                        <?php endif; ?>

                        <?php if(!empty($token) && empty($success)): ?>
                            <form method="POST" action="">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold" style="color: #0b2a3b;">
                                        <i class="fas fa-lock me-2" style="color: #35b0a7;"></i>New Password <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text border-0 bg-light" style="border-radius: 30px 0 0 30px;">
                                            <i class="fas fa-lock" style="color: #35b0a7;"></i>
                                        </span>
                                        <input type="password" name="new_password" class="form-control border-0 bg-light" 
                                               id="new_password" placeholder="Enter new password (min 6 chars)"
                                               style="border-radius: 0 30px 30px 0; padding: 0.8rem 1.2rem;" required>
                                        <button type="button" class="btn btn-light border-0" 
                                                style="border-radius: 0 30px 30px 0; background: #f8f9fa;" 
                                                onclick="togglePassword('new_password', 'toggleIcon1')">
                                            <i class="fas fa-eye" id="toggleIcon1" style="color: #35b0a7;"></i>
                                        </button>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label fw-semibold" style="color: #0b2a3b;">
                                        <i class="fas fa-check-circle me-2" style="color: #35b0a7;"></i>Confirm Password <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text border-0 bg-light" style="border-radius: 30px 0 0 30px;">
                                            <i class="fas fa-check" style="color: #35b0a7;"></i>
                                        </span>
                                        <input type="password" name="confirm_password" class="form-control border-0 bg-light" 
                                               id="confirm_password" placeholder="Confirm your new password"
                                               style="border-radius: 0 30px 30px 0; padding: 0.8rem 1.2rem;" required>
                                        <button type="button" class="btn btn-light border-0" 
                                                style="border-radius: 0 30px 30px 0; background: #f8f9fa;" 
                                                onclick="togglePassword('confirm_password', 'toggleIcon2')">
                                            <i class="fas fa-eye" id="toggleIcon2" style="color: #35b0a7;"></i>
                                        </button>
                                    </div>
                                </div>

                                <button type="submit" name="reset_password" class="btn w-100 rounded-pill py-3 fw-bold" 
                                        style="background: linear-gradient(135deg, #35b0a7 0%, #2a9d94 100%); 
                                               color: #0b2a3b; font-size: 1.1rem; 
                                               box-shadow: 0 8px 24px rgba(53, 176, 167, 0.35);
                                               transition: all 0.3s ease;">
                                    <i class="fas fa-save me-2"></i> Reset Password
                                </button>
                            </form>
                        <?php endif; ?>

                        <?php if(empty($token) && empty($success)): ?>
                            <div class="text-center py-3">
                                <i class="fas fa-exclamation-triangle" style="font-size: 3rem; color: #f59e0b;"></i>
                                <h5 class="mt-3" style="color: #0b2a3b;">Invalid or Expired Link</h5>
                                <p class="text-muted">The password reset link is invalid or has expired.</p>
                                <a href="forgot-password.php" class="btn rounded-pill px-4" style="background: #35b0a7; color: #0b2a3b; font-weight: 600;">
                                    <i class="fas fa-arrow-left me-2"></i> Request New Link
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include('includes/footer.php'); ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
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
</script>

<style>
.reset-password-section .card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.reset-password-section .card:hover {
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
</style>
</body>
</html>