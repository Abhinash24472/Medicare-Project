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

// Get user orders - Using user_id
$query = "SELECT * FROM orders WHERE user_id = '$user_id' ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);
$total_orders = mysqli_num_rows($result);
?>

<!-- ===== MY ORDERS PAGE ===== -->
<section class="orders-section py-5" style="background: #f4f9fc; min-height: 80vh;">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold" style="color: #0b2a3b;">
                <i class="fas fa-shopping-bag me-2" style="color: #35b0a7;"></i>My Orders
            </h3>
            <span class="badge bg-primary rounded-pill px-3 py-2">
                Total: <?php echo $total_orders; ?> Orders
            </span>
        </div>

        <?php if($total_orders > 0): ?>
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead style="background: #0b2a3b; color: #fff;">
                                <tr>
                                    <th class="p-3">Order ID</th>
                                    <th class="p-3">Medicine</th>
                                    <th class="p-3">Qty</th>
                                    <th class="p-3">Total</th>
                                    <th class="p-3">Payment</th>
                                    <th class="p-3">Status</th>
                                    <th class="p-3">Date</th>
                                    <th class="p-3">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($order = mysqli_fetch_assoc($result)): ?>
                                    <tr>
                                        <td class="p-3"><strong>#<?php echo $order['id']; ?></strong></td>
                                        <td class="p-3"><?php echo $order['medicine_name']; ?></td>
                                        <td class="p-3"><?php echo $order['quantity']; ?></td>
                                        <td class="p-3"><strong style="color: #35b0a7;">₹<?php echo number_format($order['total_price'], 2); ?></strong></td>
                                        <td class="p-3">
                                            <span class="badge bg-info rounded-pill px-3 py-2">
                                                <i class="fas fa-money-bill-wave me-1"></i> <?php echo isset($order['payment_method']) ? $order['payment_method'] : 'COD'; ?>
                                            </span>
                                        </td>
                                        <td class="p-3">
                                            <span class="badge <?php 
                                                echo isset($order['order_status']) && $order['order_status'] == 'Delivered' ? 'bg-success' : 
                                                    (isset($order['order_status']) && $order['order_status'] == 'Processing' ? 'bg-warning' : 
                                                    (isset($order['order_status']) && $order['order_status'] == 'Shipped' ? 'bg-info' : 
                                                    (isset($order['order_status']) && $order['order_status'] == 'Cancelled' ? 'bg-danger' : 'bg-secondary'))); 
                                            ?> rounded-pill px-3 py-2">
                                                <?php echo isset($order['order_status']) ? $order['order_status'] : 'Pending'; ?>
                                            </span>
                                        </td>
                                        <td class="p-3"><?php echo date('d M Y, h:i A', strtotime($order['created_at'])); ?></td>
                                        <td class="p-3">
                                            <a href="view_order.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-primary-custom" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="fas fa-shopping-bag" style="font-size: 4rem; color: #35b0a7;"></i>
                <h4 class="mt-3" style="color: #0b2a3b;">No orders found</h4>
                <p class="text-muted">You haven't placed any orders yet.</p>
                <a href="medicines.php" class="btn rounded-pill px-4" style="background: #35b0a7; color: #0b2a3b; font-weight: 600;">
                    <i class="fas fa-shopping-cart me-2"></i> Start Shopping
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>

<style>
.orders-section .table {
    border-radius: 16px;
    overflow: hidden;
}
.orders-section .table tbody tr {
    transition: 0.3s;
}
.orders-section .table tbody tr:hover {
    background: #f8f9fa;
}
.btn-primary-custom {
    background: #35b0a7;
    color: #0b2a3b;
    border: none;
    padding: 0.3rem 0.8rem;
    border-radius: 20px;
    font-weight: 600;
    transition: 0.3s;
}
.btn-primary-custom:hover {
    background: #2a9d94;
    color: #0b2a3b;
    transform: translateY(-2px);
}
</style>

<?php include('includes/footer.php'); ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>