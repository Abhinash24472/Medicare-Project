<?php
session_start();
include('includes/config.php');
include('includes/header.php');
include('includes/navbar.php');

$success = '';
$error = '';

// Form submission logic
if(isset($_POST['submit_contact'])) {
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $phone = mysqli_real_escape_string($conn, trim($_POST['phone']));
    $subject = mysqli_real_escape_string($conn, trim($_POST['subject']));
    $message = mysqli_real_escape_string($conn, trim($_POST['message']));
    
    // Validation
    if(empty($name) || empty($email) || empty($message)) {
        $error = 'Please fill all required fields (Name, Email, Message)';
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address';
    } else {
        // Insert into database
        $insert_query = "INSERT INTO contact_messages (name, email, phone, subject, message) 
                         VALUES ('$name', '$email', '$phone', '$subject', '$message')";
        
        if(mysqli_query($conn, $insert_query)) {
            $success = 'Thank you! Your message has been sent successfully. We will get back to you soon.';
            // Clear form
            $_POST = array();
        } else {
            $error = 'Something went wrong. Please try again later.';
        }
    }
}
?>

<!-- ===== CONTACT PAGE ===== -->
<section class="contact-section py-5" style="background: #f4f9fc; min-height: 80vh;">
    <div class="container">
        <!-- Page Header -->
        <div class="text-center mb-5">
            <h2 class="fw-bold" style="color: #0b2a3b;">
                <i class="fas fa-headset me-2" style="color: #35b0a7;"></i>Contact Us
            </h2>
            <p class="text-muted" style="max-width: 500px; margin: 0 auto;">
                Have questions? We're here to help. Reach out to us anytime!
            </p>
        </div>

        <div class="row g-4">
            <!-- ===== LEFT SIDE - CONTACT INFO ===== -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 h-100" style="overflow: hidden;">
                    <div class="card-body p-4" style="background: linear-gradient(145deg, #0b2a3b 0%, #1a4b5e 100%); color: #fff;">
                        <h4 class="fw-bold mb-4">
                            <i class="fas fa-info-circle me-2" style="color: #35b0a7;"></i>Get in Touch
                        </h4>
                        
                        <div class="d-flex gap-3 mb-4">
                            <div class="bg-white bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" 
                                 style="width: 50px; height: 50px; flex-shrink: 0;">
                                <i class="fas fa-map-marker-alt" style="color: #35b0a7; font-size: 1.2rem;"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Visit Us</h6>
                                <p class="mb-0" style="opacity: 0.85; font-size: 0.95rem;">
                                    123, Healthcare Road,<br>Mumbai, Maharashtra - 400001
                                </p>
                            </div>
                        </div>
                        
                        <div class="d-flex gap-3 mb-4">
                            <div class="bg-white bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" 
                                 style="width: 50px; height: 50px; flex-shrink: 0;">
                                <i class="fas fa-phone-alt" style="color: #35b0a7; font-size: 1.2rem;"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Call Us</h6>
                                <p class="mb-0" style="opacity: 0.85; font-size: 0.95rem;">
                                    +91 98765 43210<br>
                                    +91 98765 43211
                                </p>
                            </div>
                        </div>
                        
                        <div class="d-flex gap-3 mb-4">
                            <div class="bg-white bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" 
                                 style="width: 50px; height: 50px; flex-shrink: 0;">
                                <i class="fas fa-envelope" style="color: #35b0a7; font-size: 1.2rem;"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Email Us</h6>
                                <p class="mb-0" style="opacity: 0.85; font-size: 0.95rem;">
                                    info@medicare.com<br>
                                    support@medicare.com
                                </p>
                            </div>
                        </div>
                        
                        <div class="d-flex gap-3">
                            <div class="bg-white bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" 
                                 style="width: 50px; height: 50px; flex-shrink: 0;">
                                <i class="fas fa-clock" style="color: #35b0a7; font-size: 1.2rem;"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Working Hours</h6>
                                <p class="mb-0" style="opacity: 0.85; font-size: 0.95rem;">
                                    Mon - Sat: 9:00 AM - 9:00 PM<br>
                                    Sunday: 10:00 AM - 6:00 PM
                                </p>
                            </div>
                        </div>
                        
                        <hr class="my-4" style="border-color: rgba(255,255,255,0.1);">
                        
                        <!-- Social Links -->
                        <h6 class="fw-bold mb-3">Follow Us</h6>
                        <div class="d-flex gap-3">
                            <a href="#" class="btn btn-light rounded-circle" style="width: 40px; height: 40px; padding: 0; display: flex; align-items: center; justify-content: center; color: #0b2a3b; transition: 0.3s;">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="#" class="btn btn-light rounded-circle" style="width: 40px; height: 40px; padding: 0; display: flex; align-items: center; justify-content: center; color: #0b2a3b; transition: 0.3s;">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="#" class="btn btn-light rounded-circle" style="width: 40px; height: 40px; padding: 0; display: flex; align-items: center; justify-content: center; color: #0b2a3b; transition: 0.3s;">
                                <i class="fab fa-instagram"></i>
                            </a>
                            <a href="#" class="btn btn-light rounded-circle" style="width: 40px; height: 40px; padding: 0; display: flex; align-items: center; justify-content: center; color: #0b2a3b; transition: 0.3s;">
                                <i class="fab fa-youtube"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ===== RIGHT SIDE - CONTACT FORM ===== -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4 p-lg-5">
                        <h4 class="fw-bold mb-4" style="color: #0b2a3b;">
                            <i class="fas fa-paper-plane me-2" style="color: #35b0a7;"></i>Send Us a Message
                        </h4>
                        
                        <!-- Success Message -->
                        <?php if($success): ?>
                            <div class="alert alert-success alert-dismissible fade show rounded-pill" role="alert">
                                <i class="fas fa-check-circle me-2"></i> <?php echo $success; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Error Message -->
                        <?php if($error): ?>
                            <div class="alert alert-danger alert-dismissible fade show rounded-pill" role="alert">
                                <i class="fas fa-exclamation-circle me-2"></i> <?php echo $error; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Contact Form -->
                        <form method="POST" action="">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold" style="color: #0b2a3b;">
                                        <i class="fas fa-user me-1" style="color: #35b0a7;"></i> Full Name <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="name" class="form-control border-0 bg-light rounded-pill py-3 px-4" 
                                           placeholder="Enter your full name" 
                                           value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>" required>
                                </div>
                                
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold" style="color: #0b2a3b;">
                                        <i class="fas fa-envelope me-1" style="color: #35b0a7;"></i> Email Address <span class="text-danger">*</span>
                                    </label>
                                    <input type="email" name="email" class="form-control border-0 bg-light rounded-pill py-3 px-4" 
                                           placeholder="Enter your email" 
                                           value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
                                </div>
                                
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold" style="color: #0b2a3b;">
                                        <i class="fas fa-phone me-1" style="color: #35b0a7;"></i> Phone Number
                                    </label>
                                    <input type="tel" name="phone" class="form-control border-0 bg-light rounded-pill py-3 px-4" 
                                           placeholder="Enter your phone number" 
                                           value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                                </div>
                                
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold" style="color: #0b2a3b;">
                                        <i class="fas fa-tag me-1" style="color: #35b0a7;"></i> Subject
                                    </label>
                                    <input type="text" name="subject" class="form-control border-0 bg-light rounded-pill py-3 px-4" 
                                           placeholder="Enter subject" 
                                           value="<?php echo isset($_POST['subject']) ? htmlspecialchars($_POST['subject']) : ''; ?>">
                                </div>
                                
                                <div class="col-12">
                                    <label class="form-label fw-semibold" style="color: #0b2a3b;">
                                        <i class="fas fa-comment me-1" style="color: #35b0a7;"></i> Message <span class="text-danger">*</span>
                                    </label>
                                    <textarea name="message" class="form-control border-0 bg-light" 
                                              rows="5" placeholder="Write your message here..." 
                                              style="border-radius: 20px; padding: 1rem 1.5rem;" required><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                                </div>
                                
                                <div class="col-12 mt-4">
                                    <button type="submit" name="submit_contact" class="btn rounded-pill px-5 py-3 w-100" 
                                            style="background: linear-gradient(135deg, #35b0a7 0%, #2a9d94 100%); 
                                                   color: #0b2a3b; font-weight: 700; font-size: 1.1rem;
                                                   box-shadow: 0 8px 24px rgba(53, 176, 167, 0.35);
                                                   transition: all 0.3s ease;">
                                        <i class="fas fa-paper-plane me-2"></i> Send Message
                                    </button>
                                </div>
                                
                                <div class="col-12 text-center mt-2">
                                    <small class="text-muted">
                                        <i class="fas fa-lock me-1" style="color: #35b0a7;"></i> 
                                        Your information is safe and secure. We'll never share your data.
                                    </small>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== FOOTER ===== -->
<?php include('includes/footer.php'); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<style>
.contact-section .card {
    transition: 0.3s;
}
.contact-section .card:hover {
    transform: translateY(-5px);
}

.contact-section .btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 30px rgba(53, 176, 167, 0.4) !important;
}

.contact-section .form-control:focus {
    border-color: #35b0a7 !important;
    box-shadow: 0 0 0 0.25rem rgba(53, 176, 167, 0.15) !important;
}

.contact-section .form-control {
    transition: 0.3s;
}

.contact-section .form-control:focus {
    background: #fff !important;
}

/* Social buttons hover */
.contact-section .btn-light:hover {
    background: #35b0a7 !important;
    color: #fff !important;
    transform: translateY(-3px);
}

/* Responsive */
@media (max-width: 768px) {
    .contact-section .card-body {
        padding: 1.5rem !important;
    }
    
    .contact-section .btn {
        font-size: 0.95rem !important;
        padding: 0.8rem 2rem !important;
    }
}
</style>

</body>
</html>