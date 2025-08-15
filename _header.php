<?php 
// _header.php
// This will be included at the top of every page
require_once 'php/db_connect.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Colorify Shop</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;700&display=swap" rel="stylesheet">
    <!-- Main Stylesheet -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="header">
        <a href="index.php" class="logo">Colorify</a>
        <nav class="navbar">
            <a href="index.php">Shop</a>
            <a href="cart.php">Cart (<?php echo count($_SESSION['cart']); ?>)</a>
            <a href="wishlist.php">Wishlist (<?php echo count($_SESSION['wishlist']); ?>)</a>
            <a href="#">Contact</a>
        </nav>
    </header>
    <main class="main-content">