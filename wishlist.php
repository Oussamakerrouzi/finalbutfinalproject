<?php include '_header.php'; ?>

<h1 class="page-title">Your Wishlist</h1>

<div class="wishlist-container">
    <?php
    if (empty($_SESSION['wishlist'])) {
        echo "<p style='text-align:center;'>Your wishlist is empty.</p>";
    } else {
        $product_ids = $_SESSION['wishlist'];
        $sql = "SELECT * FROM products WHERE id IN (" . implode(',', $product_ids) . ")";
        $result = mysqli_query($conn, $sql);

        while($row = mysqli_fetch_assoc($result)) {
            echo '
            <div class="wishlist-item">
                <img src="' . htmlspecialchars($row["image"]) . '" alt="' . htmlspecialchars($row["name"]) . '">
                <div class="item-details">
                    <h3>' . htmlspecialchars($row["name"]) . '</h3>
                    <p>Price: $' . htmlspecialchars($row["price"]) . '</p>
                </div>
                <div class="item-actions">
                     <button class="btn btn-cart" data-id="' . $row["id"] . '">Add to Cart</button>
                </div>
            </div>';
        }
    }
    ?>
</div>

<?php include '_footer.php'; ?>