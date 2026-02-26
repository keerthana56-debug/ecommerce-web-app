
<?php
session_start();

// Initialize cart
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Remove item
if (isset($_GET['remove'])) {
    $id = $_GET['remove'];
    unset($_SESSION['cart'][$id]);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Your Cart</title>
</head>
<body>

<h2>Your Shopping Cart</h2>

<?php if (empty($_SESSION['cart'])): ?>
    <p>Your cart is empty.</p>
<?php else: ?>
    <table border="1" cellpadding="10">
        <tr>
            <th>Product</th>
            <th>Price</th>
            <th>Qty</th>
            <th>Total</th>
            <th>Action</th>
        </tr>

        <?php foreach ($_SESSION['cart'] as $id => $item): ?>
            <tr>
                <td><?= $item['name'] ?></td>
                <td>$<?= $item['price'] ?></td>
                <td><?= $item['qty'] ?></td>
                <td>$<?= $item['price'] * $item['qty'] ?></td>
                <td><a href="cart.php?remove=<?= $id ?>">Remove</a></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

<br>
<a href="../pages/index.php">Continue Shopping</a>

</body>
</html>