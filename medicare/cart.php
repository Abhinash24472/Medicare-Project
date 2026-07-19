<?php
session_start();
include('includes/config.php');
include('includes/header.php');
include('includes/navbar.php');

$cart_items = array();
$total = 0;
$total_items = 0;

if(isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    $ids = implode(',', array_keys($_SESSION['cart']));
    $query = "SELECT * FROM medicines WHERE id IN ($ids) AND status = 'Active'";
    $result = mysqli_query($conn, $query);
    
    while($row = mysqli_fetch_assoc($result)) {
        $row['quantity'] = $_SESSION['cart'][$row['id']];
        $row['subtotal'] = $row['price'] * $row['quantity'];
        $total += $row['subtotal'];
        $total_items += $row['quantity'];
        $cart_items[] = $row;
    }
}
?>

<section class="cart-section py-5" style="background: #f4f9fc; min-height: 80vh;">
    <div class="container">
        <h2 class="fw-bold text-center mb-4" style="color: #0b2a3b;">
            <i class="fas fa-shopping-cart me-2" style="color: #35b0a7;"></i>Your Cart
            <?php if($total_items > 0): ?>
                <span class="badge rounded-pill ms-2" style="background: #35b0a7; color: #fff; font-size: 1rem;">
                    <?php echo $total_items; ?> items
                </span>
            <?php endif; ?>
        </h2>
        
        <?php if(isset($_SESSION['cart_message'])): ?>
            <div class="alert alert-success alert-dismissible fade show rounded-pill text-center" role="alert">
                <i class="fas fa-check-circle me-2"></i> <?php echo $_SESSION['cart_message']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['cart_message']); ?>
        <?php endif; ?>
        
        <?php if(empty($cart_items)): ?>
            <div class="text-center py-5">
                <i class="fas fa-shopping-cart" style="font-size: 4rem; color: #35b0a7;"></i>
                <h4 class="mt-3" style="color: #0b2a3b;">Your cart is empty</h4>
                <p class="text-muted">Start shopping for medicines now!</p>
                <a href="medicines.php" class="btn rounded-pill px-4" style="background: #35b0a7; color: #0b2a3b; font-weight: 600;">
                    <i class="fas fa-arrow-left me-2"></i> Browse Medicines
                </a>
            </div>
        <?php else: ?>
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4 p-lg-5">
                    <?php foreach($cart_items as $item): ?>
                        <div class="row align-items-center border-bottom py-3">
                            <div class="col-md-4">
                                <h5 class="fw-bold" style="color: #0b2a3b;"><?php echo htmlspecialchars($item['medicine_name']); ?></h5>
                                <span class="badge rounded-pill" style="background: #eaf6fa; color: #0b2a3b;">
                                    <?php echo htmlspecialchars($item['company']); ?>
                                </span>
                            </div>
                            <div class="col-md-2">
                                <span class="fw-bold" style="color: #35b0a7;">₹<?php echo number_format($item['price'], 2); ?></span>
                            </div>
                            <div class="col-md-2">
                                <div class="d-flex align-items-center gap-2">
                                    <a href="update-cart.php?id=<?php echo $item['id']; ?>&action=decrease" class="btn btn-sm btn-outline-secondary rounded-circle" style="width: 30px; height: 30px; padding: 0;">
                                        <i class="fas fa-minus"></i>
                                    </a>
                                    <span class="fw-bold"><?php echo $item['quantity']; ?></span>
                                    <a href="update-cart.php?id=<?php echo $item['id']; ?>&action=increase" class="btn btn-sm btn-outline-secondary rounded-circle" style="width: 30px; height: 30px; padding: 0;">
                                        <i class="fas fa-plus"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <span class="fw-bold">₹<?php echo number_format($item['subtotal'], 2); ?></span>
                            </div>
                            <div class="col-md-2 text-end">
                                <a href="remove-from-cart.php?id=<?php echo $item['id']; ?>" class="btn btn-sm btn-outline-danger rounded-pill" onclick="return confirm('Remove this item from cart?')">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    
                    <div class="row mt-4 align-items-center">
                        <div class="col-md-6">
                            <a href="medicines.php" class="btn btn-outline-secondary rounded-pill">
                                <i class="fas fa-arrow-left me-2"></i> Continue Shopping
                            </a>
                        </div>
                        <div class="col-md-6 text-end">
                            <h4 class="fw-bold" style="color: #0b2a3b;">
                                Total: <span style="color: #35b0a7;">₹<?php echo number_format($total, 2); ?></span>
                            </h4>
                            <?php if(isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] == true): ?>
                                <a href="checkout.php" class="btn rounded-pill px-5 py-2 mt-2" style="background: #35b0a7; color: #0b2a3b; font-weight: 600;">
                                    <i class="fas fa-credit-card me-2"></i> Proceed to Checkout
                                </a>
                            <?php else: ?>
                                <a href="login.php" class="btn rounded-pill px-5 py-2 mt-2" style="background: #35b0a7; color: #0b2a3b; font-weight: 600;">
                                    <i class="fas fa-sign-in-alt me-2"></i> Login to Checkout
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include('includes/footer.php'); ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>