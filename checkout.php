<?php include '_header.php'; ?>

<?php
// Redirect to shop if cart is empty
if (empty($_SESSION['cart'])) {
    header('Location: index.php');
    exit();
}
?>

<h1 class="page-title">Checkout</h1>

<form id="checkout-form" class="checkout-form" action="php/checkout_handler.php" method="POST">
    <div class="form-group">
        <label for="name">Full Name</label>
        <input type="text" id="name" name="name" required>
        <span class="error-message"></span>
    </div>
    <div class="form-group">
        <label for="email">Email Address</label>
        <input type="email" id="email" name="email" required>
        <span class="error-message"></span>
    </div>
    <div class="form-group">
        <label for="address">Shipping Address</label>
        <textarea id="address" name="address" rows="4" required></textarea>
        <span class="error-message"></span>
    </div>
    <div class="form-group">
        <label for="payment">Payment Method</label>
        <select id="payment" name="payment" required>
            <option value="credit_card">Credit Card</option>
            <option value="paypal">PayPal</option>
            <option value="bank_transfer">Bank Transfer</option>
        </select>
    </div>
    <button type="submit" class="btn btn-checkout" style="width: 100%;">Place Order</button>
</form>

<?php include '_footer.php'; ?>