<?php include '_header.php'; ?>

<section class="shop-intro">
    <h1 class="page-title">Welcome to Our Colorful Store!</h1>
    <?php 
    // Display success message after order
    if(isset($_GET['status']) && $_GET['status'] == 'order_success') {
        echo '<p style="text-align:center; color:green; font-size: 1.2rem;">Thank you! Your order has been placed successfully.</p>';
    }
    ?>
</section>

<section class="product-gallery">
    <?php
    // Fetch products from the database
    $sql = "SELECT * FROM products";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        // Output data for each row
        while($row = mysqli_fetch_assoc($result)) {
            echo '
            <div class="product-card">
                <img src="' . htmlspecialchars($row["image"]) . '" alt="' . htmlspecialchars($row["name"]) . '">
                <div class="product-info">
                    <div>
                        <h3 class="product-name">' . htmlspecialchars($row["name"]) . '</h3>
                        <p class="product-category">' . htmlspecialchars($row["category"]) . '</p>
                        <p class="product-price">$' . htmlspecialchars($row["price"]) . '</p>
                    </div>
                    <div class="product-buttons">
                        <button class="btn btn-cart" data-id="' . $row["id"] . '">Add to Cart</button>
                        <button class="btn btn-wishlist" data-id="' . $row["id"] . '">Add to Wishlist</button>
                    </div>
                </div>
            </div>';
        }
    } else {
        echo "<p>No products found.</p>";
    }
    ?>
</section>

<?php include '_footer.php'; ?>