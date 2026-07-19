<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include('includes/config.php');
include('includes/header.php');
include('includes/navbar.php');

if(!isset($_GET['id'])){
    echo "No Product ID Found";
    exit();
}

$id = intval($_GET['id']);

$result = mysqli_query($conn, "SELECT * FROM medicines WHERE id='$id'");

if(!$result){
    echo "SQL Error: " . mysqli_error($conn);
    exit();
}

if(mysqli_num_rows($result) == 0){
    echo "Medicine Not Found";
    exit();
}

$row = mysqli_fetch_assoc($result);
?>

<div class="container mt-5 mb-5">

<div class="row">

<div class="col-md-5">
<img src="uploads/medicines/<?php echo $row['image']; ?>" class="img-fluid border rounded">
</div>

<div class="col-md-7">

<h2><?php echo $row['medicine_name']; ?></h2>

<h5><?php echo $row['company']; ?></h5>

<h3 class="text-success">₹<?php echo $row['price']; ?></h3>

<p>
<del>₹<?php echo $row['mrp']; ?></del>
<span class="badge bg-danger">
<?php echo $row['discount']; ?>% OFF
</span>
</p>

<p><?php echo $row['description']; ?></p>

<p><b>Stock:</b> <?php echo $row['stock']; ?></p>

<a href="cart.php?id=<?php echo $row['id']; ?>" class="btn btn-primary">
Add to Cart
</a>

<a href="index.php" class="btn btn-secondary">
Back
</a>

</div>

</div>

</div>

<?php include('includes/footer.php'); ?>