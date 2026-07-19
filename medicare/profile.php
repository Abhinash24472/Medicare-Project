<?php
session_start();
include('includes/config.php');
include('includes/header.php');
include('includes/navbar.php');

// Check if user is logged in
if(!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] != true) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$success = '';
$error = '';

// Get user data
$query = "SELECT * FROM users WHERE id = '$user_id'";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

// Update profile
if(isset($_POST['update_profile'])) {
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $phone = mysqli_real_escape_string($conn, trim($_POST['phone']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    
    // Validation
    if(empty($name) || empty($email)) {
        $error = 'Name and Email are required!';
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address!';
    } else {
        // Check if email already exists for other users
        $check_query = "SELECT * FROM users WHERE email = '$email' AND id != '$user_id'";
        $check_result = mysqli_query($conn, $check_query);
        
        if(mysqli_num_rows($check_result) > 0) {
            $error = 'Email already exists for another user!';
        } else {
            $update_query = "UPDATE users SET name = '$name', email = '$email', phone = '$phone' WHERE id = '$user_id'";
            if(mysqli_query($conn, $update_query)) {
                $_SESSION['user_name'] = $name;
                $_SESSION['user_email'] = $email;
                $_SESSION['user_phone'] = $phone;
                $success = 'Profile updated successfully!';
                // Refresh user data
                $result = mysqli_query($conn, "SELECT * FROM users WHERE id = '$user_id'");
                $user = mysqli_fetch_assoc($result);
            } else {
                $error = 'Failed to update profile. Please try again.';
            }
        }
    }
}

// Change password
if(isset($_POST['change_password'])) {
    $current_password = mysqli_real_escape_string($conn, trim($_POST['current_password']));
    $new_password = mysqli_real_escape_string($conn, trim($_POST['new_password']));
    $confirm_password = mysqli_real_escape_string($conn, trim($_POST['confirm_password']));
    
    // Validation
    if(empty($current_password) || empty($new_password) || empty($confirm_password)) {
        $error = 'Please fill all password fields!';
    } elseif($current_password != $user['password']) {
        $error = 'Current password is incorrect!';
    } elseif(strlen($new_password) < 6) {
        $error = 'New password must be at least 6 characters!';
    } elseif($new_password != $confirm_password) {
        $error = 'Passwords do not match!';
    } else {
        $update_query = "UPDATE users SET password = '$new_password' WHERE id = '$user_id'";
        if(mysqli_query($conn, $update_query)) {
            $success = 'Password changed successfully!';
            // Update session password
            $_SESSION['user_password'] = $new_password;
        } else {
            $error = 'Failed to change password. Please try again.';
        }
    }
}
?>

<!-- ===== PROFILE PAGE ===== -->
<section class="profile-section py-5" style="background: #f4f9fc; min-height: 80vh;">
    <div class="container">
        <div class="row">
            <!-- Success/Error Messages -->
            <?php if($success): ?>
                <div class="col-12">
                    <div class="alert alert-success alert-dismissible fade show rounded-pill" role="alert">
                        <i class="fas fa-check-circle me-2"></i> <?php echo $success; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                </div>
            <?php endif; ?>
            
            <?php if($error): ?>
                <div class="col-12">
                    <div class="alert alert-danger alert-dismissible fade show rounded-pill" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i> <?php echo $error; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                </div>
            <?php endif; ?>

            <div class="col-lg-4 mb-4">
                <!-- Profile Card -->
                <div class="card border-0 shadow-lg rounded-4 text-center">
                    <div class="card-body p-4" style="background: linear-gradient(145deg, #0b2a3b 0%, #1a4b5e 100%); color: #fff; border-radius: 16px 16px 0 0;">
                        <i class="fas fa-user-circle" style="font-size: 5rem; color: #35b0a7;"></i>
                        <h4 class="fw-bold mt-3"><?php echo htmlspecialchars($user['name']); ?></h4>
                        <p class="text-white-50 mb-0"><?php echo htmlspecialchars($user['email']); ?></p>
                        <?php if($user['role'] == 'admin'): ?>
                            <span class="badge bg-danger mt-2">Admin</span>
                        <?php else: ?>
                            <span class="badge bg-primary mt-2">User</span>
                        <?php endif; ?>
                    </div>
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between border-bottom py-2">
                            <span style="color: #0b2a3b;"><i class="fas fa-phone me-2" style="color: #35b0a7;"></i>Phone</span>
                            <span><?php echo !empty($user['phone']) ? htmlspecialchars($user['phone']) : 'Not added'; ?></span>
                        </div>
                        <div class="d-flex justify-content-between border-bottom py-2">
                            <span style="color: #0b2a3b;"><i class="fas fa-calendar me-2" style="color: #35b0a7;"></i>Member Since</span>
                            <span><?php echo date('d M Y', strtotime($user['created_at'])); ?></span>
                        </div>
                        <div class="d-flex justify-content-between py-2">
                            <span style="color: #0b2a3b;"><i class="fas fa-shopping-bag me-2" style="color: #35b0a7;"></i>Total Orders</span>
                            <?php
                            $order_count_query = "SELECT COUNT(*) as count FROM orders WHERE user_id = '$user_id'";
                            $order_count_result = mysqli_query($conn, $order_count_query);
                            $order_count = mysqli_fetch_assoc($order_count_result);
                            ?>
                            <span><?php echo $order_count['count']; ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <!-- Update Profile -->
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header border-0 p-4" style="background: linear-gradient(135deg, #0b2a3b 0%, #1a4b5e 100%); border-radius: 16px 16px 0 0;">
                        <h5 class="fw-bold text-white mb-0">
                            <i class="fas fa-edit me-2" style="color: #35b0a7;"></i>Edit Profile
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST" action="">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold" style="color: #0b2a3b;">
                                        <i class="fas fa-user me-2" style="color: #35b0a7;"></i>Full Name <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="name" class="form-control border-0 bg-light rounded-pill py-3 px-4" 
                                           value="<?php echo htmlspecialchars($user['name']); ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold" style="color: #0b2a3b;">
                                        <i class="fas fa-envelope me-2" style="color: #35b0a7;"></i>Email Address <span class="text-danger">*</span>
                                    </label>
                                    <input type="email" name="email" class="form-control border-0 bg-light rounded-pill py-3 px-4" 
                                           value="<?php echo htmlspecialchars($user['email']); ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold" style="color: #0b2a3b;">
                                        <i class="fas fa-phone me-2" style="color: #35b0a7;"></i>Phone Number
                                    </label>
                                    <input type="tel" name="phone" class="form-control border-0 bg-light rounded-pill py-3 px-4" 
                                           value="<?php echo htmlspecialchars($user['phone']); ?>">
                                </div>
                                <div class="col-12 mt-3">
                                    <button type="submit" name="update_profile" class="btn rounded-pill px-5 py-2" 
                                            style="background: #35b0a7; color: #0b2a3b; font-weight: 600; transition: 0.3s;">
                                        <i class="fas fa-save me-2"></i> Update Profile
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Change Password -->
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header border-0 p-4" style="background: linear-gradient(135deg, #0b2a3b 0%, #1a4b5e 100%); border-radius: 16px 16px 0 0;">
                        <h5 class="fw-bold text-white mb-0">
                            <i class="fas fa-lock me-2" style="color: #35b0a7;"></i>Change Password
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST" action="">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold" style="color: #0b2a3b;">
                                        <i class="fas fa-key me-2" style="color: #35b0a7;"></i>Current Password <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <input type="password" name="current_password" class="form-control border-0 bg-light" 
                                               id="current_password" placeholder="Enter current password" 
                                               style="border-radius: 30px 0 0 30px; padding: 0.8rem 1.2rem;" required>
                                        <button type="button" class="btn btn-light border-0" 
                                                style="border-radius: 0 30px 30px 0; background: #f8f9fa;" 
                                                onclick="togglePassword('current_password', 'toggleIcon1')">
                                            <i class="fas fa-eye" id="toggleIcon1" style="color: #35b0a7;"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold" style="color: #0b2a3b;">
                                        <i class="fas fa-lock me-2" style="color: #35b0a7;"></i>New Password <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <input type="password" name="new_password" class="form-control border-0 bg-light" 
                                               id="new_password" placeholder="Min 6 chars" 
                                               style="border-radius: 30px 0 0 30px; padding: 0.8rem 1.2rem;" required>
                                        <button type="button" class="btn btn-light border-0" 
                                                style="border-radius: 0 30px 30px 0; background: #f8f9fa;" 
                                                onclick="togglePassword('new_password', 'toggleIcon2')">
                                            <i class="fas fa-eye" id="toggleIcon2" style="color: #35b0a7;"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold" style="color: #0b2a3b;">
                                        <i class="fas fa-check-circle me-2" style="color: #35b0a7;"></i>Confirm Password <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <input type="password" name="confirm_password" class="form-control border-0 bg-light" 
                                               id="confirm_password" placeholder="Confirm password" 
                                               style="border-radius: 30px 0 0 30px; padding: 0.8rem 1.2rem;" required>
                                        <button type="button" class="btn btn-light border-0" 
                                                style="border-radius: 0 30px 30px 0; background: #f8f9fa;" 
                                                onclick="togglePassword('confirm_password', 'toggleIcon3')">
                                            <i class="fas fa-eye" id="toggleIcon3" style="color: #35b0a7;"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="col-12 mt-3">
                                    <button type="submit" name="change_password" class="btn rounded-pill px-5 py-2" 
                                            style="background: #ff6b6b; color: #fff; font-weight: 600; transition: 0.3s;">
                                        <i class="fas fa-key me-2"></i> Change Password
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.profile-section .card {
    transition: 0.3s;
}
.profile-section .card:hover {
    transform: translateY(-3px);
}
.profile-section .form-control:focus {
    border-color: #35b0a7 !important;
    box-shadow: 0 0 0 0.25rem rgba(53, 176, 167, 0.15) !important;
}
.profile-section .btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.1) !important;
}
.alert-success {
    background: #d1fae5;
    color: #065f46;
    border: none;
    border-radius: 30px !important;
}
.alert-danger {
    background: #fee2e2;
    color: #991b1b;
    border: none;
    border-radius: 30px !important;
}
.input-group-text {
    background: #f8f9fa;
    border: none;
}
</style>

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
</script>

<?php include('includes/footer.php'); ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>