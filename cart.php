<?php
session_start();
include 'db.php';
include 'nav.php';

$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
$checkoutProcessed = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['update'])) {
        foreach ($_POST['quantities'] as $productID => $quantity) {
            if ($quantity <= 0) {
                unset($cart[$productID]);
            } else {
                $cart[$productID] = $quantity;
            }
        }
        $_SESSION['cart'] = $cart;
    } elseif (isset($_POST['checkout'])) {
        // Clear the cart
        $_SESSION['cart'] = [];
        $checkoutProcessed = true;
    } elseif (isset($_POST['return_to_shopping'])) {
        header('Location: catalog.php');
        exit();
    } elseif (isset($_POST['clear_cart'])) {
        $_SESSION['cart'] = [];
        header('Location: cart.php'); // Reload the page to reflect changes
        exit();
    }
}

$totalPrice = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Shopping Cart</title>
    <link rel="stylesheet" href="css/styles.css">
    <script>
        function clearCart() {
            document.getElementById('clearCartForm').submit();
        }
    </script>
</head>
<body>
    <div class="cart-container">
        <h1>Your Shopping Cart</h1>
        <?php if ($checkoutProcessed): ?>
            <p>Thank you for your purchase!</p>
            <form action="cart.php" method="post">
                <input type="submit" name="return_to_shopping" value="Keep Shopping">
            </form>
        <?php elseif (empty($cart)): ?>
            <p>Your cart is empty.</p>
            <p>See our products above</p>
        <?php else: ?>
            <form action="cart.php" method="post" id="cartForm">
                <table class="cart-table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Quantity</th>
                            <th>Price</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cart as $productID => $quantity): ?>
                            <?php
                            $stmt = $conn_products->prepare("SELECT * FROM product WHERE id = ?");
                            $stmt->bind_param("i", $productID);
                            $stmt->execute();
                            $result = $stmt->get_result();
                            $product = $result->fetch_assoc();
                            $stmt->close();

                            $productTotal = $product['price'] * $quantity;
                            $totalPrice += $productTotal;
                            ?>
                            <tr>
                                <td><?php echo $product['name']; ?></td>
                                <td>
                                    <input type="number" name="quantities[<?php echo $productID; ?>]" value="<?php echo $quantity; ?>" min="0">
                                </td>
                                <td>$<?php echo $product['price']; ?></td>
                                <td>$<?php echo number_format($productTotal, 2); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <p class="total-price">Total Price: $<?php echo number_format($totalPrice, 2); ?></p>
                <div class="cart-buttons">
                    <input type="submit" name="update" value="Update Cart">
                    <input type="submit" name="checkout" value="Place Order">
                    <input type="submit" name="return_to_shopping" value="Keep Shopping">
                    <input type="button" onclick="clearCart()" value="Clear Cart" class="btn-clear">
                </div>
            </form>
            <form action="cart.php" method="post" id="clearCartForm" style="display: none;">
                <input type="hidden" name="clear_cart" value="1">
            </form>
        <?php endif; ?>
    </div>
</body>
</html>