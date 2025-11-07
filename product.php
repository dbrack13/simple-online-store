<?php
session_start();
include 'db.php';
include 'nav.php';

// Retrieve product ID from URL
$productID = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Fetch product details
if ($productID > 0) {
    $stmt = $conn_products->prepare("SELECT * FROM product WHERE id = ?");
    $stmt->bind_param("i", $productID);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();
    $stmt->close();
} else {
    // Redirect if no valid product ID
    header('Location: catalog.php');
    exit();
}

// Handle "Add to Cart" form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!isset($_SESSION['username'])) {
        // User is not logged in
        $message = "You need to be logged in to add items to the cart. <a href='index.php'>Log in here</a>.";
    } else {
        $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
        
        if ($quantity > 0) {
            // Initialize cart if not already
            if (!isset($_SESSION['cart'])) {
                $_SESSION['cart'] = [];
            }
            
            // Update cart
            if (isset($_SESSION['cart'][$productID])) {
                $_SESSION['cart'][$productID] += $quantity;
            } else {
                $_SESSION['cart'][$productID] = $quantity;
            }
            
            // Redirect to cart page
            header('Location: cart.php');
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Product Details</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>

    <div class="product-page">
        <h1><?php echo $product['name']; ?></h1>
        <img src="<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>" class="product-image">
        <p><?php echo $product['description']; ?></p>
        <p>Price: $<?php echo $product['price']; ?></p>

        <?php if (isset($message)): ?>
            <div class="error-message">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form action="product.php?id=<?php echo $productID; ?>" method="post">
            <label for="quantity">Quantity:</label>
            <input type="number" id="quantity" name="quantity" value="1" min="1">
            <input type="submit" value="Add to Cart">
        </form>
    </div>
</body>
</html>