<?php
session_start();
include('../includes/config.php');
include('header.php');

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$order_query = "SELECT * FROM orders WHERE id = $id";
$order_result = mysqli_query($conn, $order_query);
$order = mysqli_fetch_assoc($order_result);

if(!$order) {
    header('Location: orders.php');
    exit();
}
?>

<div class="container-fluid">
    <div class="row">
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

        <div class="col-md-9 col-lg-10 admin-content">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3><i class="fas fa-eye me-2" style="color: #35b0a7;"></i>Order #<?php echo $order['id']; ?></h3>
                <a href="orders.php" class="btn btn-secondary rounded-pill">Back</a>
            </div>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <h5 class="fw-bold">Customer Details</h5>
                            <p><strong>Name:</strong> <?php echo $order['customer_name']; ?></p>
                            <p><strong>Email:</strong> <?php echo $order['customer_email']; ?></p>
                            <p><strong>Phone:</strong> <?php echo $order['customer_phone']; ?></p>
                            <p><strong>Address:</strong> <?php echo $order['customer_address']; ?></p>
                        </div>
                        <div class="col-md-6">
                            <h5 class="fw-bold">Order Details</h5>
                            <p><strong>Medicine:</strong> <?php echo $order['medicine_name']; ?></p>
                            <p><strong>Quantity:</strong> <?php echo $order['quantity']; ?></p>
                            <p><strong>Price per unit:</strong> ₹<?php echo number_format($order['price'], 2); ?></p>
                            <p><strong>Total:</strong> ₹<?php echo number_format($order['total_price'], 2); ?></p>
                            <p><strong>Status:</strong> <span class="badge <?php echo $order['status'] == 'Delivered' ? 'bg-success' : ($order['status'] == 'Processing' ? 'bg-warning' : 'bg-info'); ?>"><?php echo $order['status']; ?></span></p>
                            <p><strong>Date:</strong> <?php echo date('d M Y, h:i A', strtotime($order['created_at'])); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('footer.php'); ?>