<?php

include('../includes/config.php');

$fullname = $_POST['fullname'];
$email = $_POST['email'];
$mobile = $_POST['mobile'];
$address = $_POST['address'];

$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

// Check email already exists

$check = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");

if(mysqli_num_rows($check)>0){

    echo "Email Already Exists";

    exit();

}

$sql="INSERT INTO users(full_name,email,mobile,password,address)

VALUES('$fullname','$email','$mobile','$password','$address')";

if(mysqli_query($conn,$sql)){

header("Location: ../login.php");

}else{

echo "Registration Failed";

}

?>