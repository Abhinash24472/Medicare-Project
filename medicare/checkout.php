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

// Check if cart is empty
if(!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header('Location: cart.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$error = '';
$success = '';

// Get user details
$user_query = "SELECT * FROM users WHERE id = '$user_id'";
$user_result = mysqli_query($conn, $user_query);
$user = mysqli_fetch_assoc($user_result);

// Get cart items
$cart_items = array();
$total = 0;

$ids = implode(',', array_keys($_SESSION['cart']));
$query = "SELECT * FROM medicines WHERE id IN ($ids) AND status = 'Active'";
$result = mysqli_query($conn, $query);

while($row = mysqli_fetch_assoc($result)) {
    $row['quantity'] = $_SESSION['cart'][$row['id']];
    $row['subtotal'] = $row['price'] * $row['quantity'];
    $total += $row['subtotal'];
    $cart_items[] = $row;
}

// Place Order
if(isset($_POST['place_order'])) {
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $phone = mysqli_real_escape_string($conn, trim($_POST['phone']));
    $address = mysqli_real_escape_string($conn, trim($_POST['address']));
    $payment_method = mysqli_real_escape_string($conn, $_POST['payment_method']);
    
    // Validation
    if(empty($name) || empty($phone) || empty($address)) {
        $error = 'Please fill all fields';
    } else {
        // Insert each cart item as order
        foreach($cart_items as $item) {
            $medicine_name = mysqli_real_escape_string($conn, $item['medicine_name']);
            $quantity = intval($item['quantity']);
            $price = floatval($item['price']);
            $subtotal = floatval($item['subtotal']);
            
            $insert_query = "INSERT INTO orders (user_id, medicine_id, medicine_name, quantity, price, total_price, customer_name, customer_email, customer_phone, customer_address, payment_method, order_status) 
                             VALUES ('$user_id', '{$item['id']}', '$medicine_name', '$quantity', '$price', '$subtotal', '$name', '{$user['email']}', '$phone', '$address', '$payment_method', 'Pending')";
            
            mysqli_query($conn, $insert_query);
        }
        
        // Clear cart
        unset($_SESSION['cart']);
        
        $success = 'Order placed successfully! Your order has been confirmed.';
        
        // Redirect after 3 seconds
        echo '<meta http-equiv="refresh" content="3;url=orders.php">';
    }
}
?>

<!-- ===== CHECKOUT PAGE ===== -->
<section class="checkout-section py-5" style="background: #f4f9fc; min-height: 80vh;">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <h3 class="fw-bold text-center mb-4" style="color: #0b2a3b;">
                    <i class="fas fa-credit-card me-2" style="color: #35b0a7;"></i>Checkout
                </h3>

                <?php if($success): ?>
                    <div class="alert alert-success alert-dismissible fade show rounded-pill text-center" role="alert">
                        <i class="fas fa-check-circle me-2" style="font-size: 1.5rem;"></i><br>
                        <h5 class="mt-2"><?php echo $success; ?></h5>
                        <p class="mb-0">Redirecting to <a href="orders.php" style="color: #35b0a7; font-weight: 600;">My Orders</a>...</p>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if($error): ?>
                    <div class="alert alert-danger alert-dismissible fade show rounded-pill" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i> <?php echo $error; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="row g-4">
                    <!-- Order Summary -->
                    <div class="col-md-5 order-md-2">
                        <div class="card border-0 shadow-sm rounded-4">
                            <div class="card-header border-0 p-3" style="background: linear-gradient(135deg, #0b2a3b 0%, #1a4b5e 100%); border-radius: 16px 16px 0 0;">
                                <h5 class="fw-bold text-white mb-0">
                                    <i class="fas fa-shopping-bag me-2" style="color: #35b0a7;"></i>Order Summary
                                </h5>
                            </div>
                            <div class="card-body p-3">
                                <?php foreach($cart_items as $item): ?>
                                    <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                                        <div>
                                            <span class="fw-semibold" style="color: #0b2a3b;"><?php echo $item['medicine_name']; ?></span>
                                            <br>
                                            <small class="text-muted">Qty: <?php echo $item['quantity']; ?> × ₹<?php echo number_format($item['price'], 2); ?></small>
                                        </div>
                                        <span style="color: #35b0a7; font-weight: 600;">₹<?php echo number_format($item['subtotal'], 2); ?></span>
                                    </div>
                                <?php endforeach; ?>
                                
                                <hr>
                                <div class="d-flex justify-content-between">
                                    <h6 class="fw-bold" style="color: #0b2a3b;">Total</h6>
                                    <h5 class="fw-bold" style="color: #35b0a7;">₹<?php echo number_format($total, 2); ?></h5>
                                </div>
                                <small class="text-muted">
                                    <i class="fas fa-truck me-1" style="color: #35b0a7;"></i> Free Delivery
                                </small>
                            </div>
                        </div>
                    </div>

                    <!-- Billing Form -->
                    <div class="col-md-7 order-md-1">
                        <div class="card border-0 shadow-sm rounded-4">
                            <div class="card-header border-0 p-3" style="background: linear-gradient(135deg, #0b2a3b 0%, #1a4b5e 100%); border-radius: 16px 16px 0 0;">
                                <h5 class="fw-bold text-white mb-0">
                                    <i class="fas fa-user me-2" style="color: #35b0a7;"></i>Delivery Details
                                </h5>
                            </div>
                            <div class="card-body p-3 p-md-4">
                                <form method="POST">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold" style="color: #0b2a3b;">
                                            <i class="fas fa-user me-2" style="color: #35b0a7;"></i>Full Name <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" name="name" class="form-control border-0 bg-light rounded-pill py-3 px-4" 
                                               value="<?php echo $user['name']; ?>" required>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold" style="color: #0b2a3b;">
                                            <i class="fas fa-phone me-2" style="color: #35b0a7;"></i>Phone Number <span class="text-danger">*</span>
                                        </label>
                                        <input type="tel" name="phone" class="form-control border-0 bg-light rounded-pill py-3 px-4" 
                                               value="<?php echo $user['phone']; ?>" required>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold" style="color: #0b2a3b;">
                                            <i class="fas fa-map-marker-alt me-2" style="color: #35b0a7;"></i>Delivery Address <span class="text-danger">*</span>
                                        </label>
                                        <textarea name="address" class="form-control border-0 bg-light" 
                                                  rows="3" placeholder="Enter your full delivery address" 
                                                  style="border-radius: 16px; padding: 1rem;" required></textarea>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold" style="color: #0b2a3b;">
                                            <i class="fas fa-wallet me-2" style="color: #35b0a7;"></i>Payment Method <span class="text-danger">*</span>
                                        </label>
                                        <div class="card border-2 p-3" style="border-color: #35b0a7; background: #f0fdfa; border-radius: 16px;">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="payment_method" 
                                                       id="cod" value="Cash on Delivery" checked 
                                                       style="border-color: #35b0a7; background-color: #35b0a7;">
                                                <label class="form-check-label fw-semibold" for="cod" style="color: #0b2a3b;">
                                                    <i class="fas fa-money-bill-wave me-2" style="color: #35b0a7;"></i>
                                                    Cash on Delivery (COD)
                                                </label>
                                            </div>
                                            <small class="text-muted ms-4">Pay when you receive your order</small>
                                        </div>
                                    </div>
                                    
                                    <button type="submit" name="place_order" class="btn w-100 rounded-pill py-3 fw-bold" 
                                            style="background: linear-gradient(135deg, #35b0a7 0%, #2a9d94 100%); 
                                                   color: #0b2a3b; font-size: 1.1rem; 
                                                   box-shadow: 0 8px 24px rgba(53, 176, 167, 0.35);
                                                   transition: all 0.3s ease;">
                                        <i class="fas fa-check-circle me-2"></i> Place Order
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.checkout-section .card {
    transition: 0.3s;
}
.checkout-section .card:hover {
    transform: translateY(-3px);
}
.checkout-section .form-control:focus {
    border-color: #35b0a7 !important;
    box-shadow: 0 0 0 0.25rem rgba(53, 176, 167, 0.15) !important;
}
.alert-success {
    background: #d1fae5;
    color: #065f46;
    border: none;
    border-radius: 20px !important;
}
</style>

<?php include('includes/footer.php'); ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>