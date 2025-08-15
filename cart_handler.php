<?php
// php/cart_handler.php
include 'db_connect.php'; // Includes session_start()

header('Content-Type: application/json');

if (isset($_POST['action']) && isset($_POST['product_id'])) {
    $action = $_POST['action'];
    $productId = (int)$_POST['product_id'];

    if ($action == 'add') {
        // If product already in cart, increment quantity. Otherwise, add it.
        if (isset($_SESSION['cart'][$productId])) {
            $_SESSION['cart'][$productId]++;
        } else {
            $_SESSION['cart'][$productId] = 1;
        }
        echo json_encode(['status' => 'success', 'message' => 'Product added to cart!', 'cart_count' => count($_SESSION['cart'])]);
    } elseif ($action == 'remove') {
        // Remove product from cart
        if (isset($_SESSION['cart'][$productId])) {
            unset($_SESSION['cart'][$productId]);
        }
        echo json_encode(['status' => 'success', 'message' => 'Product removed from cart.', 'cart_count' => count($_SESSION['cart'])]);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request.']);
}
?>