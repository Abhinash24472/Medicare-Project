<?php
session_start();
include('../includes/config.php');

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

if(isset($_GET['id'])){

    $id = $_GET['id'];

    mysqli_query($conn,"DELETE FROM medicines WHERE id='$id'");

    header("Location: medicines.php");
    exit();
}
?>