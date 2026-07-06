<?php
require_once "../database/Product.php";

$product = new Product();

if(isset($_GET['id'])){
    $product->delete($_GET['id']);
}
?>