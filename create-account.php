<?php
session_start();
include 'db.php';

$errors = [];

// Redirect if user is already logged in
if (isset($_SESSION['username'])) {
    header('Location: index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $verifyPassword = $_POST['verify_password'];

    if (empty($username) || empty($password) || empty($verifyPassword)) {
        $errors[] = 'All fields are required.';
    } elseif ($password !== $verifyPassword) {
        $errors[] = 'Passwords do not match.';
    } else {
        $stmt = $conn_secureusers->prepare("SELECT id FROM secureusers WHERE username = ?");
        if (!$stmt) {
            die("Prepare failed: " . $conn_secureusers->error);
        }
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $errors[] = 'Username already exists.';
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn_secureusers->prepare("INSERT INTO secureusers (username, password) VALUES (?, ?)");
            if (!$stmt) {
                die("Prepare failed: " . $conn_secureusers->error);
            }
            $stmt->bind_param("ss", $username, $hashedPassword);
            if ($stmt->execute()) {
                $_SESSION['username'] = $username;
                header('Location: index.php');
                exit();
            } else {
                $errors[] = 'Failed to create account. Please try again.';
            }
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Account</title>
    <link rel="stylesheet" href="css/styles.css">
    <script src="js/script.js" defer></script>
</head>
<body>
    <?php include 'nav.php'; ?>
    <h1>Create Account</h1>
    <?php if ($errors): ?>
        <div class="errors">
            <?php foreach ($errors as $error): ?>
                <p><?php echo $error; ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    <form id="create-account-form" action="create-account.php" method="post">
        <label for="username">Username:</label>
        <input type="text" id="username" name="username"><br>
        <label for="password">Password:</label>
        <input type="password" id="password" name="password"><br>
        <p id="password-feedback"></p>
        <label for="verify_password">Verify Password:</label>
        <input type="password" id="verify_password" name="verify_password"><br>
        <p id="verify-feedback"></p>
        <input type="submit" id="create-account-button" value="Create Account" disabled>
    </form>
</body>
</html>