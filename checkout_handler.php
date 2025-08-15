<?php
// php/checkout_handler.php
include 'db_connect.php';

// Check if form was submitted and cart is not empty
if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_SESSION['cart'])) {
    
    // Sanitize user input
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $payment = mysqli_real_escape_string($conn, $_POST['payment']);
    
    // Get product details from cart
    $product_ids = array_keys($_SESSION['cart']);
    $sql = "SELECT * FROM products WHERE id IN (" . implode(',', $product_ids) . ")";
    $result = mysqli_query($conn, $sql);
    
    $total_price = 0;
    $product_details_text = "";
    
    while($row = mysqli_fetch_assoc($result)) {
        $quantity = $_SESSION['cart'][$row['id']];
        $subtotal = $row['price'] * $quantity;
        $total_price += $subtotal;
        $product_details_text .= "Product: " . $row['name'] . " (Qty: " . $quantity . ") - $" . $subtotal . "\n";
    }
    
    // Insert order into the database
    $insert_sql = "INSERT INTO orders (customer_name, customer_email, customer_address, payment_method, product_details, total_price) VALUES ('$name', '$email', '$address', '$payment', '$product_details_text', '$total_price')";
    
    if (mysqli_query($conn, $insert_sql)) {
        // Order placed successfully
        // Clear the cart
        unset($_SESSION['cart']);
        
        // Redirect to a thank you page or home with a success message
        header("Location: ../index.php?status=order_success");
        exit();
    } else {
        // Error handling
        header("Location: ../checkout.php?status=order_failed");
        exit();
    }
} else {
    // Redirect if accessed directly or cart is empty
    header("Location: ../index.php");
    exit();
}

mysqli_close($conn);
?>