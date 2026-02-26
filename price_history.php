
<?php
require  __DIR__ ."/../../includes/db.php";

$product_id = $_GET['product_id'];

$stmt = $conn->prepare("SELECT date, price FROM price_history WHERE product_id = ? ORDER BY date ASC");
$stmt->execute([$product_id]);
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($data);