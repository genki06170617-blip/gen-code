<?php
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

require_once "../database/Product.php";

$product = new Product();
$all_products = $product->getAllProducts();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Welcome, <?= $_SESSION['full_name']; ?></h2>

        <a href="../actions/logout.php" class="btn btn-danger">
            Logout
        </a>
    </div>

    <div class="card shadow">

        <div class="card-header bg-dark text-white d-flex justify-content-between">

            <h4 class="mb-0">Product List</h4>

            <a href="add-product.php" class="btn btn-primary">
                Add Product
            </a>

        </div>

        <div class="card-body">

            <table class="table table-bordered table-hover text-center">

                <thead class="table-secondary">

                    <tr>
                        <th>ID</th>
                        <th>Product Name</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th width="250">Action</th>
                    </tr>

                </thead>

                <tbody>

                <?php
                while ($row = $all_products->fetch_assoc()) {
                ?>

                    <tr>

                        <td><?= $row['id']; ?></td>

                        <td><?= $row['product_name']; ?></td>

                        <td>₱ <?= number_format($row['price'],2); ?></td>

                        <td><?= $row['quantity']; ?></td>

                        <td>

                            <a href="edit-product.php?id=<?= $row['id']; ?>"
                               class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <a href="../actions/delete-product.php?id=<?= $row['id']; ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Delete this product?')">
                                Delete
                            </a>

                            <a href="buy-product.php?id=<?= $row['id']; ?>"
                               class="btn btn-success btn-sm">
                                Buy
                            </a>

                        </td>

                    </tr>

                <?php
                }
                ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>