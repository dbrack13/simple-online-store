<?php
session_start();
include 'db.php';

$errors = [];

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($password)) {
        $errors[] = 'All fields are required.';
    } else {
        // Prepare and execute the SQL statement
        $stmt = $conn_secureusers->prepare("SELECT id, password FROM secureusers WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $stmt->bind_result($id, $hashedPassword);
            $stmt->fetch();

            // Verify the password
            if (password_verify($password, $hashedPassword)) {
                $_SESSION['username'] = $username;
                header('Location: index.php');
                exit();
            } else {
                $errors[] = 'Invalid username or password.';
            }
        } else {
            $errors[] = 'Invalid username or password.';
        }
        $stmt->close();
    }
}

// Check if user is logged in
$isLoggedIn = isset($_SESSION['username']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Home</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <?php include 'nav.php'; ?>

    <header>
        <h1>Welcome to Our Store</h1>
        <p>Your one-stop shop for odd curios, and basic necessities!</p>
    </header>

    <main>
        <?php if (!$isLoggedIn): ?>
            <section class="login">
                <h2>Login</h2>
                <?php if ($errors): ?>
                    <div class="errors">
                        <?php foreach ($errors as $error): ?>
                            <p><?php echo $error; ?></p>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                <form action="index.php" method="post">
                    <label for="username">Username:</label>
                    <input type="text" id="username" name="username"><br>
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password"><br>
                    <input type="submit" name="login" value="Log In">
                </form>
                <p><a href="create-account.php">Create an Account</a></p>
            </section>
        <?php else: ?>
            <section class="user-info">
                <p>You are logged in as <?php echo $_SESSION['username']; ?>.</p>
            </section>
        <?php endif; ?>

        <section class="about-us">
            <h2>About Us</h2>
            <p>We are committed to providing the best products at the best prices. Our team works hard to ensure customer satisfaction and quality service.</p>
        </section>
    </main>

    <footer>
        <p>&copy; 2024 Our Store. All rights reserved.</p>
    </footer>
</body>
</html>