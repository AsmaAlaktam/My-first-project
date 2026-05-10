<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . "/setup.php";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Campus Corner Shop</title>
    <link rel="stylesheet" href="css/look.css">
</head>
<body>

<header class="top-strip">
    <div class="brand-area">
        <h2>Campus Corner</h2>
        <span>small student shop</span>
    </div>

    <nav>
        <a href="index.php">Start</a>
        <a href="shop.php">Browse</a>

        <?php if (isset($_SESSION['member_id'])) { ?>
            <a href="cart.php">My Cart</a>
            <a href="history.php">Orders</a>
            <a href="logout.php">Sign Out</a>
        <?php } else { ?>
            <a href="signup.php">Join</a>
            <a href="login.php">Login</a>
        <?php } ?>
    </nav>
</header>

<main class="page-wrap">
