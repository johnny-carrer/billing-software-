<?php
session_start();
require_once 'config/database.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modern Billing Software</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar">
        <h1>🧾 BILLING SOFTWARE</h1>
        <ul>
            <li><a href="index.php">🏠 Dashboard</a></li>
            <li><a href="products.php">📦 Products</a></li>
            <li><a href="billing.php">🛒 New Bill</a></li>
            <li><a href="view_bills.php">📋 View Bills</a></li>
            <li><a href="customers.php">👥 Customers</a></li>
        </ul>
    </nav>
    <div class="container">