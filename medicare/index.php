<?php
session_start();
include('includes/config.php');
include('includes/header.php');
include('includes/navbar.php');
?>

<!-- ===== HERO SECTION ===== -->
<section class="hero-section d-flex align-items-center" style="min-height: 80vh; background: linear-gradient(145deg, #f4f9fc 0%, #e3f0f5 100%);">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7 text-center text-lg-start">
                <h1 class="display-2 fw-bold" style="color: #0b2a3b;">
                    <i class="fas fa-shield-virus" style="color: #35b0a7;"></i> 
                    Welcome to MediCare
                </h1>
                <p class="lead fs-4 mt-3" style="color: #1d4b5e; max-width: 600px;">
                    Your trusted online medicine store. Get medicines at your doorstep with fast delivery and best quality assurance.
                </p>
                <div class="mt-4 d-flex flex-wrap gap-3">
                <a href="medicines.php" class="btn btn-lg rounded-pill px-5 py-3" 
   style="background: #35b0a7; color: #0b2a3b; font-weight: 700; box-shadow: 0 8px 24px rgba(53, 176, 167, 0.35); transition: 0.3s;">
    <i class="fas fa-shopping-bag me-2"></i> Shop Now
</a>
                    <a href="about.php" class="btn btn-lg btn-outline-secondary rounded-pill px-5 py-3" 
                       style="border-color: #0b2a3b; color: #0b2a3b; font-weight: 600;">
                        <i class="fas fa-info-circle me-2"></i> Learn More
                    </a>
                </div>
            </div>
            <div class="col-lg-5 text-center mt-5 mt-lg-0">
                <div class="position-relative">
                    <div class="bg-white rounded-4 shadow-lg p-4" style="border-left: 5px solid #35b0a7;">
                        <i class="fas fa-truck-fast" style="font-size: 3rem; color: #35b0a7;"></i>
                        <h5 class="mt-3 fw-bold" style="color: #0b2a3b;">Free Delivery</h5>
                        <p style="color: #1d4b5e;">On orders above ₹500</p>
                        <hr>
                        <i class="fas fa-shield-alt" style="font-size: 3rem; color: #35b0a7;"></i>
                        <h5 class="mt-3 fw-bold" style="color: #0b2a3b;">100% Genuine</h5>
                        <p style="color: #1d4b5e;">Quality assured medicines</p>
                        <hr>
                        <i class="fas fa-clock" style="font-size: 3rem; color: #35b0a7;"></i>
                        <h5 class="mt-3 fw-bold" style="color: #0b2a3b;">24/7 Service</h5>
                        <p style="color: #1d4b5e;">Order anytime, anywhere</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== FEATURED MEDICINES (Optional Database Query) ===== -->
<?php
// Agar database se data show karna hai toh
/*
$query = "SELECT * FROM medicines LIMIT 6";
$result = mysqli_query($conn, $query);
if(mysqli_num_rows($result) > 0) {
    echo '<section class="py-5" style="background: #ffffff;">
            <div class="container">
                <h2 class="text-center fw-bold mb-4" style="color: #0b2a3b;">Featured Medicines</h2>
                <div class="row g-4">';
    while($row = mysqli_fetch_assoc($result)) {
        echo '<div class="col-md-4 col-lg-3">
                <div class="card h-100 shadow-sm border-0">
                    <img src="assets/images/'.$row['image'].'" class="card-img-top p-3" style="height: 200px; object-fit: contain;">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">'.$row['medicine_name'].'</h5>
                        <p class="card-text text-muted">'.$row['category'].'</p>
                        <p class="fw-bold" style="color: #35b0a7;">₹'.$row['price'].'</p>
                        <a href="add-to-cart.php?id='.$row['id'].'" class="btn btn-sm w-100" style="background: #35b0a7; color: #fff;">Add to Cart</a>
                    </div>
                </div>
              </div>';
    }
    echo '</div></div></section>';
}
*/
?>

<!-- ===== FOOTER ===== -->
<?php include('includes/footer.php'); ?>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Custom JS -->
<script src="assets/js/script.js"></script>

</body>
</html>