<?php
session_start();
include('../includes/config.php');
include('header.php');

// Delete user (only if not admin)
if(isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    
    // Check if user is admin
    $check_query = "SELECT role FROM users WHERE id = $id";
    $check_result = mysqli_query($conn, $check_query);
    $user = mysqli_fetch_assoc($check_result);
    
    if($user['role'] != 'admin') {
        $delete_query = "DELETE FROM users WHERE id = $id";
        if(mysqli_query($conn, $delete_query)) {
            echo '<script>window.location.href="users.php?msg=deleted";</script>';
        }
    } else {
        $error = 'Cannot delete admin user!';
    }
}

// Change user role
if(isset($_POST['change_role'])) {
    $user_id = intval($_POST['user_id']);
    $role = mysqli_real_escape_string($conn, $_POST['role']);
    
    // Don't allow changing own role
    if($user_id != $_SESSION['user_id']) {
        $update_query = "UPDATE users SET role = '$role' WHERE id = $user_id";
        if(mysqli_query($conn, $update_query)) {
            $success = 'User role updated successfully!';
        }
    } else {
        $error = 'Cannot change your own role!';
    }
}

// Get all users
$query = "SELECT * FROM users ORDER BY id DESC";
$result = mysqli_query($conn, $query);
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
                <a href="orders.php" class="nav-link"><i class="fas fa-shopping-cart"></i> Orders</a>
                <a href="users.php" class="nav-link active"><i class="fas fa-users"></i> Users</a>
                <a href="messages.php" class="nav-link"><i class="fas fa-envelope"></i> Messages</a>
                <hr style="border-color: rgba(255,255,255,0.1); margin: 1rem 0.8rem;">
                <a href="../logout.php" class="nav-link text-danger"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </nav>
        </div>

        <!-- Content -->
        <div class="col-md-9 col-lg-10 admin-content">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3><i class="fas fa-users me-2" style="color: #35b0a7;"></i>Manage Users</h3>
                <span class="badge bg-primary rounded-pill px-3 py-2">
                    Total: <?php echo mysqli_num_rows($result); ?> Users
                </span>
            </div>

            <?php if(isset($_GET['msg']) && $_GET['msg'] == 'deleted'): ?>
                <div class="alert alert-success alert-dismissible fade show rounded-pill" role="alert">
                    <i class="fas fa-check-circle me-2"></i> User deleted successfully!
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if(isset($success)): ?>
                <div class="alert alert-success alert-dismissible fade show rounded-pill" role="alert">
                    <i class="fas fa-check-circle me-2"></i> <?php echo $success; ?>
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
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Role</th>
                            <th>Joined</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($result) > 0): ?>
                            <?php while($user = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td><strong>#<?php echo $user['id']; ?></strong></td>
                                    <td>
                                        <strong><?php echo $user['name']; ?></strong>
                                        <?php if($user['id'] == $_SESSION['user_id']): ?>
                                            <span class="badge bg-info ms-1">You</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo $user['email']; ?></td>
                                    <td><?php echo $user['phone'] ? $user['phone'] : 'N/A'; ?></td>
                                    <td>
                                        <?php if($user['id'] != $_SESSION['user_id']): ?>
                                            <form method="POST" style="display: inline;">
                                                <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                                <select name="role" class="form-select form-select-sm" style="border-radius: 20px; width: 100px; font-size: 0.75rem;" onchange="this.form.submit()">
                                                    <option value="user" <?php echo $user['role'] == 'user' ? 'selected' : ''; ?>>User</option>
                                                    <option value="admin" <?php echo $user['role'] == 'admin' ? 'selected' : ''; ?>>Admin</option>
                                                </select>
                                                <input type="submit" name="change_role" style="display: none;">
                                            </form>
                                        <?php else: ?>
                                            <span class="badge <?php echo $user['role'] == 'admin' ? 'bg-danger' : 'bg-primary'; ?>">
                                                <?php echo $user['role']; ?>
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo date('d M Y', strtotime($user['created_at'])); ?></td>
                                    <td>
                                        <?php if($user['id'] != $_SESSION['user_id'] && $user['role'] != 'admin'): ?>
                                            <a href="users.php?delete=<?php echo $user['id']; ?>" class="btn btn-sm btn-danger-custom" onclick="return confirm('Are you sure you want to delete this user?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        <?php else: ?>
                                            <span class="text-muted" style="font-size: 0.8rem;">-</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    <i class="fas fa-users" style="font-size: 2rem; color: #35b0a7;"></i>
                                    <p class="mt-2">No users found</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include('footer.php'); ?>