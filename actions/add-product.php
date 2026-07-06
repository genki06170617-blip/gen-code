<?php
require_once "../database/Product.php";

$product = new Product();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product->store($_POST);
}
?>