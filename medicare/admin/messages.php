<?php
session_start();
include('../includes/config.php');
include('header.php');

// Mark message as read
if(isset($_GET['read'])) {
    $id = intval($_GET['read']);
    $update_query = "UPDATE contact_messages SET status = 'read' WHERE id = $id";
    mysqli_query($conn, $update_query);
    echo '<script>window.location.href="messages.php";</script>';
}

// Mark message as replied
if(isset($_GET['replied'])) {
    $id = intval($_GET['replied']);
    $update_query = "UPDATE contact_messages SET status = 'replied' WHERE id = $id";
    mysqli_query($conn, $update_query);
    echo '<script>window.location.href="messages.php";</script>';
}

// Delete message
if(isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $delete_query = "DELETE FROM contact_messages WHERE id = $id";
    mysqli_query($conn, $delete_query);
    echo '<script>window.location.href="messages.php?msg=deleted";</script>';
}

// Get all messages
$query = "SELECT * FROM contact_messages ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);

// Get counts
$total_messages = mysqli_num_rows($result);
$unread_count = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM contact_messages WHERE status = 'unread'"));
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
                <a href="users.php" class="nav-link"><i class="fas fa-users"></i> Users</a>
                <a href="messages.php" class="nav-link active"><i class="fas fa-envelope"></i> Messages</a>
                <hr style="border-color: rgba(255,255,255,0.1); margin: 1rem 0.8rem;">
                <a href="../logout.php" class="nav-link text-danger"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </nav>
        </div>

        <!-- Content -->
        <div class="col-md-9 col-lg-10 admin-content">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3><i class="fas fa-envelope me-2" style="color: #35b0a7;"></i>Manage Messages</h3>
                <div>
                    <span class="badge bg-secondary rounded-pill px-3 py-2 me-2">
                        Total: <?php echo $total_messages; ?>
                    </span>
                    <?php if($unread_count > 0): ?>
                        <span class="badge bg-danger rounded-pill px-3 py-2">
                            <i class="fas fa-circle me-1" style="font-size: 0.5rem;"></i>
                            <?php echo $unread_count; ?> Unread
                        </span>
                    <?php endif; ?>
                </div>
            </div>

            <?php if(isset($_GET['msg']) && $_GET['msg'] == 'deleted'): ?>
                <div class="alert alert-success alert-dismissible fade show rounded-pill" role="alert">
                    <i class="fas fa-check-circle me-2"></i> Message deleted successfully!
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
                            <th>Subject</th>
                            <th>Message</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($result) > 0): ?>
                            <?php while($msg = mysqli_fetch_assoc($result)): ?>
                                <tr <?php echo $msg['status'] == 'unread' ? 'style="font-weight: 600; background: #f0f9ff;"' : ''; ?>>
                                    <td><strong>#<?php echo $msg['id']; ?></strong></td>
                                    <td><?php echo $msg['name']; ?></td>
                                    <td><?php echo $msg['email']; ?></td>
                                    <td><?php echo $msg['phone'] ? $msg['phone'] : 'N/A'; ?></td>
                                    <td><?php echo $msg['subject'] ? substr($msg['subject'], 0, 20) : 'N/A'; ?></td>
                                    <td>
                                        <span title="<?php echo htmlspecialchars($msg['message']); ?>">
                                            <?php echo substr($msg['message'], 0, 30); ?>...
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge <?php 
                                            echo $msg['status'] == 'unread' ? 'badge-unread' : 
                                                ($msg['status'] == 'read' ? 'badge-read' : 'badge-replied'); 
                                        ?>">
                                            <?php echo $msg['status']; ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('d M Y, h:i A', strtotime($msg['created_at'])); ?></td>
                                    <td>
                                        <?php if($msg['status'] == 'unread'): ?>
                                            <a href="messages.php?read=<?php echo $msg['id']; ?>" class="btn btn-sm btn-primary-custom" title="Mark as Read">
                                                <i class="fas fa-check"></i>
                                            </a>
                                        <?php endif; ?>
                                        <?php if($msg['status'] != 'replied'): ?>
                                            <a href="messages.php?replied=<?php echo $msg['id']; ?>" class="btn btn-sm btn-success" title="Mark as Replied" style="background: #28a745; color: #fff; border: none; border-radius: 20px; padding: 0.2rem 0.6rem;">
                                                <i class="fas fa-reply"></i>
                                            </a>
                                        <?php endif; ?>
                                        <a href="mailto:<?php echo $msg['email']; ?>" class="btn btn-sm btn-info" title="Reply via Email" style="background: #17a2b8; color: #fff; border: none; border-radius: 20px; padding: 0.2rem 0.6rem;">
                                            <i class="fas fa-envelope"></i>
                                        </a>
                                        <a href="messages.php?delete=<?php echo $msg['id']; ?>" class="btn btn-sm btn-danger-custom" title="Delete" onclick="return confirm('Are you sure you want to delete this message?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">
                                    <i class="fas fa-envelope" style="font-size: 2rem; color: #35b0a7;"></i>
                                    <p class="mt-2">No messages found</p>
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