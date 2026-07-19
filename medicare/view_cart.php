<?php
session_start();
include('includes/config.php');
include('includes/header.php');
include('includes/navbar.php');

$cart = $_SESSION['cart'] ?? [];
?>

<div class="container mt-5">

<h2>Your Cart</h2>

<table class="table table-bordered">

<tr>
<th>Medicine</th>
<th>Price</th>
<th>Action</th>
</tr>

<?php
$total = 0;

foreach($cart as $id){

$result = mysqli_query($conn,"SELECT * FROM medicines WHERE id='$id'");
$row = mysqli_fetch_assoc($result);

$total += $row['price'];
?>

<tr>
<td><?= $row['medicine_name'] ?></td>
<td>₹<?= $row['price'] ?></td>
<td>
<a href="remove_cart.php?id=<?= $id ?>" class="btn btn-danger btn-sm">Remove</a>
</td>
</tr>

<?php } ?>

<tr>
<td><b>Total</b></td>
<td><b>₹<?= $total ?></b></td>
<td></td>
</tr>

</table>

<a href="checkout.php" class="btn btn-success">Checkout</a>

</div>

<?php include('includes/footer.php'); ?>