<?php
session_start();
include('../includes/config.php');
include('header.php');

// Delete medicine
if(isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $delete_query = "DELETE FROM medicines WHERE id = $id";
    mysqli_query($conn, $delete_query);
    echo '<script>window.location.href="medicines.php";</script>';
}

// Get all medicines
$query = "SELECT * FROM medicines ORDER BY id DESC";
$result = mysqli_query($conn, $query);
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
                <a href="medicines.php" class="nav-link active"><i class="fas fa-pills"></i> Medicines</a>
                <a href="orders.php" class="nav-link"><i class="fas fa-shopping-cart"></i> Orders</a>
                <a href="users.php" class="nav-link"><i class="fas fa-users"></i> Users</a>
                <a href="messages.php" class="nav-link"><i class="fas fa-envelope"></i> Messages</a>
                <hr style="border-color: rgba(255,255,255,0.1); margin: 1rem 0.8rem;">
                <a href="../logout.php" class="nav-link text-danger"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </nav>
        </div>

        <div class="col-md-9 col-lg-10 admin-content">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3><i class="fas fa-pills me-2" style="color: #35b0a7;"></i>Manage Medicines</h3>
                <a href="add_medicine.php" class="btn btn-primary-custom">
                    <i class="fas fa-plus me-2"></i> Add New Medicine
                </a>
            </div>

            <div class="table-custom">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Medicine Name</th>
                            <th>Company</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($result) > 0): ?>
                            <?php while($row = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td>#<?php echo $row['id']; ?></td>
                                    <td><?php echo $row['medicine_name']; ?></td>
                                    <td><?php echo $row['company']; ?></td>
                                    <td>₹<?php echo number_format($row['price'], 2); ?></td>
                                    <td><?php echo $row['stock']; ?></td>
                                    <td>
                                        <span class="badge <?php echo $row['status'] == 'Active' ? 'badge-active' : 'badge-inactive'; ?>">
                                            <?php echo $row['status']; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="edit_medicine.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary-custom">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="medicines.php?delete=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger-custom" onclick="return confirm('Are you sure?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted">No medicines found</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include('footer.php'); ?>