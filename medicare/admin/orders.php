<?php
session_start();
include('../includes/config.php');
include('header.php');

// Update order status
if(isset($_POST['update_status'])) {
    $order_id = intval($_POST['order_id']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    
    // Check if order_status column exists, if not add it
    $check_column = "SHOW COLUMNS FROM orders LIKE 'order_status'";
    $column_result = mysqli_query($conn, $check_column);
    if(mysqli_num_rows($column_result) == 0) {
        mysqli_query($conn, "ALTER TABLE orders ADD COLUMN order_status ENUM('Pending', 'Processing', 'Shipped', 'Delivered', 'Cancelled') DEFAULT 'Pending'");
    }
    
    $update_query = "UPDATE orders SET order_status = '$status' WHERE id = $order_id";
    if(mysqli_query($conn, $update_query)) {
        echo '<script>window.location.href="orders.php?msg=updated";</script>';
    } else {
        $error = 'Failed to update order status: ' . mysqli_error($conn);
    }
}

// Delete order
if(isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $delete_query = "DELETE FROM orders WHERE id = $id";
    if(mysqli_query($conn, $delete_query)) {
        echo '<script>window.location.href="orders.php?msg=deleted";</script>';
    }
}

// Get all orders
$query = "SELECT * FROM orders ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);

// Get counts - Use order_status column
$total_orders = mysqli_num_rows($result);
$pending_count = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM orders WHERE order_status = 'Pending'"));
$processing_count = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM orders WHERE order_status = 'Processing'"));
$delivered_count = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM orders WHERE order_status = 'Delivered'"));
?>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 col-lg-2 p-0 admin-sidebar">
            <div class="brand">
                <i class="fas fa-heartbeat"></i>
                <h4>MediCare</h4>
                <small style="color: #7fc9c2;">Admin Panel</small>
            </div>
            <nav class="nav flex-column">
                <a href="dashboard.php" class="nav-link"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                <a href="medicines.php" class="nav-link"><i class="fas fa-pills"></i> Medicines</a>
                <a href="orders.php" class="nav-link active"><i class="fas fa-shopping-cart"></i> Orders</a>
                <a href="users.php" class="nav-link"><i class="fas fa-users"></i> Users</a>
                <a href="messages.php" class="nav-link"><i class="fas fa-envelope"></i> Messages</a>
                <hr style="border-color: rgba(255,255,255,0.1); margin: 1rem 0.8rem;">
                <a href="../logout.php" class="nav-link text-danger"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </nav>
        </div>

        <!-- Content -->
        <div class="col-md-9 col-lg-10 admin-content">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3><i class="fas fa-shopping-cart me-2" style="color: #35b0a7;"></i>Manage Orders</h3>
                <div>
                    <span class="badge bg-secondary rounded-pill px-3 py-2 me-2">
                        Total: <?php echo $total_orders; ?>
                    </span>
                    <?php if($pending_count > 0): ?>
                        <span class="badge bg-warning rounded-pill px-3 py-2 me-2">
                            Pending: <?php echo $pending_count; ?>
                        </span>
                    <?php endif; ?>
                    <?php if($processing_count > 0): ?>
                        <span class="badge bg-info rounded-pill px-3 py-2 me-2">
                            Processing: <?php echo $processing_count; ?>
                        </span>
                    <?php endif; ?>
                    <?php if($delivered_count > 0): ?>
                        <span class="badge bg-success rounded-pill px-3 py-2">
                            Delivered: <?php echo $delivered_count; ?>
                        </span>
                    <?php endif; ?>
                </div>
            </div>

            <?php if(isset($_GET['msg']) && $_GET['msg'] == 'deleted'): ?>
                <div class="alert alert-success alert-dismissible fade show rounded-pill" role="alert">
                    <i class="fas fa-check-circle me-2"></i> Order deleted successfully!
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if(isset($_GET['msg']) && $_GET['msg'] == 'updated'): ?>
                <div class="alert alert-success alert-dismissible fade show rounded-pill" role="alert">
                    <i class="fas fa-check-circle me-2"></i> Order status updated successfully!
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if(isset($error)): ?>
                <div class="alert alert-danger alert-dismissible fade show rounded-pill" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i> <?php echo $error; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="table-custom">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Medicine</th>
                            <th>Qty</th>
                            <th>Total</th>
                            <th>Payment</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($result) > 0): ?>
                            <?php while($order = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td><strong>#<?php echo $order['id']; ?></strong></td>
                                    <td>
                                        <strong><?php echo $order['customer_name']; ?></strong><br>
                                        <small style="color: #6c757d;"><?php echo $order['customer_email']; ?></small>
                                    </td>
                                    <td><?php echo $order['medicine_name']; ?></td>
                                    <td><?php echo $order['quantity']; ?></td>
                                    <td><strong style="color: #35b0a7;">₹<?php echo number_format($order['total_price'], 2); ?></strong></td>
                                    <td>
                                        <span class="badge bg-info rounded-pill px-2 py-1">
                                            <i class="fas fa-money-bill-wave me-1"></i> <?php echo isset($order['payment_method']) ? $order['payment_method'] : 'COD'; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <form method="POST" action="">
                                            <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                            <select name="status" class="form-select form-select-sm" style="border-radius: 20px; width: 120px; font-size: 0.75rem; <?php echo isset($order['order_status']) && $order['order_status'] == 'Delivered' ? 'background: #d1fae5;' : (isset($order['order_status']) && $order['order_status'] == 'Cancelled' ? 'background: #fee2e2;' : ''); ?>" onchange="this.form.submit()">
                                                <option value="Pending" <?php echo (isset($order['order_status']) && $order['order_status'] == 'Pending') ? 'selected' : ''; ?>>Pending</option>
                                                <option value="Processing" <?php echo (isset($order['order_status']) && $order['order_status'] == 'Processing') ? 'selected' : ''; ?>>Processing</option>
                                                <option value="Shipped" <?php echo (isset($order['order_status']) && $order['order_status'] == 'Shipped') ? 'selected' : ''; ?>>Shipped</option>
                                                <option value="Delivered" <?php echo (isset($order['order_status']) && $order['order_status'] == 'Delivered') ? 'selected' : ''; ?>>Delivered</option>
                                                <option value="Cancelled" <?php echo (isset($order['order_status']) && $order['order_status'] == 'Cancelled') ? 'selected' : ''; ?>>Cancelled</option>
                                            </select>
                                            <input type="submit" name="update_status" value="Update" style="display: none;">
                                        </form>
                                    </td>
                                    <td><?php echo date('d M Y, h:i A', strtotime($order['created_at'])); ?></td>
                                    <td>
                                        <a href="view_order.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-primary-custom" title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="orders.php?delete=<?php echo $order['id']; ?>" class="btn btn-sm btn-danger-custom" title="Delete Order" onclick="return confirm('Are you sure you want to delete this order?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">
                                    <i class="fas fa-shopping-cart" style="font-size: 3rem; color: #35b0a7;"></i>
                                    <p class="mt-3">No orders found</p>
                                    <a href="../medicines.php" class="btn btn-primary-custom btn-sm">Browse Medicines</a>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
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
.btn-danger-custom {
    background: #dc3545;
    color: #fff;
    border: none;
    padding: 0.3rem 0.8rem;
    border-radius: 20px;
    font-weight: 600;
    transition: 0.3s;
}
.btn-danger-custom:hover {
    background: #c82333;
    transform: translateY(-2px);
}
.table-custom {
    background: #fff;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}
.table-custom th {
    background: #0b2a3b;
    color: #fff;
    font-weight: 600;
    padding: 1rem;
}
.table-custom td {
    padding: 0.8rem 1rem;
    vertical-align: middle;
}
</style>

<?php include('footer.php'); ?>