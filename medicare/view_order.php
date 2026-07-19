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

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$user_id = $_SESSION['user_id'];

// Get order details (only user's own orders)
$query = "SELECT * FROM orders WHERE id = '$id' AND user_id = '$user_id'";
$result = mysqli_query($conn, $query);
$order = mysqli_fetch_assoc($result);

if(!$order) {
    header('Location: orders.php');
    exit();
}
?>

<!-- ===== ORDER DETAILS PAGE ===== -->
<section class="order-details-section py-5" style="background: #f4f9fc; min-height: 80vh;">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold" style="color: #0b2a3b;">
                <i class="fas fa-receipt me-2" style="color: #35b0a7;"></i>Order #<?php echo $order['id']; ?>
            </h3>
            <a href="orders.php" class="btn btn-outline-secondary rounded-pill">
                <i class="fas fa-arrow-left me-2"></i> Back to Orders
            </a>
        </div>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3">Order Items</h5>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Medicine</th>
                                        <th>Price</th>
                                        <th>Quantity</th>
                                        <th>Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><strong><?php echo $order['medicine_name']; ?></strong></td>
                                        <td>₹<?php echo number_format($order['price'], 2); ?></td>
                                        <td><?php echo $order['quantity']; ?></td>
                                        <td><strong style="color: #35b0a7;">₹<?php echo number_format($order['total_price'], 2); ?></strong></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-end">
                            <h5 class="fw-bold" style="color: #0b2a3b;">
                                Total: <span style="color: #35b0a7;">₹<?php echo number_format($order['total_price'], 2); ?></span>
                            </h5>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3">Order Summary</h5>
                        <div class="border-bottom pb-3 mb-3">
                            <p><strong>Status:</strong> 
                                <span class="badge <?php 
                                    echo $order['status'] == 'Delivered' ? 'bg-success' : 
                                        ($order['status'] == 'Processing' ? 'bg-warning' : 
                                        ($order['status'] == 'Shipped' ? 'bg-info' : 
                                        ($order['status'] == 'Cancelled' ? 'bg-danger' : 'bg-secondary'))); 
                                ?> rounded-pill px-3 py-2">
                                    <?php echo $order['status']; ?>
                                </span>
                            </p>
                            <p><strong>Date:</strong> <?php echo date('d M Y, h:i A', strtotime($order['created_at'])); ?></p>
                        </div>
                        
                        <h5 class="fw-bold mb-3">Delivery Details</h5>
                        <p><strong>Name:</strong> <?php echo $order['customer_name']; ?></p>
                        <p><strong>Email:</strong> <?php echo $order['customer_email']; ?></p>
                        <p><strong>Phone:</strong> <?php echo $order['customer_phone']; ?></p>
                        <p><strong>Address:</strong> <?php echo $order['customer_address']; ?></p>
                        <p><strong>Payment:</strong> <?php echo $order['payment_method'] ? $order['payment_method'] : 'Cash on Delivery'; ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include('includes/footer.php'); ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>