<?php
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_SESSION['total_price'])) {
    header("Location: dashboard.php");
    exit;
}

$message = "";
$change = "";

if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $payment = $_POST['payment'];

    if ($payment < $_SESSION['total_price']) {

        $message = "<div class='alert alert-danger'>
                        Payment is insufficient.
                    </div>";

    } else {

        require_once "../database/Product.php";

        $product = new Product();

        $new_quantity = $_SESSION['buy_quantity'];

        $product_info = $product->getProduct($_SESSION['product_id']);

        $remaining = $product_info['quantity'] - $new_quantity;

        $request = [
            'id' => $_SESSION['product_id'],
            'product_name' => $product_info['product_name'],
            'price' => $product_info['price'],
            'quantity' => $remaining
        ];

        $product->update($request);

        $change = $payment - $_SESSION['total_price'];

        $message = "<div class='alert alert-success'>
                        Payment Successful!
                        <br>
                        Change : ₱ " . number_format($change,2) . "
                    </div>";

        session_unset();
        session_start();
        $_SESSION['id'] = $product_info['id'] ?? $_SESSION['id'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<title>Payment</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card mx-auto shadow" style="max-width:600px;">

<div class="card-header bg-success text-white">
<h3>Payment</h3>
</div>

<div class="card-body">

<?= $message; ?>

<div class="mb-3">
<label class="form-label">Product</label>
<input type="text"
class="form-control"
value="<?= $_SESSION['product_name']; ?>"
readonly>
</div>

<div class="mb-3">
<label class="form-label">Price</label>
<input type="text"
class="form-control"
value="₱ <?= number_format($_SESSION['price'],2); ?>"
readonly>
</div>

<div class="mb-3">
<label class="form-label">Quantity</label>
<input type="text"
class="form-control"
value="<?= $_SESSION['buy_quantity']; ?>"
readonly>
</div>

<div class="mb-3">
<label class="form-label">Total Price</label>
<input type="text"
class="form-control"
value="₱ <?= number_format($_SESSION['total_price'],2); ?>"
readonly>
</div>

<form method="POST">

<div class="mb-3">

<label class="form-label">Payment</label>

<input
type="number"
name="payment"
class="form-control"
step="0.01"
min="<?= $_SESSION['total_price']; ?>"
required>

</div>

<div class="d-flex justify-content-between">

<a href="dashboard.php"
class="btn btn-secondary">
Back
</a>

<button
type="submit"
class="btn btn-success">
Pay Now
</button>

</div>

</form>

</div>

</div>

</div>

</body>
</html>