<?php
session_start();
include('../includes/config.php');
include('header.php');

// Check if user is logged in and is admin
if(!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] != true || $_SESSION['user_role'] != 'admin') {
    header('Location: ../login.php');
    exit();
}

// Get counts
$medicines_count = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM medicines WHERE status = 'Active'"));
$orders_count = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM orders"));
$users_count = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users WHERE role = 'user'"));
$messages_count = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM contact_messages WHERE status = 'unread'"));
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
                <a href="dashboard.php" class="nav-link active">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
                <a href="medicines.php" class="nav-link">
                    <i class="fas fa-pills"></i> Medicines
                </a>
                <a href="orders.php" class="nav-link">
                    <i class="fas fa-shopping-cart"></i> Orders
                </a>
                <a href="users.php" class="nav-link">
                    <i class="fas fa-users"></i> Users
                </a>
                <a href="messages.php" class="nav-link">
                    <i class="fas fa-envelope"></i> Messages
                    <?php if($messages_count > 0): ?>
                        <span class="badge bg-danger ms-2 rounded-pill"><?php echo $messages_count; ?></span>
                    <?php endif; ?>
                </a>
                <hr style="border-color: rgba(255,255,255,0.1); margin: 1rem 0.8rem;">
                <a href="../logout.php" class="nav-link text-danger">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </nav>
        </div>

        <!-- Content -->
        <div class="col-md-9 col-lg-10 admin-content">
            <!-- ===== TOP BAR WITH HOME BUTTON ===== -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3><i class="fas fa-tachometer-alt me-2" style="color: #35b0a7;"></i>Dashboard</h3>
                <div class="d-flex gap-2">
                    <!-- 🔥 HOME BUTTON - YAHAN ADD KIYA 🔥 -->
                    <a href="../index.php" class="btn rounded-pill px-4" 
                       style="background: #35b0a7; color: #0b2a3b; font-weight: 600; box-shadow: 0 4px 12px rgba(53, 176, 167, 0.3); transition: 0.3s;">
                        <i class="fas fa-home me-2"></i> View Website
                    </a>
                    <span>Welcome, <strong><?php echo $_SESSION['user_name']; ?></strong></span>
                </div>
            </div>

            <!-- Stats -->
            <div class="row g-4">
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p>Total Medicines</p>
                                <h3><?php echo $medicines_count; ?></h3>
                            </div>
                            <i class="fas fa-pills icon"></i>
                        </div>
                        <a href="medicines.php" class="btn btn-primary-custom mt-2 btn-sm">Manage</a>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card" style="border-left-color: #ff6b6b;">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p>Total Orders</p>
                                <h3><?php echo $orders_count; ?></h3>
                            </div>
                            <i class="fas fa-shopping-cart icon" style="color: #ff6b6b;"></i>
                        </div>
                        <a href="orders.php" class="btn btn-primary-custom mt-2 btn-sm">Manage</a>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card" style="border-left-color: #4f46e5;">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p>Total Users</p>
                                <h3><?php echo $users_count; ?></h3>
                            </div>
                            <i class="fas fa-users icon" style="color: #4f46e5;"></i>
                        </div>
                        <a href="users.php" class="btn btn-primary-custom mt-2 btn-sm">Manage</a>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card" style="border-left-color: #f59e0b;">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p>Unread Messages</p>
                                <h3><?php echo $messages_count; ?></h3>
                            </div>
                            <i class="fas fa-envelope icon" style="color: #f59e0b;"></i>
                        </div>
                        <a href="messages.php" class="btn btn-primary-custom mt-2 btn-sm">Manage</a>
                    </div>
                </div>
            </div>

            <!-- Recent Orders -->
            <div class="mt-5">
                <h5 class="fw-bold mb-3">Recent Orders</h5>
                <div class="table-custom">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Medicine</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $recent_query = "SELECT o.*, u.name as customer_name FROM orders o 
                                              LEFT JOIN users u ON o.user_id = u.id 
                                              ORDER BY o.created_at DESC LIMIT 5";
                            $recent_result = mysqli_query($conn, $recent_query);
                            if(mysqli_num_rows($recent_result) > 0):
                                while($order = mysqli_fetch_assoc($recent_result)):
                            ?>
                                <tr>
                                    <td>#<?php echo $order['id']; ?></td>
                                    <td><?php echo $order['customer_name'] ?? $order['customer_name']; ?></td>
                                    <td><?php echo $order['medicine_name']; ?></td>
                                    <td>₹<?php echo number_format($order['total_price'], 2); ?></td>
                                    <td>
                                        <span class="badge <?php 
                                            $status = isset($order['order_status']) ? $order['order_status'] : 'Pending';
                                            echo $status == 'Delivered' ? 'bg-success' : ($status == 'Processing' ? 'bg-warning' : ($status == 'Shipped' ? 'bg-info' : 'bg-secondary')); 
                                        ?>">
                                            <?php echo $status; ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('d M Y', strtotime($order['created_at'])); ?></td>
                                </tr>
                            <?php 
                                endwhile;
                            else:
                            ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted">No orders found</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('footer.php'); ?>