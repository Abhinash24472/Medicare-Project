<?php
session_start();
include('../includes/config.php');
include('header.php');

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$error = '';
$success = '';

// Get medicine details
$query = "SELECT * FROM medicines WHERE id = $id";
$result = mysqli_query($conn, $query);
$medicine = mysqli_fetch_assoc($result);

if(!$medicine) {
    header('Location: medicines.php');
    exit();
}

if(isset($_POST['update_medicine'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $company = mysqli_real_escape_string($conn, $_POST['company']);
    $mrp = floatval($_POST['mrp']);
    $discount = floatval($_POST['discount']);
    $price = floatval($_POST['price']);
    $stock = intval($_POST['stock']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    
    $update_query = "UPDATE medicines SET 
                     medicine_name = '$name',
                     company = '$company',
                     mrp = '$mrp',
                     discount = '$discount',
                     price = '$price',
                     stock = '$stock',
                     description = '$description',
                     status = '$status'
                     WHERE id = $id";
    
    if(mysqli_query($conn, $update_query)) {
        $success = 'Medicine updated successfully!';
    } else {
        $error = 'Failed to update medicine.';
    }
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
                <h3><i class="fas fa-edit me-2" style="color: #35b0a7;"></i>Edit Medicine</h3>
                <a href="medicines.php" class="btn btn-secondary rounded-pill">Back</a>
            </div>

            <?php if($success): ?>
                <div class="alert alert-success rounded-pill"><?php echo $success; ?></div>
            <?php endif; ?>
            <?php if($error): ?>
                <div class="alert alert-danger rounded-pill"><?php echo $error; ?></div>
            <?php endif; ?>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <form method="POST">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Medicine Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control rounded-pill py-2 px-3" value="<?php echo $medicine['medicine_name']; ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Company <span class="text-danger">*</span></label>
                                <input type="text" name="company" class="form-control rounded-pill py-2 px-3" value="<?php echo $medicine['company']; ?>" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold">MRP (₹) <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" name="mrp" class="form-control rounded-pill py-2 px-3" value="<?php echo $medicine['mrp']; ?>" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold">Discount (%)</label>
                                <input type="number" step="0.01" name="discount" class="form-control rounded-pill py-2 px-3" value="<?php echo $medicine['discount']; ?>">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold">Final Price (₹) <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" name="price" class="form-control rounded-pill py-2 px-3" value="<?php echo $medicine['price']; ?>" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold">Stock <span class="text-danger">*</span></label>
                                <input type="number" name="stock" class="form-control rounded-pill py-2 px-3" value="<?php echo $medicine['stock']; ?>" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Description</label>
                                <textarea name="description" class="form-control" rows="3" style="border-radius: 16px;"><?php echo $medicine['description']; ?></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Status</label>
                                <select name="status" class="form-select rounded-pill py-2 px-3">
                                    <option value="Active" <?php echo $medicine['status'] == 'Active' ? 'selected' : ''; ?>>Active</option>
                                    <option value="Inactive" <?php echo $medicine['status'] == 'Inactive' ? 'selected' : ''; ?>>Inactive</option>
                                </select>
                            </div>
                            <div class="col-12 mt-4">
                                <button type="submit" name="update_medicine" class="btn btn-primary-custom px-5 py-2 rounded-pill">
                                    <i class="fas fa-save me-2"></i> Update Medicine
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('footer.php'); ?>