<?php
session_start();
include('includes/header.php');
include('includes/navbar.php');

if(!isset($_SESSION['wishlist'])){
    $_SESSION['wishlist'] = [];
}
?>

<div class="container mt-5">

<h2>Wishlist ❤️</h2>

<p>Feature demo version (basic project level)</p>

</div>

<?php include('includes/footer.php'); ?>