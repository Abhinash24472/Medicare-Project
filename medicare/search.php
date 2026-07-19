<?php
include('includes/config.php');
include('includes/header.php');
include('includes/navbar.php');

$keyword = $_GET['q'] ?? '';
?>

<div class="container mt-5">

<h2>Search Results</h2>

<form class="mb-4">
<input type="text" name="q" class="form-control" placeholder="Search medicine..." value="<?php echo $keyword; ?>">
</form>

<div class="row">

<?php
$result = mysqli_query($conn,"SELECT * FROM medicines 
WHERE medicine_name LIKE '%$keyword%' OR company LIKE '%$keyword%'");

while($row = mysqli_fetch_assoc($result)){
?>

<div class="col-md-3 mb-4">

<div class="card">

<img src="uploads/medicines/<?php echo $row['image']; ?>" class="card-img-top">

<div class="card-body">

<h5><?php echo $row['medicine_name']; ?></h5>

<p>₹<?php echo $row['price']; ?></p>

<a href="product.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm">
View
</a>

</div>

</div>

</div>

<?php } ?>

</div>

</div>

<?php include('includes/footer.php'); ?>