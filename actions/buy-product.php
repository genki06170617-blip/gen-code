<?php

session_start();

require_once "../database/Product.php";

$product = new Product();

if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $id = $_POST['id'];
    $buy_quantity = $_POST['buy_quantity'];

    $row = $product->getProduct($id);

    if (!$row) {
        die("Product not found.");
    }

    if ($buy_quantity > $row['quantity']) {
        die("Not enough stock.");
    }

    $_SESSION['product_id'] = $id;
    $_SESSION['product_name'] = $row['product_name'];
    $_SESSION['price'] = $row['price'];
    $_SESSION['buy_quantity'] = $buy_quantity;
    $_SESSION['total_price'] = $row['price'] * $buy_quantity;

    header("Location: ../views/payment.php");
    exit;
}