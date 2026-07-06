<?php
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

require_once "../database/Product.php";

$product = new Product();

$id = $_GET['id'];
$row = $product->getProduct($id);

if (!$row) {
    die("Product not found.");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Buy Product</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card mx-auto shadow" style="max-width:600px;">

        <div class="card-header bg-success text-white">
            <h3 class="mb-0">Buy Product</h3>
        </div>

        <div class="card-body">

            <form action="../actions/buy-product.php" method="POST">

                <input type="hidden" name="id" value="<?= $row['id']; ?>">

                <div class="mb-3">
                    <label class="form-label">Product Name</label>
                    <input type="text"
                           class="form-control"
                           value="<?= $row['product_name']; ?>"
                           readonly>
                </div>

                <div class="mb-3">
                    <label class="form-label">Price</label>
                    <input type="text"
                           class="form-control"
                           value="₱ <?= number_format($row['price'],2); ?>"
                           readonly>
                </div>

                <div class="mb-3">
                    <label class="form-label">Available Stock</label>
                    <input type="text"
                           class="form-control"
                           value="<?= $row['quantity']; ?>"
                           readonly>
                </div>

                <div class="mb-3">
                    <label class="form-label">Buy Quantity</label>
                    <input type="number"
                           name="buy_quantity"
                           class="form-control"
                           min="1"
                           max="<?= $row['quantity']; ?>"
                           required>
                </div>

                <div class="d-flex justify-content-between">

                    <a href="dashboard.php" class="btn btn-secondary">
                        Back
                    </a>

                    <button type="submit" class="btn btn-success">
                        Continue to Payment
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

</body>
</html>