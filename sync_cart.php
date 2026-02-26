
<?php
header("Content-Type: application/json");
require __DIR__. "/../../includes/db.php";  // Your DB connection file

$data = json_decode(file_get_contents("php://input"), true);

// Validate data
if (!isset($data["user_id"]) || !isset($data["cart"])) {
    echo json_encode(["status" => "error", "message" => "Invalid request"]);
    exit;
}

$user_id = $data["user_id"];
$cart = $data["cart"]; // Array: [{product_id, quantity}]

try {
$conn->beginTransaction();


    // Calculate total
    $total = 0;
    foreach ($cart as $item) {
        $product_id = $item["product_id"];
        $qty = $item["quantity"];

        $qry = $conn->query("SELECT price, stock FROM products WHERE id='$product_id'");
        $product = $qry->fetch(PDO::FETCH_ASSOC);
        if ($product["stock"] < $qty) {
            throw new Exception("Product ID $product_id is out of stock");
        }

        // Deduct stock
        $new_stock = $product["stock"] - $qty;
        $conn->query("UPDATE products SET stock='$new_stock' WHERE id='$product_id'");

        $total += $product["price"] * $qty;
    }

    // Create order
    $conn->query("INSERT INTO orders (user_id, total) VALUES ('$user_id', '$total')");
    $order_id = $conn->lastInsertId();

    // Insert order items
    foreach ($cart as $item) {
        $product_id = $item["product_id"];
        $qty = $item["quantity"];

        $qry = $conn->query("SELECT price FROM products WHERE id='$product_id'");
        $price = $qry->fetch(PDO::FETCH_ASSOC);

        $conn->query("INSERT INTO order_items (order_id, product_id, quantity, price)
                      VALUES ('$order_id', '$product_id', '$qty', '$price')");
    }

    // Commit
    $conn->commit();

    echo json_encode([
        "status" => "success",
        "message" => "Offline cart synced successfully",
        "order_id" => $order_id
    ]);

} catch (Exception $e) {
    $conn->rollback();
    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);
}
?>