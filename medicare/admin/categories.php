<?php
session_start();
include('../includes/config.php');

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

if(isset($_POST['add_category'])){

    $category = trim($_POST['category']);

    if($category != ""){

        mysqli_query($conn,"INSERT INTO categories(category_name) VALUES('$category')");
        header("Location: categories.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Categories - Medicare Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

<h2>Manage Categories</h2>

<hr>

<form method="POST">

<div class="row">

<div class="col-md-8">
<input type="text" class="form-control" name="category" placeholder="Enter Category Name" required>
</div>

<div class="col-md-4">
<button class="btn btn-primary w-100" name="add_category">
Add Category
</button>
</div>

</div>

</form>

<hr>

<table class="table table-bordered">

<thead class="table-dark">

<tr>
<th>ID</th>
<th>Category Name</th>
</tr>

</thead>

<tbody>

<?php

$result=mysqli_query($conn,"SELECT * FROM categories ORDER BY id DESC");

while($row=mysqli_fetch_assoc($result)){

?>

<tr>

<td><?= $row['id']; ?></td>

<td><?= $row['category_name']; ?></td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</body>
</html>