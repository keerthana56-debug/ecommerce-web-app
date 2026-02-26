
<?php
session_start();
$cart_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
?>
<a href="../cart/cart.php">
    🛒 Cart <span style="color: white; background: red; padding: 2px 6px; border-radius: 50%; font-size: 14px;">
        <?= $cart_count ?>
    </span>
</a>