<?php
session_start();
include('includes/config.php');
include('includes/header.php');
include('includes/navbar.php');

// Search filter
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$category_filter = isset($_GET['category']) ? mysqli_real_escape_string($conn, $_GET['category']) : '';

// Build query
$query = "SELECT * FROM medicines WHERE status = 'Active'";
if(!empty($search)) {
    $query .= " AND (medicine_name LIKE '%$search%' OR company LIKE '%$search%' OR description LIKE '%$search%')";
}
if(!empty($category_filter)) {
    $query .= " AND company = '$category_filter'";
}
$query .= " ORDER BY id DESC";
$result = mysqli_query($conn, $query);

// Get all companies for filter
$cat_query = "SELECT DISTINCT company FROM medicines WHERE status = 'Active' ORDER BY company";
$cat_result = mysqli_query($conn, $cat_query);

// Check if any medicine exists
$total_medicines = mysqli_num_rows($result);
?>

<!-- ===== MEDICINES SECTION ===== -->
<section class="medicines-section py-5" style="background: #f4f9fc; min-height: 80vh;">
    <div class="container">
        
        <!-- Page Header -->
        <div class="text-center mb-5">
            <h2 class="fw-bold" style="color: #0b2a3b;">
                <i class="fas fa-pills me-2" style="color: #35b0a7;"></i>Our Medicines
            </h2>
            <p class="text-muted">Quality medicines at affordable prices</p>
            <?php if($total_medicines > 0): ?>
                <span class="badge rounded-pill px-3 py-2" style="background: #35b0a7; color: #fff;">
                    <?php echo $total_medicines; ?> Medicines Available
                </span>
            <?php endif; ?>
        </div>

        <!-- ============================================= -->
        <!-- ===== SEARCH BAR REMOVED - SIRF CATEGORY FILTER ===== -->
        <!-- ============================================= -->
        <div class="row g-3 mb-4">
            <div class="col-md-6 mx-auto">
                <form method="GET" action="" class="d-flex gap-2">
                    <select name="category" class="form-select border-0" style="border-radius: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); padding: 0.8rem 1.2rem;" onchange="this.form.submit()">
                        <option value="">All Companies</option>
                        <?php while($cat = mysqli_fetch_assoc($cat_result)): ?>
                            <option value="<?php echo $cat['company']; ?>" <?php echo ($category_filter == $cat['company']) ? 'selected' : ''; ?>>
                                <?php echo $cat['company']; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                    <?php if(!empty($search) || !empty($category_filter)): ?>
                        <a href="medicines.php" class="btn btn-outline-secondary rounded-pill px-3" style="white-space: nowrap;">
                            <i class="fas fa-times"></i> Clear
                        </a>
                    <?php endif; ?>
                </form>
            </div>
        </div>

        <!-- Medicines Grid -->
        <?php if($total_medicines > 0): ?>
            <div class="row g-4">
                <?php while($medicine = mysqli_fetch_assoc($result)): ?>
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden" style="transition: 0.3s;">
                            <!-- Medicine Image -->
                            <div class="card-img-top bg-light text-center p-3" style="height: 180px; display: flex; align-items: center; justify-content: center; background: #f8f9fa;">
                                <?php if(!empty($medicine['image']) && file_exists('assets/images/' . $medicine['image'])): ?>
                                    <img src="assets/images/<?php echo $medicine['image']; ?>" 
                                         alt="<?php echo $medicine['medicine_name']; ?>" 
                                         style="max-height: 150px; max-width: 100%; object-fit: contain;">
                                <?php else: ?>
                                    <i class="fas fa-capsules" style="font-size: 5rem; color: #35b0a7;"></i>
                                <?php endif; ?>
                            </div>
                            
                            <div class="card-body p-3">
                                <!-- Company Badge -->
                                <span class="badge rounded-pill px-3 py-1 mb-2" style="background: #eaf6fa; color: #0b2a3b; font-weight: 500;">
                                    <i class="fas fa-building me-1"></i> <?php echo htmlspecialchars($medicine['company']); ?>
                                </span>
                                
                                <!-- Medicine Name -->
                                <h5 class="card-title fw-bold" style="color: #0b2a3b; font-size: 1rem; min-height: 48px;">
                                    <?php echo htmlspecialchars($medicine['medicine_name']); ?>
                                </h5>
                                
                                <!-- Description -->
                                <p class="card-text text-muted small" style="font-size: 0.8rem; min-height: 36px;">
                                    <?php echo substr(htmlspecialchars($medicine['description']), 0, 50); ?>
                                    <?php if(strlen($medicine['description']) > 50): ?>...<?php endif; ?>
                                </p>
                                
                                <!-- Price Section -->
                                <div class="d-flex justify-content-between align-items-center mt-2">
                                    <div>
                                        <span class="fw-bold" style="color: #35b0a7; font-size: 1.2rem;">
                                            ₹<?php echo number_format($medicine['price'], 2); ?>
                                        </span>
                                        <?php if($medicine['discount'] > 0): ?>
                                            <span class="text-muted text-decoration-line-through ms-1" style="font-size: 0.75rem;">
                                                ₹<?php echo number_format($medicine['mrp'], 2); ?>
                                            </span>
                                            <span class="badge bg-danger rounded-pill ms-1" style="font-size: 0.6rem;">
                                                -<?php echo $medicine['discount']; ?>%
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    <span class="badge <?php echo ($medicine['stock'] > 0) ? 'bg-success' : 'bg-danger'; ?> rounded-pill" style="font-size: 0.7rem;">
                                        <?php if($medicine['stock'] > 0): ?>
                                            <i class="fas fa-check-circle me-1"></i> In Stock
                                        <?php else: ?>
                                            <i class="fas fa-times-circle me-1"></i> Out of Stock
                                        <?php endif; ?>
                                    </span>
                                </div>
                            </div>
                            
                            <!-- Buttons -->
                            <div class="card-footer bg-transparent border-0 p-3 pt-0 d-flex gap-2">
                                <?php if($medicine['stock'] > 0): ?>
                                    <a href="add-to-cart.php?id=<?php echo $medicine['id']; ?>" 
                                       class="btn flex-grow-1 rounded-pill btn-add-to-cart" 
                                       style="background: #35b0a7; color: #0b2a3b; font-weight: 600; font-size: 0.85rem;">
                                        <i class="fas fa-cart-plus me-1"></i> Add to Cart
                                    </a>
                                    <a href="buy-now.php?id=<?php echo $medicine['id']; ?>" 
                                       class="btn btn-outline-secondary rounded-pill" 
                                       style="border-color: #0b2a3b; color: #0b2a3b; font-weight: 600; font-size: 0.85rem;" 
                                       title="Buy Now">
                                        <i class="fas fa-bolt"></i>
                                    </a>
                                <?php else: ?>
                                    <button class="btn flex-grow-1 rounded-pill" disabled style="background: #e9ecef; color: #6c757d; font-weight: 600; font-size: 0.85rem; cursor: not-allowed;">
                                        <i class="fas fa-times-circle me-1"></i> Out of Stock
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <!-- No Medicines Found -->
            <div class="text-center py-5">
                <i class="fas fa-search" style="font-size: 4rem; color: #35b0a7;"></i>
                <h4 class="mt-3" style="color: #0b2a3b;">No medicines found</h4>
                <p class="text-muted">Try searching with different keywords or browse all categories.</p>
                <a href="medicines.php" class="btn rounded-pill px-4" style="background: #35b0a7; color: #0b2a3b; font-weight: 600;">
                    <i class="fas fa-arrow-left me-2"></i> View All Medicines
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- ===== FOOTER ===== -->
<?php include('includes/footer.php'); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<style>
.medicines-section .card {
    transition: 0.3s;
    border-radius: 16px;
}
.medicines-section .card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.1) !important;
}
.medicines-section .card-footer .btn {
    transition: 0.3s;
}
.medicines-section .card-footer .btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(53, 176, 167, 0.3) !important;
}
.form-select:focus {
    border-color: #35b0a7 !important;
    box-shadow: 0 0 0 0.25rem rgba(53, 176, 167, 0.15) !important;
}
.btn-add-to-cart:active {
    transform: scale(0.95);
}
</style>

<script>
document.querySelectorAll('.btn-add-to-cart').forEach(button => {
    button.addEventListener('click', function(e) {
        const originalText = this.innerHTML;
        this.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Adding...';
        this.style.pointerEvents = 'none';
        setTimeout(() => {
            this.innerHTML = originalText;
            this.style.pointerEvents = 'auto';
        }, 1000);
    });
});
</script>

</body>
</html>