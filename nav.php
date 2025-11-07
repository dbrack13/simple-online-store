<nav>
    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="catalog.php">Products</a></li>
        <?php if (isset($_SESSION['username'])): ?>
            <li><a href="cart.php">Cart</a></li>
            <li><a href="logout.php">Logout</a></li>
        <?php else: ?>
            <li><a href="create-account.php">Create Account</a></li>
            <li><a href="index.php">Login</a></li>
        <?php endif; ?>
    </ul>
</nav>