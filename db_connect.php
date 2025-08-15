<?php
// php/db_connect.php

// --- DATABASE CONNECTION ---
// This is the core connection file. All other files will include this.

// Connection parameters
$servername = "localhost";
$username = "root";
$password = ""; // Your MySQL password, usually empty in default XAMPP
$dbname = "ecommerce_db";

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
    // If connection fails, stop the script and display an error.
    die("Connection failed: " . mysqli_connect_error());
}

// Start session on every page that includes this file.
// This is crucial for cart and wishlist functionality.
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Initialize cart and wishlist in the session if they don't exist
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}
if (!isset($_SESSION['wishlist'])) {
    $_SESSION['wishlist'] = [];
}
?>