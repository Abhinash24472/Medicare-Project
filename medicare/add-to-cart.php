<?php
session_start();
include('includes/config.php');

if(isset($_GET['id'])) {
    $medicine_id = intval($_GET['id']);
    
    // Check if medicine exists and has stock
    $check_query = "SELECT * FROM medicines WHERE id = $medicine_id AND status = 'Active' AND stock > 0";
    $check_result = mysqli_query($conn, $check_query);
    
    if(mysqli_num_rows($check_result) > 0) {
        // Initialize cart if not exists
        if(!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = array();
        }
        
        // Add to cart
        if(isset($_SESSION['cart'][$medicine_id])) {
            $_SESSION['cart'][$medicine_id]++;
        } else {
            $_SESSION['cart'][$medicine_id] = 1;
        }
        
        $_SESSION['cart_message'] = 'Medicine added to cart successfully!';
    } else {
        $_SESSION['cart_message'] = 'Medicine not available or out of stock!';
    }
    
    // Redirect back
    header('Location: ' . $_SERVER['HTTP_REFERER']);
    exit();
} else {
    header('Location: medicines.php');
    exit();
}
?>