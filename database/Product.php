<?php
require_once "Database.php";

class Product extends Database
{

    // 商品追加
    public function store($request)
    {
        $product_name = $request['product_name'];
        $price        = $request['price'];
        $quantity     = $request['quantity'];

        $sql = "INSERT INTO products(product_name, price, quantity)
                VALUES('$product_name', '$price', '$quantity')";

        if ($this->conn->query($sql)) {
            header("Location: ../views/dashboard.php");
            exit;
        } else {
            die("Error: " . $this->conn->error);
        }
    }

    // 全商品取得
    public function getAllProducts()
    {
        $sql = "SELECT * FROM products ORDER BY id ASC";

        $result = $this->conn->query($sql);

        return $result;
    }

    // 商品取得（編集用）
    public function getProduct($id)
    {
        $sql = "SELECT * FROM products WHERE id = '$id'";

        $result = $this->conn->query($sql);

        return $result->fetch_assoc();
    }

    // 商品更新
    public function update($request)
    {
        $id           = $request['id'];
        $product_name = $request['product_name'];
        $price        = $request['price'];
        $quantity     = $request['quantity'];

        $sql = "UPDATE products
                SET product_name = '$product_name',
                    price = '$price',
                    quantity = '$quantity'
                WHERE id = '$id'";

        if ($this->conn->query($sql)) {
            header("Location: ../views/dashboard.php");
            exit;
        } else {
            die("Error: " . $this->conn->error);
        }
    }

    // 商品削除
    public function delete($id)
    {
        $sql = "DELETE FROM products WHERE id = '$id'";

        if ($this->conn->query($sql)) {
            header("Location: ../views/dashboard.php");
            exit;
        } else {
            die("Error: " . $this->conn->error);
        }
    }

    // 商品購入（Challenge）
    public function buy($request)
    {
        $id       = $request['id'];
        $buy_qty  = $request['buy_quantity'];

        $product = $this->getProduct($id);

        if (!$product) {
            die("Product not found.");
        }

        if ($buy_qty > $product['quantity']) {
            die("Not enough stock.");
        }

        $new_quantity = $product['quantity'] - $buy_qty;

        $sql = "UPDATE products
                SET quantity = '$new_quantity'
                WHERE id = '$id'";

        if ($this->conn->query($sql)) {
            return $product['price'] * $buy_qty;
        } else {
            die("Error: " . $this->conn->error);
        }
    }
}
?>