<?php
session_start();
include('../includes/config.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Login | Medicare</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f4f8fb;
}

.login-box{
    width:420px;
    margin:80px auto;
}

</style>

</head>

<body>

<div class="login-box">

<div class="card shadow">

<div class="card-header bg-primary text-white text-center">

<h3>Admin Login</h3>

</div>

<div class="card-body">

<form method="POST">

<div class="mb-3">

<label>Email</label>

<input type="email" class="form-control" name="email" required>

</div>

<div class="mb-3">

<label>Password</label>

<input type="password" class="form-control" name="password" required>

</div>

<button class="btn btn-primary w-100" name="login">

Login

</button>

</form>

<?php

if(isset($_POST['login'])){

$email=$_POST['email'];

$password=$_POST['password'];

$query=mysqli_query($conn,"SELECT * FROM admins WHERE email='$email'");

if(mysqli_num_rows($query)>0){

$row=mysqli_fetch_assoc($query);

if(password_verify($password,$row['password'])){

$_SESSION['admin_id']=$row['id'];

$_SESSION['admin_name']=$row['name'];

header("Location: dashboard.php");

exit();

}else{

echo "<div class='alert alert-danger mt-3'>Invalid Password</div>";

}

}else{

echo "<div class='alert alert-danger mt-3'>Admin Not Found</div>";

}

}

?>

</div>

</div>

</div>

</body>
</html>