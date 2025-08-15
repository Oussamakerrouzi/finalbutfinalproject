<?php
// php/wishlist_handler.php
include 'db_connect.php'; // Includes session_start()

header('Content-Type: application/json');

if (isset($_POST['action']) && isset($_POST['product_id'])) {
    $action = $_POST['action'];
    $productId = (int)$_POST['product_id'];

    if ($action == 'add') {
        // Add product to wishlist if not already there
        if (!in_array($productId, $_SESSION['wishlist'])) {
            $_SESSION['wishlist'][] = $productId;
        }
        echo json_encode(['status' => 'success', 'message' => 'Product added to wishlist!', 'wishlist_count' => count($_SESSION['wishlist'])]);
    } elseif ($action == 'remove') {
        // Remove product from wishlist
        if (($key = array_search($productId, $_SESSION['wishlist'])) !== false) {
            unset($_SESSION['wishlist'][$key]);
        }
        echo json_encode(['status' => 'success', 'message' => 'Product removed from wishlist.', 'wishlist_count' => count($_SESSION['wishlist'])]);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request.']);
}
?>