<?php
session_start();
include('includes/config.php');
include('includes/header.php');
include('includes/navbar.php');

$error = '';
$success = '';

if(isset($_POST['send_reset'])) {
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    
    if(empty($email)) {
        $error = 'Please enter your email address';
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address';
    } else {
        // Check if email exists
        $check_query = "SELECT * FROM users WHERE email = '$email'";
        $check_result = mysqli_query($conn, $check_query);
        
        if(mysqli_num_rows($check_result) > 0) {
            // Generate token
            $token = bin2hex(random_bytes(32));
            $expires_at = date('Y-m-d H:i:s', strtotime('+1 hour'));
            
            // Delete old tokens for this email
            mysqli_query($conn, "DELETE FROM password_resets WHERE email = '$email'");
            
            // Insert new token
            $insert_query = "INSERT INTO password_resets (email, token, expires_at) VALUES ('$email', '$token', '$expires_at')";
            
            if(mysqli_query($conn, $insert_query)) {
                // Send email (using mail() function)
                $reset_link = "http://" . $_SERVER['HTTP_HOST'] . "/medicare/reset-password.php?token=" . $token;
                
                $subject = "Password Reset Request - MediCare";
                $message = "
                <html>
                <head>
                    <style>
                        body { font-family: Arial, sans-serif; }
                        .container { max-width: 600px; margin: 0 auto; padding: 20px; background: #f4f9fc; border-radius: 10px; }
                        .header { background: #0b2a3b; color: #fff; padding: 20px; text-align: center; border-radius: 10px 10px 0 0; }
                        .content { background: #fff; padding: 30px; border-radius: 0 0 10px 10px; }
                        .btn { display: inline-block; background: #35b0a7; color: #0b2a3b; padding: 12px 30px; text-decoration: none; border-radius: 30px; font-weight: bold; }
                        .footer { text-align: center; padding: 20px; color: #6c757d; font-size: 14px; }
                    </style>
                </head>
                <body>
                    <div class='container'>
                        <div class='header'>
                            <h2><i class='fas fa-heartbeat'></i> MediCare</h2>
                            <p>Password Reset Request</p>
                        </div>
                        <div class='content'>
                            <p>Hello,</p>
                            <p>We received a request to reset your password for your MediCare account.</p>
                            <p>Click the button below to reset your password:</p>
                            <p style='text-align: center;'>
                                <a href='$reset_link' class='btn'>Reset Password</a>
                            </p>
                            <p>This link will expire in <strong>1 hour</strong>.</p>
                            <p>If you didn't request this, please ignore this email.</p>
                            <hr>
                            <p style='font-size: 12px; color: #6c757d;'>If the button doesn't work, copy and paste this link in your browser:</p>
                            <p style='font-size: 12px; color: #35b0a7; word-break: break-all;'>$reset_link</p>
                        </div>
                        <div class='footer'>
                            <p>&copy; 2026 MediCare. All rights reserved.</p>
                        </div>
                    </div>
                </body>
                </html>
                ";
                
                $headers = "MIME-Version: 1.0" . "\r\n";
                $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
                $headers .= "From: noreply@medicare.com" . "\r\n";
                
                // Send email
                if(mail($email, $subject, $message, $headers)) {
                    $success = 'A password reset link has been sent to your email. Please check your inbox.';
                } else {
                    // If mail fails, show token for testing (remove in production)
                    $error = 'Failed to send email. Please try again. (For testing, use the link below)';
                    // Debug: Show token link
                    $success = "Reset Link (Testing): <a href='reset-password.php?token=$token' style='color: #35b0a7;'>Click here to reset</a>";
                }
            } else {
                $error = 'Something went wrong. Please try again.';
            }
        } else {
            $error = 'Email not found. Please <a href="register.php" style="color: #35b0a7; font-weight: 600;">Register</a>';
        }
    }
}
?>

<!-- ===== FORGOT PASSWORD PAGE ===== -->
<section class="forgot-password-section d-flex align-items-center" style="min-height: 80vh; background: linear-gradient(145deg, #f4f9fc 0%, #e3f0f5 100%); padding: 4rem 0;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-7">
                <div class="card border-0 shadow-lg rounded-4" style="overflow: hidden;">
                    <!-- Header -->
                    <div class="card-header border-0 p-4" style="background: linear-gradient(135deg, #0b2a3b 0%, #1a4b5e 100%);">
                        <div class="text-center">
                            <i class="fas fa-key" style="font-size: 3rem; color: #35b0a7;"></i>
                            <h3 class="fw-bold text-white mt-2">Forgot Password</h3>
                            <p class="text-white-50 mb-0">Enter your email to reset password</p>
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
                        <?php endif; ?>

                        <form method="POST" action="">
                            <div class="mb-4">
                                <label class="form-label fw-semibold" style="color: #0b2a3b;">
                                    <i class="fas fa-envelope me-2" style="color: #35b0a7;"></i>Email Address
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text border-0 bg-light" style="border-radius: 30px 0 0 30px;">
                                        <i class="fas fa-envelope" style="color: #35b0a7;"></i>
                                    </span>
                                    <input type="email" name="email" class="form-control border-0 bg-light" 
                                           placeholder="Enter your registered email" 
                                           style="border-radius: 0 30px 30px 0; padding: 0.8rem 1.2rem;" required>
                                </div>
                            </div>

                            <button type="submit" name="send_reset" class="btn w-100 rounded-pill py-3 fw-bold" 
                                    style="background: linear-gradient(135deg, #35b0a7 0%, #2a9d94 100%); 
                                           color: #0b2a3b; font-size: 1.1rem; 
                                           box-shadow: 0 8px 24px rgba(53, 176, 167, 0.35);
                                           transition: all 0.3s ease;">
                                <i class="fas fa-paper-plane me-2"></i> Send Reset Link
                            </button>
                        </form>

                        <div class="text-center mt-4">
                            <p style="color: #1d4b5e;">
                                Remember your password? 
                                <a href="login.php" style="color: #35b0a7; font-weight: 600; text-decoration: none;">
                                    Back to Login <i class="fas fa-arrow-right ms-1"></i>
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

<style>
.forgot-password-section .card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.forgot-password-section .card:hover {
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