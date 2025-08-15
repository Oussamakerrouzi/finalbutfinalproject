<?php include '_header.php'; ?>

<h1 class="page-title">Your Shopping Cart</h1>

<div class="cart-container">
    <?php
    if (empty($_SESSION['cart'])) {
        echo "<p style='text-align:center;'>Your cart is empty.</p>";
    } else {
        $product_ids = array_keys($_SESSION['cart']);
        $sql = "SELECT * FROM products WHERE id IN (" . implode(',', $product_ids) . ")";
        $result = mysqli_query($conn, $sql);
        $total = 0;

        while($row = mysqli_fetch_assoc($result)) {
            $quantity = $_SESSION['cart'][$row['id']];
            $subtotal = $row['price'] * $quantity;
            $total += $subtotal;
            echo '
            <div class="cart-item">
                <img src="' . htmlspecialchars($row["image"]) . '" alt="' . htmlspecialchars($row["name"]) . '">
                <div class="item-details">
                    <h3>' . htmlspecialchars($row["name"]) . '</h3>
                    <p>Quantity: ' . $quantity . '</p>
                    <p>Price: $' . number_format($row['price'], 2) . '</p>
                </div>
                <div class="item-price">
                    <p>Subtotal: $' . number_format($subtotal, 2) . '</p>
                </div>
            </div>';
        }

        echo '<div class="cart-total">Total: $' . number_format($total, 2) . '</div>';
        echo '<a href="checkout.php" class="btn btn-checkout">Proceed to Checkout</a>';
    }
    ?>
</div>

<?php include '_footer.php'; ?>