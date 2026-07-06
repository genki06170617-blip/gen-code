<?php
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

require_once "../database/Product.php";

$product = new Product();

// URLから商品のIDを取得
$id = $_GET['id'];

// 商品情報を取得
$row = $product->getProduct($id);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Product</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card mx-auto shadow" style="max-width:600px;">

        <div class="card-header bg-warning">
            <h3 class="mb-0">Edit Product</h3>
        </div>

        <div class="card-body">

            <form action="../actions/edit-product.php" method="POST">

                <!-- 商品ID -->
                <input type="hidden" name="id" value="<?= $row['id']; ?>">

                <!-- 商品名 -->
                <div class="mb-3">
                    <label class="form-label">Product Name</label>
                    <input
                        type="text"
                        name="product_name"
                        class="form-control"
                        value="<?= $row['product_name']; ?>"
                        required>
                </div>

                <!-- 価格 -->
                <div class="mb-3">
                    <label class="form-label">Price</label>
                    <input
                        type="number"
                        name="price"
                        class="form-control"
                        step="0.01"
                        min="0"
                        value="<?= $row['price']; ?>"
                        required>
                </div>

                <!-- 在庫 -->
                <div class="mb-3">
                    <label class="form-label">Quantity</label>
                    <input
                        type="number"
                        name="quantity"
                        class="form-control"
                        min="0"
                        value="<?= $row['quantity']; ?>"
                        required>
                </div>

                <div class="d-flex justify-content-between">

                    <a href="dashboard.php" class="btn btn-secondary">
                        Back
                    </a>

                    <button type="submit" class="btn btn-warning">
                        Update Product
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

</body>
</html>